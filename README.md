# BarangayConnect — Barangay Management System

Academic prototype built with PHP, MySQL, HTML, CSS, and JavaScript-compatible browser features.

## Included modules
- Login/logout with PHP sessions and password hashing
- Dashboard summary cards
- Resident information management (CRUD + search)
- Barangay officials management (CRUD + search)
- Blotter/incident record management (CRUD + search)
- Certificate request management (CRUD + search)
- Community announcements management (CRUD + search)

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- MySQL 5.7+/MariaDB with generated-column support
- Web browser

## Installation in XAMPP
1. Extract the `Barangay_Management_System` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database.sql`, and run it. It creates `barangay_management`.
5. If your MySQL root account has a password, update `config/database.php`.
6. Visit `http://localhost/Barangay_Management_System/login.php`.
7. Demo login: `admin` / `password`.

## Important
- This is a classroom demonstration project, not a production government system.
- Change the default administrator password before any real use.
- Add role-based permissions, audit logs, encrypted backups, stronger validation, privacy notices, and deployment security before production.
- Blotter and resident records are sensitive. Use fictional sample data for class demos.
- For improved security, the delete action should be changed to a POST form in a production release.

## Suggested test cases
1. Valid login opens dashboard; invalid login is rejected.
2. Add a resident and verify it appears in the residents list and dashboard count.
3. Search residents by first name.
4. Edit a resident and verify updated values.
5. Add an official, blotter record, certificate request, and announcement.
6. Delete a sample record and verify it disappears.
7. Log out and verify protected pages redirect to login.

## Folder map
- `index.php` — dashboard
- `login.php`, `logout.php` — authentication
- `residents.php`, `officials.php`, `blotter.php`, `certificates.php`, `announcements.php` — management modules
- `config/database.php` — PDO database connection
- `includes/` — shared authentication and page layout
- `database.sql` — schema and demo data
- `Documentation.docx` — project documentation
- `Project_Proposal.docx` — proposal
- `Presentation.pptx` — defense slides
- `Demo_Video_Guide.docx` — recording plan and narration
