<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Database;

class GeminiService
{
    public static function summarizeMeeting(array $meeting, array $transcriptRows): array
    {
        $cfg = (require base_path('config/services.php'))['gemini'];
        $apiKey = trim((string) ($cfg['api_key'] ?? ''));

        $transcriptText = implode("\n", array_map(
            fn($r) => "[{$r['timestamp_label']}] {$r['speaker_name']}: {$r['spoken_text']}",
            $transcriptRows
        ));

        if ($apiKey !== '' && $transcriptText !== '' && function_exists('curl_init')) {
            $prompt = "Summarize this meeting transcript as JSON with keys: sentiment (string), executive_summary (string), discussion_points (array of strings), decisions (array of strings), follow_ups (array of strings), questions (array of {q,a}), suggested_actions (array of {title,assignee,priority}).\n\nMeeting: {$meeting['title']}\nTranscript:\n{$transcriptText}";
            $model = $cfg['model'] ?? 'gemini-3.5-flash-lite';
            $response = self::callGemini($apiKey, $model, $prompt);
            if ($response !== null) {
                $decoded = json_decode($response, true);
                if (is_array($decoded) && !empty($decoded['executive_summary'])) {
                    $decoded['sentiment'] = ($decoded['sentiment'] ?? 'Positive') . ' · Gemini AI';
                    return $decoded;
                }
            }
        }

        // Structured local synthesis from real DB transcript rows when API key is unset
        $speakers = array_values(array_unique(array_column($transcriptRows, 'speaker_name')));
        $important = array_values(array_filter($transcriptRows, fn($r) => (int) ($r['is_important'] ?? 0) === 1));
        $points = array_map(fn($r) => "{$r['speaker_name']}: {$r['spoken_text']}", array_slice($transcriptRows, 0, 4));
        $decisions = array_map(fn($r) => $r['spoken_text'], array_slice($important, 0, 3));

        return [
            'sentiment' => 'Productive · DB Synthesized',
            'executive_summary' => $transcriptRows
                ? 'Meeting "' . $meeting['title'] . '" covered ' . count($transcriptRows) . ' recorded turns across ' . count($speakers) . ' speaker(s) (' . implode(', ', $speakers) . '). ' . ($important[0]['spoken_text'] ?? $transcriptRows[0]['spoken_text'])
                : 'Meeting "' . $meeting['title'] . '" completed. Add transcript entries or configure GEMINI_API_KEY in .env for automated LLM synthesis.',
            'discussion_points' => $points ?: ['Reviewed agenda: ' . ($meeting['description'] ?: $meeting['title'])],
            'decisions' => $decisions ?: ['Follow-up milestones confirmed by host ' . ($meeting['host_name'] ?? 'Owner') . '.'],
            'follow_ups' => ['Review action items assigned during ' . $meeting['meeting_code'] . '.'],
            'questions' => [['q' => 'What is the next checkpoint?', 'a' => 'Tracked in Workspace Action Items.']],
            'suggested_actions' => [['title' => 'Follow up on ' . $meeting['title'], 'assignee' => $meeting['host_name'] ?? 'Host', 'priority' => 'Medium']],
        ];
    }

    public static function searchAuthorizedMeetings(int $orgId, string $query): string
    {
        $terms = array_filter(preg_split('/\s+/', strtolower(trim($query))) ?: []);
        $summaries = Database::fetchAll(
            'SELECT s.executive_summary, m.meeting_code, m.title, m.meeting_date
             FROM ai_summaries s
             JOIN meetings m ON m.id = s.meeting_id
             WHERE s.organization_id = ?
             ORDER BY m.meeting_date DESC LIMIT 10',
            [$orgId]
        );
        $tasks = Database::fetchAll(
            'SELECT t.title, t.status, t.due_date, u.name AS assignee
             FROM tasks t
             LEFT JOIN users u ON u.id = t.assigned_to
             WHERE t.organization_id = ?
             ORDER BY t.id DESC LIMIT 10',
            [$orgId]
        );

        $cfg = (require base_path('config/services.php'))['gemini'];
        $apiKey = trim((string) ($cfg['api_key'] ?? ''));
        if ($apiKey !== '' && function_exists('curl_init')) {
            $context = json_encode(['summaries' => $summaries, 'tasks' => $tasks]);
            $answer = self::callGemini($apiKey, $cfg['model'] ?? 'gemini-3.5-flash-lite', "Answer using ONLY this organization's meeting context:\n{$context}\n\nQuestion: {$query}", false);
            if ($answer) {
                return $answer;
            }
        }

        $matchedSummaries = array_filter($summaries, function ($s) use ($terms) {
            $hay = strtolower($s['title'] . ' ' . $s['executive_summary']);
            foreach ($terms as $t) {
                if (strlen($t) > 2 && str_contains($hay, $t)) {
                    return true;
                }
            }
            return false;
        });

        $chosen = !empty($matchedSummaries) ? array_values($matchedSummaries) : array_slice($summaries, 0, 2);
        $parts = [];
        foreach ($chosen as $s) {
            $parts[] = "[{$s['meeting_code']} · {$s['title']} ({$s['meeting_date']})]: {$s['executive_summary']}";
        }
        $pendingTasks = array_filter($tasks, fn($t) => $t['status'] !== 'Completed');
        if ($pendingTasks) {
            $taskList = implode('; ', array_map(fn($t) => "{$t['title']} ({$t['status']}, " . ($t['assignee'] ?? 'Unassigned') . ")", array_slice($pendingTasks, 0, 3)));
            $parts[] = "Related tasks in workspace: {$taskList}.";
        }

        return $parts ? implode("\n\n", $parts) : 'No matching records found in your authorized organization meetings yet.';
    }

    private static function callGemini(string $apiKey, string $model, string $prompt, bool $expectJson = true): ?string
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);
        $payload = [
            'contents' => [['parts' => [['text' => $prompt]]]],
        ];
        if ($expectJson) {
            $payload['generationConfig'] = ['responseMimeType' => 'application/json'];
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 15,
        ]);
        $raw = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200 || !$raw) {
            return null;
        }
        $data = json_decode($raw, true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if ($text !== null) {
            // Strip markdown code fences if Gemini wraps JSON
            $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($text));
        }
        return $text;
    }
}
