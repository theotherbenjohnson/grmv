# GRMV - Global Recruiters of Moon Valley

## Project Brief

### Overview
A hosted Laravel/Livewire web application for recruiters to manage candidates, job postings, and intake calls. Automates the generation of candidate profiles by parsing resumes and LinkedIn PDFs, allowing editable exports in multiple formats. Supports multi-user roles (admin/recruiter) with shared access.

### Core Features

#### 1. Authentication
- Email/password login
- Admin-created users only
- Roles: Admin, Recruiter

#### 2. User Access Control
- Admin and Recruiter roles have full access to all records
- Multi-user structure with role-based permissions

#### 3. Dashboard
- Summary stats (total candidates, jobs, interviews this week)
- Recent activity feed
- Quick links: Add Candidate, Start Intake Call
- Filtered views (e.g., "Interview Stage")

#### 4. Candidate Management
- Add/edit candidates
- Track status across predefined stages:
  - New Lead
  - Intake Complete
  - Resume Imported
  - Profile Generated
  - Matched to Job(s)
  - Submitted to Client
  - Interview Scheduled
  - Offer Extended
  - Hired
  - Archived / Rejected
- Intake call form (editable, draft-saving)
- Pre-fill from resume or LinkedIn PDF if available
- Manual override supported

#### 5. Job Postings
- Add/edit jobs
- Link multiple candidates to a job
- Link multiple jobs to a candidate
- Add internal notes per link (e.g., status updates)

#### 6. Resume & LinkedIn Import
- Upload formats supported:
  - Resume: .pdf, .doc, .docx, .md, .txt
  - LinkedIn: .pdf only
- Files stored (not in-memory)
- Extracted data shown in editable form

#### 7. Profile Generation
- Combine extracted resume + LinkedIn + intake data
- Editable profile builder with:
  - Templates (brief, detailed)
  - Toggleable sections
  - Customizable order, text styling
  - Branding options: logo, header/footer
  - Optional: Combine with resume into single export

#### 8. Export Options
- File formats for profiles, resumes, LinkedIn:
  - .pdf, .docx, .md, .txt, .html
- Download one-by-one
- Visibility of unmodified originals

#### 9. Search & Filter
- Filter/search candidates by:
  - Skills
  - Location
  - Status

#### 10. Platform & Tech Stack
- Laravel + Livewire
- TailwindCSS UI
- MySQL backend
- File storage: AWS S3
- Mobile responsive
- Hosted web app (maintained by developer)

#### 11. Data Handling
- "Last modified" timestamp shown
- No audit logging
- No external integrations or exports

### Project Status
- Starting development
- Basic Laravel installation complete 