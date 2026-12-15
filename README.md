# MeetMind AI

**Tagline:** *Meet. Discuss. Understand. Execute.*

MeetMind AI is an AI-powered video conferencing and meeting intelligence SaaS platform built with Core PHP 8.2+, Bootstrap 5, Lucide Icons, Chart.js, SweetAlert2, Flatpickr, and a LiveKit-ready WebRTC meeting room.

## Running Locally

### Option 1: PHP Built-in Server
```bash
cd c:\xampp\htdocs\meet
php -S 127.0.0.1:8080 -t public
```
Open `http://127.0.0.1:8080/dashboard`

### Option 2: XAMPP Apache
Ensure Apache is running and open:
`http://localhost/meet/`

## Key Modules Implemented
- **Authentication:** Login, Register, Forgot/Reset Password, Email Verification, Accept Organization Invitation
- **Workspace:** Dashboard, Meetings Listing, Schedule Meeting, Instant Meeting, Calendar (Day/Week/Month + drag-and-drop), Team Members (RBAC)
- **Live Meeting Room:** Dark-theme Pre-Join Device Check, Live Video Grid (1/2/2x2/paginated), Screen Share, Participants Panel, Chat Panel, AI Assistant Panel, Meeting Details, Emoji Reactions, End Screen
- **AI Intelligence:** AI Meeting Notes (editable, MOM/PDF/DOCX export, task conversion), Transcripts (searchable, timestamp jump, TXT/PDF/DOCX export), Action Items (List/Kanban/Calendar), Meeting Library + AI Search
- **Management:** Reports & Analytics (6 Chart.js charts + CSV/PDF export), Subscription, Notifications, Settings (including Light/Dark/System theme switcher)
- **Super Admin Panel:** Separate navigation & layout across all 11 platform administration views
