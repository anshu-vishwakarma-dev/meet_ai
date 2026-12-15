<?php

declare(strict_types=1);

namespace App\Services;

class SampleDataService
{
    public static function meetings(): array
    {
        return [
            [
                'id' => 'MM-4821',
                'title' => 'Q4 Product Roadmap & AI Pipeline Sync',
                'description' => 'Align engineering, design, and product milestones for MeetMind AI v2.5 launch and Gemini summary optimizations.',
                'date' => '2026-12-14',
                'time' => '18:30',
                'end_time' => '19:15',
                'timezone' => 'Asia/Kolkata',
                'duration' => '45 min',
                'host' => 'Aarav Mehta',
                'host_initials' => 'AM',
                'participants' => [
                    ['name' => 'Aarav Mehta', 'role' => 'Host', 'dept' => 'Product', 'color' => '#5146E5'],
                    ['name' => 'Elena Rostova', 'role' => 'Co-Host', 'dept' => 'Design', 'color' => '#8B5CF6'],
                    ['name' => 'Marcus Vance', 'role' => 'Participant', 'dept' => 'Engineering', 'color' => '#0EA5E9'],
                    ['name' => 'Priya Nair', 'role' => 'Participant', 'dept' => 'AI Research', 'color' => '#16A34A'],
                    ['name' => 'Lucas Chen', 'role' => 'Participant', 'dept' => 'Growth', 'color' => '#F59E0B'],
                ],
                'participant_count' => 5,
                'status' => 'In Progress',
                'ai_summary_status' => 'Live Capturing',
                'department' => 'Product',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4821-xk92',
                'password' => '492018',
                'waiting_room' => true,
                'recording_enabled' => true,
                'ai_notes_enabled' => true,
            ],
            [
                'id' => 'MM-4822',
                'title' => 'Enterprise Security & SOC2 Audit Prep',
                'description' => 'Review access control matrices, LiveKit token rotation, and encrypted storage retention policies.',
                'date' => '2026-12-15',
                'time' => '10:00',
                'end_time' => '11:00',
                'timezone' => 'Asia/Kolkata',
                'duration' => '60 min',
                'host' => 'Marcus Vance',
                'host_initials' => 'MV',
                'participants' => [
                    ['name' => 'Marcus Vance', 'role' => 'Host', 'dept' => 'Engineering', 'color' => '#0EA5E9'],
                    ['name' => 'Aarav Mehta', 'role' => 'Participant', 'dept' => 'Product', 'color' => '#5146E5'],
                    ['name' => 'Sophia Alverez', 'role' => 'Participant', 'dept' => 'Security', 'color' => '#EF4444'],
                ],
                'participant_count' => 3,
                'status' => 'Upcoming',
                'ai_summary_status' => 'Scheduled',
                'department' => 'Engineering',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4822-sec7',
                'password' => '881204',
                'waiting_room' => true,
                'recording_enabled' => true,
                'ai_notes_enabled' => true,
            ],
            [
                'id' => 'MM-4823',
                'title' => 'Design System Review: Dark Meeting Room',
                'description' => 'Walkthrough of responsive video grid behaviors, floating reactions, and AI assistant side panel.',
                'date' => '2026-12-15',
                'time' => '15:00',
                'end_time' => '15:45',
                'timezone' => 'Asia/Kolkata',
                'duration' => '45 min',
                'host' => 'Elena Rostova',
                'host_initials' => 'ER',
                'participants' => [
                    ['name' => 'Elena Rostova', 'role' => 'Host', 'dept' => 'Design', 'color' => '#8B5CF6'],
                    ['name' => 'Aarav Mehta', 'role' => 'Participant', 'dept' => 'Product', 'color' => '#5146E5'],
                    ['name' => 'Hannah Kim', 'role' => 'Participant', 'dept' => 'Design', 'color' => '#EC4899'],
                    ['name' => 'Devon Brooks', 'role' => 'Participant', 'dept' => 'Frontend', 'color' => '#14B8A6'],
                ],
                'participant_count' => 4,
                'status' => 'Upcoming',
                'ai_summary_status' => 'Scheduled',
                'department' => 'Design',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4823-dsn4',
                'password' => '',
                'waiting_room' => false,
                'recording_enabled' => true,
                'ai_notes_enabled' => true,
            ],
            [
                'id' => 'MM-4810',
                'title' => 'Weekly Growth & Enterprise Pipeline Review',
                'description' => 'Reviewed Q4 enterprise conversion funnel, onboarding drop-offs, and marketing attribution.',
                'date' => '2026-12-14',
                'time' => '11:00',
                'end_time' => '11:50',
                'timezone' => 'Asia/Kolkata',
                'duration' => '50 min',
                'host' => 'Lucas Chen',
                'host_initials' => 'LC',
                'participants' => [
                    ['name' => 'Lucas Chen', 'role' => 'Host', 'dept' => 'Growth', 'color' => '#F59E0B'],
                    ['name' => 'Aarav Mehta', 'role' => 'Participant', 'dept' => 'Product', 'color' => '#5146E5'],
                    ['name' => 'Nadia Patel', 'role' => 'Participant', 'dept' => 'Marketing', 'color' => '#16A34A'],
                    ['name' => 'Elena Rostova', 'role' => 'Participant', 'dept' => 'Design', 'color' => '#8B5CF6'],
                    ['name' => 'Daniel Park', 'role' => 'Participant', 'dept' => 'Sales', 'color' => '#0EA5E9'],
                    ['name' => 'Priya Nair', 'role' => 'Participant', 'dept' => 'AI Research', 'color' => '#6366F1'],
                ],
                'participant_count' => 6,
                'status' => 'Completed',
                'ai_summary_status' => 'Ready',
                'department' => 'Growth',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4810-grw9',
                'password' => '',
                'waiting_room' => false,
                'recording_enabled' => true,
                'ai_notes_enabled' => true,
            ],
            [
                'id' => 'MM-4804',
                'title' => 'AI Transcription Latency & Speaker Diarization',
                'description' => 'Evaluated streaming transcription benchmarks across multi-speaker calls with background noise.',
                'date' => '2026-12-12',
                'time' => '16:00',
                'end_time' => '16:40',
                'timezone' => 'Asia/Kolkata',
                'duration' => '40 min',
                'host' => 'Priya Nair',
                'host_initials' => 'PN',
                'participants' => [
                    ['name' => 'Priya Nair', 'role' => 'Host', 'dept' => 'AI Research', 'color' => '#16A34A'],
                    ['name' => 'Marcus Vance', 'role' => 'Participant', 'dept' => 'Engineering', 'color' => '#0EA5E9'],
                    ['name' => 'Aarav Mehta', 'role' => 'Participant', 'dept' => 'Product', 'color' => '#5146E5'],
                ],
                'participant_count' => 3,
                'status' => 'Completed',
                'ai_summary_status' => 'Ready',
                'department' => 'AI Research',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4804-ai22',
                'password' => '129044',
                'waiting_room' => true,
                'recording_enabled' => true,
                'ai_notes_enabled' => true,
            ],
            [
                'id' => 'MM-4798',
                'title' => 'Customer Advisory Board: Beta Feedback',
                'description' => 'Collected feedback from 8 design-partner CTOs on automated Minutes of Meeting and Jira sync.',
                'date' => '2026-12-10',
                'time' => '19:30',
                'end_time' => '20:30',
                'timezone' => 'Asia/Kolkata',
                'duration' => '60 min',
                'host' => 'Aarav Mehta',
                'host_initials' => 'AM',
                'participants' => [
                    ['name' => 'Aarav Mehta', 'role' => 'Host', 'dept' => 'Product', 'color' => '#5146E5'],
                    ['name' => 'Daniel Park', 'role' => 'Co-Host', 'dept' => 'Sales', 'color' => '#0EA5E9'],
                    ['name' => 'Elena Rostova', 'role' => 'Participant', 'dept' => 'Design', 'color' => '#8B5CF6'],
                ],
                'participant_count' => 11,
                'status' => 'Completed',
                'ai_summary_status' => 'Ready',
                'department' => 'Product',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4798-cab1',
                'password' => '',
                'waiting_room' => true,
                'recording_enabled' => true,
                'ai_notes_enabled' => true,
            ],
            [
                'id' => 'MM-4791',
                'title' => 'Vendor Contract & Cloud Cost Optimization',
                'description' => 'Postponed pending updated egress estimates from media server cluster.',
                'date' => '2026-12-09',
                'time' => '14:00',
                'end_time' => '14:30',
                'timezone' => 'Asia/Kolkata',
                'duration' => '30 min',
                'host' => 'Marcus Vance',
                'host_initials' => 'MV',
                'participants' => [
                    ['name' => 'Marcus Vance', 'role' => 'Host', 'dept' => 'Engineering', 'color' => '#0EA5E9'],
                    ['name' => 'Aarav Mehta', 'role' => 'Participant', 'dept' => 'Product', 'color' => '#5146E5'],
                ],
                'participant_count' => 2,
                'status' => 'Cancelled',
                'ai_summary_status' => 'Unavailable',
                'department' => 'Engineering',
                'invite_link' => 'https://meet.meetmind.ai/j/MM-4791-vnd3',
                'password' => '',
                'waiting_room' => false,
                'recording_enabled' => false,
                'ai_notes_enabled' => false,
            ],
        ];
    }

    public static function aiNotes(): array
    {
        return [
            'MM-4810' => [
                'meeting_id' => 'MM-4810',
                'title' => 'Weekly Growth & Enterprise Pipeline Review',
                'date' => 'Dec 14, 2026 · 11:00 AM',
                'duration' => '50 min',
                'host' => 'Lucas Chen',
                'participants' => ['Lucas Chen', 'Aarav Mehta', 'Nadia Patel', 'Elena Rostova', 'Daniel Park', 'Priya Nair'],
                'sentiment' => 'Positive · 92% Alignment',
                'executive_summary' => 'The team reviewed Q4 enterprise conversion metrics, noting a 28% lift in trial-to-paid upgrades after launching interactive AI Meeting Notes. Onboarding friction dropped from 14 minutes to 4 minutes, though enterprise security questionnaires remain the primary bottleneck in late-stage deals. Leadership agreed to ship the self-serve SOC2 packet in the workspace settings by Dec 22.',
                'discussion_points' => [
                    'Trial-to-paid conversion reached 19.4% in the first two weeks of December, driven by automated action-item extraction.',
                    'Enterprise buyers requested granular role-based permissions for transcript editing and private recording access.',
                    'Marketing attribution showed product-led viral signups from shared AI summary links accounted for 34% of new workspaces.',
                    'Design proposed a cleaner pre-join device check flow to reduce first-call audio drop rates on Windows laptops.',
                ],
                'decisions' => [
                    'Prioritize self-serve Security & Compliance Hub in v2.5 before holiday freeze.',
                    'Enable read-only shared AI summary links with optional workspace watermark for viral growth.',
                    'Allocate $15k Q1 budget to customer case study video production with two enterprise design partners.',
                ],
                'action_items' => [
                    ['id' => 'AI-101', 'title' => 'Publish SOC2 compliance overview modal in Workspace Settings', 'description' => 'Include downloadable PDF attestations and data residency toggle.', 'assignee' => 'Marcus Vance', 'due' => '2026-12-20', 'priority' => 'High', 'approved' => true],
                    ['id' => 'AI-102', 'title' => 'Design public share-link banner with "Try MeetMind AI" CTA', 'description' => 'Ensure banner respects organization branding settings.', 'assignee' => 'Elena Rostova', 'due' => '2026-12-18', 'priority' => 'Medium', 'approved' => true],
                    ['id' => 'AI-103', 'title' => 'Audit enterprise onboarding drop-off funnel events', 'description' => 'Segment cohorts by SSO vs password signup.', 'assignee' => 'Nadia Patel', 'due' => '2026-12-19', 'priority' => 'Medium', 'approved' => false],
                ],
                'follow_ups' => [
                    'Schedule a 30-minute legal review with Sophia Alverez on transcript retention defaults.',
                    'Share Q4 conversion cohort spreadsheet before Friday executive sync.',
                ],
                'questions' => [
                    ['q' => 'Can external guests view AI summaries without creating an account?', 'a' => 'Yes, when the host enables "Public Read-Only Summary Link" with optional expiry.'],
                    ['q' => 'What is our current average Gemini summary generation latency?', 'a' => '4.8 seconds for a 45-minute meeting transcript (~7,200 words).'],
                ],
            ],
            'MM-4804' => [
                'meeting_id' => 'MM-4804',
                'title' => 'AI Transcription Latency & Speaker Diarization',
                'date' => 'Dec 12, 2026 · 4:00 PM',
                'duration' => '40 min',
                'host' => 'Priya Nair',
                'participants' => ['Priya Nair', 'Marcus Vance', 'Aarav Mehta'],
                'sentiment' => 'Focused · Technical Deep-Dive',
                'executive_summary' => 'Priya presented benchmark results for real-time speaker diarization over WebRTC audio tracks. Latency improved from 1.9s to 680ms using chunked VAD boundaries, and multi-accent word error rate fell by 3.4%. The team approved rolling out the updated transcription worker to 25% of beta organizations next Monday.',
                'discussion_points' => [
                    'Voice Activity Detection (VAD) window tuning eliminated false speaker switches during cross-talk.',
                    'LiveKit audio track metadata reliably maps participant identities without acoustic fingerprinting ambiguity.',
                    'Added support for automatic Hindi-English code-switching detection in summary prompts.',
                ],
                'decisions' => [
                    'Roll out streaming diarization v3 to 25% canary workspaces starting Dec 16.',
                    'Keep raw audio buffers encrypted in non-public storage for max 30 days unless retention is extended.',
                ],
                'action_items' => [
                    ['id' => 'AI-104', 'title' => 'Deploy canary transcription worker with 680ms VAD config', 'description' => 'Monitor CPU saturation and p99 chunk latency.', 'assignee' => 'Priya Nair', 'due' => '2026-12-16', 'priority' => 'High', 'approved' => true],
                    ['id' => 'AI-105', 'title' => 'Add language indicator pill to live transcript rows', 'description' => 'Show detected ISO language badge next to timestamp.', 'assignee' => 'Elena Rostova', 'due' => '2026-12-21', 'priority' => 'Low', 'approved' => false],
                ],
                'follow_ups' => [
                    'Re-test acoustic echo cancellation on Safari 18.',
                ],
                'questions' => [
                    ['q' => 'Does speaker diarization work when two users share one conference room mic?', 'a' => 'Fallback acoustic clustering labels unnamed voices as Speaker A / Speaker B for manual reassignment.'],
                ],
            ],
        ];
    }

    public static function transcriptEntries(): array
    {
        return [
            ['id' => 1, 'speaker' => 'Lucas Chen', 'initials' => 'LC', 'color' => '#F59E0B', 'time' => '00:01:12', 'seconds' => 72, 'lang' => 'EN', 'important' => false, 'text' => 'Thanks everyone for joining on time. Let’s jump straight into our Q4 pipeline numbers and see how the new AI Meeting Notes launch affected activation.'],
            ['id' => 2, 'speaker' => 'Nadia Patel', 'initials' => 'NP', 'color' => '#16A34A', 'time' => '00:02:45', 'seconds' => 165, 'lang' => 'EN', 'important' => true, 'text' => 'Trial-to-paid conversion jumped to 19.4% this month — that is a 28% relative lift over November. Thirty-four percent of new workspaces came directly from shared AI summary links.'],
            ['id' => 3, 'speaker' => 'Aarav Mehta', 'initials' => 'AM', 'color' => '#5146E5', 'time' => '00:04:18', 'seconds' => 258, 'lang' => 'EN', 'important' => true, 'text' => 'That validates our hypothesis that the summary artifact itself is our strongest distribution loop. What is slowing down the larger 100+ seat enterprise deals right now?'],
            ['id' => 4, 'speaker' => 'Daniel Park', 'initials' => 'DP', 'color' => '#0EA5E9', 'time' => '00:06:04', 'seconds' => 364, 'lang' => 'EN', 'important' => false, 'text' => 'Two things consistently come up on security calls: SOC2 Type II documentation access and granular RBAC over who can edit transcripts or download raw recordings.'],
            ['id' => 5, 'speaker' => 'Marcus Vance', 'initials' => 'MV', 'color' => '#0EA5E9', 'time' => '00:08:30', 'seconds' => 510, 'lang' => 'EN', 'important' => true, 'text' => 'We already enforce workspace isolation and non-public storage for recordings. I can expose a self-serve Compliance Hub inside Settings by December 20th so sales doesn’t wait on manual tickets.'],
            ['id' => 6, 'speaker' => 'Elena Rostova', 'initials' => 'ER', 'color' => '#8B5CF6', 'time' => '00:10:55', 'seconds' => 655, 'lang' => 'EN', 'important' => false, 'text' => 'And from the design side, I’ll refine the shared summary banner so external viewers see an unobtrusive MeetMind AI badge with organization branding.'],
            ['id' => 7, 'speaker' => 'Priya Nair', 'initials' => 'PN', 'color' => '#16A34A', 'time' => '00:13:20', 'seconds' => 800, 'lang' => 'EN', 'important' => false, 'text' => 'On the AI pipeline side, our average summary latency is down to 4.8 seconds for a 45-minute meeting, and action-item precision is scoring 94% in human evals.'],
        ];
    }

    public static function tasks(): array
    {
        return [
            [
                'id' => 'TSK-201',
                'title' => 'Publish SOC2 compliance modal in Workspace Settings',
                'description' => 'Surface downloadable compliance attestations, encryption specs, and data retention controls.',
                'source_meeting' => 'Weekly Growth & Enterprise Pipeline Review',
                'meeting_id' => 'MM-4810',
                'assignee' => 'Marcus Vance',
                'assignee_initials' => 'MV',
                'assignee_color' => '#0EA5E9',
                'priority' => 'High',
                'due_date' => '2026-12-20',
                'status' => 'In Progress',
                'created_by' => 'MeetMind AI',
                'comments_count' => 3,
            ],
            [
                'id' => 'TSK-202',
                'title' => 'Design public share-link banner with CTA',
                'description' => 'Create clean attribution footer on shared AI Meeting Notes pages.',
                'source_meeting' => 'Weekly Growth & Enterprise Pipeline Review',
                'meeting_id' => 'MM-4810',
                'assignee' => 'Elena Rostova',
                'assignee_initials' => 'ER',
                'assignee_color' => '#8B5CF6',
                'priority' => 'Medium',
                'due_date' => '2026-12-18',
                'status' => 'To Do',
                'created_by' => 'MeetMind AI',
                'comments_count' => 2,
            ],
            [
                'id' => 'TSK-203',
                'title' => 'Deploy canary transcription worker (680ms VAD)',
                'description' => 'Roll out v3 streaming diarization to 25% of beta workspaces and monitor p99.',
                'source_meeting' => 'AI Transcription Latency & Speaker Diarization',
                'meeting_id' => 'MM-4804',
                'assignee' => 'Priya Nair',
                'assignee_initials' => 'PN',
                'assignee_color' => '#16A34A',
                'priority' => 'High',
                'due_date' => '2026-12-16',
                'status' => 'Review',
                'created_by' => 'Priya Nair',
                'comments_count' => 5,
            ],
            [
                'id' => 'TSK-204',
                'title' => 'Finalize LiveKit token expiry & reconnect flow',
                'description' => 'Ensure seamless token refresh when meetings exceed 2 hours.',
                'source_meeting' => 'Enterprise Security & SOC2 Audit Prep',
                'meeting_id' => 'MM-4822',
                'assignee' => 'Marcus Vance',
                'assignee_initials' => 'MV',
                'assignee_color' => '#0EA5E9',
                'priority' => 'High',
                'due_date' => '2026-12-15',
                'status' => 'Completed',
                'created_by' => 'Aarav Mehta',
                'comments_count' => 4,
            ],
            [
                'id' => 'TSK-205',
                'title' => 'Send CAB beta feedback recap to design partners',
                'description' => 'Include timeline for Jira two-way task sync and custom summary templates.',
                'source_meeting' => 'Customer Advisory Board: Beta Feedback',
                'meeting_id' => 'MM-4798',
                'assignee' => 'Daniel Park',
                'assignee_initials' => 'DP',
                'assignee_color' => '#0EA5E9',
                'priority' => 'Medium',
                'due_date' => '2026-12-17',
                'status' => 'To Do',
                'created_by' => 'MeetMind AI',
                'comments_count' => 1,
            ],
            [
                'id' => 'TSK-206',
                'title' => 'Verify responsive meeting controls on 375px viewports',
                'description' => 'Test bottom toolbar overflow drawer and swipeable video tiles.',
                'source_meeting' => 'Design System Review: Dark Meeting Room',
                'meeting_id' => 'MM-4823',
                'assignee' => 'Hannah Kim',
                'assignee_initials' => 'HK',
                'assignee_color' => '#EC4899',
                'priority' => 'Low',
                'due_date' => '2026-12-22',
                'status' => 'In Progress',
                'created_by' => 'Elena Rostova',
                'comments_count' => 2,
            ],
        ];
    }

    public static function teamMembers(): array
    {
        return [
            ['id' => 1, 'name' => 'Aarav Mehta', 'email' => 'aarav.mehta@acmelabs.io', 'role' => 'Organization Owner', 'department' => 'Product', 'status' => 'Active', 'last_active' => 'Online now', 'color' => '#5146E5', 'can_record' => true, 'can_ai' => true],
            ['id' => 2, 'name' => 'Elena Rostova', 'email' => 'elena.r@acmelabs.io', 'role' => 'Organization Admin', 'department' => 'Design', 'status' => 'Active', 'last_active' => '5 min ago', 'color' => '#8B5CF6', 'can_record' => true, 'can_ai' => true],
            ['id' => 3, 'name' => 'Marcus Vance', 'email' => 'marcus.v@acmelabs.io', 'role' => 'Manager', 'department' => 'Engineering', 'status' => 'Active', 'last_active' => '18 min ago', 'color' => '#0EA5E9', 'can_record' => true, 'can_ai' => true],
            ['id' => 4, 'name' => 'Priya Nair', 'email' => 'priya.nair@acmelabs.io', 'role' => 'Manager', 'department' => 'AI Research', 'status' => 'Active', 'last_active' => '1 hr ago', 'color' => '#16A34A', 'can_record' => true, 'can_ai' => true],
            ['id' => 5, 'name' => 'Lucas Chen', 'email' => 'lucas.chen@acmelabs.io', 'role' => 'Member', 'department' => 'Growth', 'status' => 'Active', 'last_active' => '2 hrs ago', 'color' => '#F59E0B', 'can_record' => true, 'can_ai' => true],
            ['id' => 6, 'name' => 'Nadia Patel', 'email' => 'nadia.p@acmelabs.io', 'role' => 'Member', 'department' => 'Marketing', 'status' => 'Active', 'last_active' => 'Yesterday', 'color' => '#16A34A', 'can_record' => false, 'can_ai' => true],
            ['id' => 7, 'name' => 'Daniel Park', 'email' => 'daniel.park@acmelabs.io', 'role' => 'Member', 'department' => 'Sales', 'status' => 'Invited', 'last_active' => 'Pending invite', 'color' => '#0EA5E9', 'can_record' => false, 'can_ai' => true],
            ['id' => 8, 'name' => 'Sophia Alverez', 'email' => 'sophia.a@acmelabs.io', 'role' => 'Member', 'department' => 'Security', 'status' => 'Inactive', 'last_active' => 'Dec 02, 2026', 'color' => '#EF4444', 'can_record' => true, 'can_ai' => false],
        ];
    }

    public static function libraryItems(): array
    {
        return [
            ['id' => 'LIB-01', 'title' => 'Weekly Growth & Enterprise Pipeline Review', 'type' => 'Video Recording + AI Pack', 'meeting_id' => 'MM-4810', 'date' => '2026-12-14', 'department' => 'Growth', 'status' => 'Completed', 'size' => '412 MB', 'duration' => '50 min', 'participants' => 'Lucas Chen, Aarav Mehta, Nadia Patel +3', 'archived' => false],
            ['id' => 'LIB-02', 'title' => 'AI Transcription Latency & Speaker Diarization', 'type' => 'AI Summary & Transcript', 'meeting_id' => 'MM-4804', 'date' => '2026-12-12', 'department' => 'AI Research', 'status' => 'Completed', 'size' => '248 MB', 'duration' => '40 min', 'participants' => 'Priya Nair, Marcus Vance, Aarav Mehta', 'archived' => false],
            ['id' => 'LIB-03', 'title' => 'Customer Advisory Board: Beta Feedback', 'type' => 'Executive Report (PDF)', 'meeting_id' => 'MM-4798', 'date' => '2026-12-10', 'department' => 'Product', 'status' => 'Completed', 'size' => '685 MB', 'duration' => '60 min', 'participants' => 'Aarav Mehta, Daniel Park, Elena Rostova +8', 'archived' => false],
            ['id' => 'LIB-04', 'title' => 'Q4 Architecture Blueprint & LiveKit Mesh Notes', 'type' => 'Meeting Document', 'meeting_id' => 'MM-4780', 'date' => '2026-12-06', 'department' => 'Engineering', 'status' => 'Completed', 'size' => '18 MB', 'duration' => '35 min', 'participants' => 'Marcus Vance, Priya Nair', 'archived' => true],
        ];
    }

    public static function notifications(): array
    {
        return [
            ['id' => 1, 'type' => 'AI Summary Generated', 'title' => 'AI Summary ready for Weekly Growth & Enterprise Pipeline Review', 'body' => '3 key decisions and 3 suggested action items are ready for review.', 'time' => '12 min ago', 'read' => false, 'icon' => 'sparkles', 'color' => '#8B5CF6', 'link' => '/ai-notes'],
            ['id' => 2, 'type' => 'Meeting Started', 'title' => 'Q4 Product Roadmap & AI Pipeline Sync is live', 'body' => '4 participants are currently in the room.', 'time' => '25 min ago', 'read' => false, 'icon' => 'video', 'color' => '#16A34A', 'link' => '/meeting-room/prejoin?id=MM-4821'],
            ['id' => 3, 'type' => 'Task Assigned', 'title' => 'New task assigned to Marcus Vance', 'body' => 'Publish SOC2 compliance modal in Workspace Settings (Due Dec 20).', 'time' => '1 hr ago', 'read' => false, 'icon' => 'check-square', 'color' => '#5146E5', 'link' => '/tasks'],
            ['id' => 4, 'type' => 'Meeting Reminder', 'title' => 'Upcoming tomorrow: Enterprise Security & SOC2 Audit Prep', 'body' => 'Starts at 10:00 AM IST · Hosted by Marcus Vance.', 'time' => '3 hrs ago', 'read' => true, 'icon' => 'bell', 'color' => '#F59E0B', 'link' => '/meetings'],
            ['id' => 5, 'type' => 'Meeting Invitation', 'title' => 'Elena Rostova invited you to Design System Review', 'body' => 'Dec 15 at 3:00 PM IST.', 'time' => 'Yesterday', 'read' => true, 'icon' => 'calendar', 'color' => '#0EA5E9', 'link' => '/calendar'],
            ['id' => 6, 'type' => 'Task Deadline Reminder', 'title' => 'Task due in 2 days: Deploy canary transcription worker', 'body' => 'Assigned to Priya Nair · High Priority.', 'time' => 'Yesterday', 'read' => true, 'icon' => 'clock', 'color' => '#EF4444', 'link' => '/tasks'],
            ['id' => 7, 'type' => 'Organization Invitation', 'title' => 'Daniel Park accepted invite to Acme Labs Inc.', 'body' => 'Added to Sales department as Member.', 'time' => '2 days ago', 'read' => true, 'icon' => 'user-plus', 'color' => '#16A34A', 'link' => '/team'],
        ];
    }

    public static function activities(): array
    {
        return [
            ['icon' => 'sparkles', 'color' => '#8B5CF6', 'title' => 'AI Summary Generated', 'desc' => 'Weekly Growth & Enterprise Pipeline Review summarized in 4.8s', 'time' => '12m ago'],
            ['icon' => 'check-circle', 'color' => '#5146E5', 'title' => 'Task Assigned', 'desc' => 'Marcus Vance assigned "Publish SOC2 compliance modal"', 'time' => '1h ago'],
            ['icon' => 'video', 'color' => '#16A34A', 'title' => 'Meeting Completed', 'desc' => 'Weekly Growth Review ended · 6 participants · 50m', 'time' => '5h ago'],
            ['icon' => 'user-plus', 'color' => '#0EA5E9', 'title' => 'Member Joined', 'desc' => 'Hannah Kim joined the Design workspace', 'time' => '1d ago'],
            ['icon' => 'calendar-plus', 'color' => '#F59E0B', 'title' => 'Meeting Created', 'desc' => 'Enterprise Security & SOC2 Audit Prep scheduled', 'time' => '2d ago'],
        ];
    }

    public static function superAdminData(): array
    {
        return [
            'stats' => [
                'organizations' => '1,284',
                'users' => '24,690',
                'meetings' => '148,320',
                'subscriptions' => '942',
                'mrr' => '$84,920',
                'ai_requests' => '1.42M',
            ],
            'organizations' => [
                ['id' => 'ORG-01', 'name' => 'Acme Labs Inc.', 'owner' => 'Aarav Mehta', 'plan' => 'Enterprise', 'users' => 64, 'meetings' => 412, 'storage' => '42.8 GB / 250 GB', 'ai_tokens' => '2.4M', 'status' => 'Active'],
                ['id' => 'ORG-02', 'name' => 'Nova Fintech Group', 'owner' => 'Claire Dubois', 'plan' => 'Business Pro', 'users' => 38, 'meetings' => 289, 'storage' => '28.1 GB / 100 GB', 'ai_tokens' => '1.8M', 'status' => 'Active'],
                ['id' => 'ORG-03', 'name' => 'Vertex Robotics', 'owner' => 'Kenji Sato', 'plan' => 'Business Pro', 'users' => 22, 'meetings' => 154, 'storage' => '14.6 GB / 100 GB', 'ai_tokens' => '920K', 'status' => 'Active'],
                ['id' => 'ORG-04', 'name' => 'Lumina Health AI', 'owner' => 'Dr. Maya Lin', 'plan' => 'Enterprise', 'users' => 112, 'meetings' => 845, 'storage' => '118.4 GB / 500 GB', 'ai_tokens' => '6.1M', 'status' => 'Active'],
                ['id' => 'ORG-05', 'name' => 'Orbit Creative Studio', 'owner' => 'Liam O’Connor', 'plan' => 'Starter', 'users' => 9, 'meetings' => 41, 'storage' => '3.2 GB / 20 GB', 'ai_tokens' => '180K', 'status' => 'Suspended'],
            ],
            'plans' => [
                ['id' => 'PLN-01', 'name' => 'Starter', 'price' => '$19/mo', 'meetings_limit' => '50 / mo', 'participants_limit' => '15 / meeting', 'storage_limit' => '20 GB', 'ai_limit' => '250K tokens', 'subscribers' => 318, 'active' => true],
                ['id' => 'PLN-02', 'name' => 'Business Pro', 'price' => '$49/mo', 'meetings_limit' => 'Unlimited', 'participants_limit' => '100 / meeting', 'storage_limit' => '100 GB', 'ai_limit' => '2M tokens', 'subscribers' => 482, 'active' => true],
                ['id' => 'PLN-03', 'name' => 'Enterprise', 'price' => '$149/mo', 'meetings_limit' => 'Unlimited', 'participants_limit' => '500 / meeting', 'storage_limit' => '500 GB', 'ai_limit' => '10M tokens', 'subscribers' => 142, 'active' => true],
            ],
            'payments' => [
                ['invoice' => 'INV-2026-9914', 'org' => 'Lumina Health AI', 'plan' => 'Enterprise', 'amount' => '$1,490.00', 'date' => '2026-12-14', 'method' => 'Visa •••• 4242', 'status' => 'Paid'],
                ['invoice' => 'INV-2026-9913', 'org' => 'Acme Labs Inc.', 'plan' => 'Enterprise', 'amount' => '$890.00', 'date' => '2026-12-13', 'method' => 'ACH Direct', 'status' => 'Paid'],
                ['invoice' => 'INV-2026-9912', 'org' => 'Nova Fintech Group', 'plan' => 'Business Pro', 'amount' => '$490.00', 'date' => '2026-12-12', 'method' => 'Mastercard •••• 8819', 'status' => 'Paid'],
                ['invoice' => 'INV-2026-9911', 'org' => 'Orbit Creative Studio', 'plan' => 'Starter', 'amount' => '$95.00', 'date' => '2026-12-10', 'method' => 'Visa •••• 1004', 'status' => 'Failed'],
            ],
            'logs' => [
                ['time' => '2026-12-14 17:42:10', 'category' => 'Meeting Event', 'actor' => 'Aarav Mehta (Acme Labs)', 'detail' => 'Started LiveKit room MM-4821 with recording enabled', 'level' => 'Info'],
                ['time' => '2026-12-14 17:31:04', 'category' => 'Admin Activity', 'actor' => 'Platform Admin', 'detail' => 'Updated Enterprise AI token soft-cap from 8M to 10M', 'level' => 'Info'],
                ['time' => '2026-12-14 16:58:22', 'category' => 'Payment Event', 'actor' => 'Stripe Webhook', 'detail' => 'Invoice INV-2026-9914 settled ($1,490.00)', 'level' => 'Success'],
                ['time' => '2026-12-14 16:12:49', 'category' => 'Failed Login', 'actor' => 'unknown@orbit.co', 'detail' => '3 consecutive invalid password attempts blocked (IP 198.51.100.42)', 'level' => 'Warning'],
                ['time' => '2026-12-14 15:40:11', 'category' => 'API Error', 'actor' => 'Gemini Worker #3', 'detail' => 'Transient 429 rate limit retried and succeeded in 1.2s', 'level' => 'Warning'],
                ['time' => '2026-12-14 14:15:00', 'category' => 'Login Log', 'actor' => 'Elena Rostova (Acme Labs)', 'detail' => 'Authenticated via Google OAuth 2.0', 'level' => 'Info'],
            ],
        ];
    }
}
