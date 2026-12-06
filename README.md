# Dasmariñas City Flood Hotspot & DRRM Incident Reporting System

A full-stack civic web application built with **PHP (PDO)**, **MySQL**, **Tailwind CSS**, and **Leaflet.js** for real-time flood incident reporting, road passability tracking, and disaster response coordination across all **75 barangays of Dasmariñas City, Cavite**.

---

## Key Features

- **Interactive Dasmariñas City Flood Map (`Leaflet.js`):** Bounded strictly to Dasmariñas City coordinates (`14.23°N–14.38°N, 120.89°E–121.02°E`), plotting **Flooded / Active Hotspots** (red markers) vs. **Non-Flooded / Clear Barangays** (green markers) with popups showing affected residents, road passability, and multi-year flood history.
- **Complete 75-Barangay Impact & Historical Analytics:** Tracks currently affected residents, total recorded affected residents, and historical flood frequency across past years for every barangay in Dasmariñas.
- **Role-Based Access Control (RBAC):**
  - **Residents:** Submit geotagged flood/drainage reports (`Flash Flood`, `Clogged Drainage`, `Overflowing Creek`, `Street Flooding`, `Road Washout`) with photo evidence, edit/delete unverified submissions, retract active reports when water subsides, and receive real-time status notifications.
  - **BDRRM / DRRM Officers:** Verify incoming reports on the live feed, update road passability (`Passable to All Vehicles`, `Heavy Vehicles Only`, `Impassable`), dispatch clearing crews, and mark incidents **Done / Resolved** or **Not Done**.
  - **City Administrators (`admin/`):** Manage user roles, suspend/unsuspend accounts, update multi-year barangay flood records, mark reports Done/Not Done, register new administrators, and audit system-wide activity logs.
- **Automated Resident Notifications:** Updating any report's resolution status (`Done / Resolved` or active dispatch) automatically notifies the reporting resident with officer/admin remarks and updates the unread badge counter.
- **Security & Audit Trail:** Implements PDO prepared statements, `password_hash()` / `password_verify()`, XSS input sanitization (`htmlspecialchars`), strict password policy enforcement (`>8` characters with uppercase, lowercase, and numeric characters), file upload validation (`JPG`/`PNG` up to 5 MB), and timestamped `activity_logs` (`Asia/Manila`).

---

## Tech Stack

- **Backend:** PHP 8.0+ (PDO MySQL)
- **Database:** MySQL / MariaDB (`dasma_flood_hotspot`)
- **Frontend:** HTML5, Tailwind CSS (CDN), Vanilla JavaScript, Leaflet.js
- **Local Server:** XAMPP (Apache + MySQL)

---

## Local Installation & Setup

1. **Download or Clone into XAMPP `htdocs`:**
   - Clone this repository or download the ZIP archive from GitHub and extract it inside your XAMPP `htdocs` directory (`C:\xampp\htdocs\` on Windows or `/opt/lampp/htdocs/` on Linux/macOS).
2. **Start Local Services:**
   - Open the **XAMPP Control Panel** and start both **Apache** and **MySQL**.
3. **Import the Database:**
   - Open **`http://localhost/phpmyadmin`**, navigate to the **Import** tab, and import **`sql/dasma_flood_hotspot_1000residents.sql`** (which creates the `dasma_flood_hotspot` database, all 75 barangays, core demo accounts, and 1,000 Resident accounts).
   - *(Alternatively, importing `sql/data.sql` initializes the clean 6-table schema.)*
4. **Launch the Application:**
   - Visit **`http://localhost/FloodHotspotReporting/login.php`** in your browser.
   - Use the **Quick Demo Role Access** buttons on the login screen (`Resident`, `DRRM Officer`, or `City Admin` — password: `Burol2026!`) or register a new Resident account.

---

> **Important:** After extracting the GitHub ZIP inside `htdocs`, move the inner **`FloodHotspotReporting`** folder out of `dasma-flood-hotspot-reporting-main` directly into **`htdocs/FloodHotspotReporting/`** (and delete the empty `-main` folder) so all internal routes and quick demo logins work without a 404 error.

---

## Database Architecture (`dasma_flood_hotspot`)

The relational MySQL schema consists of **6 normalized InnoDB tables** supporting incident reporting, geospatial risk tracking, and full system accountability:

- **`users`**: Stores all registered accounts—residents who report floods, officers who verify and update reports, and admins who manage accounts—along with each user's `role` (`Resident`, `Officer`, or `Admin`), `is_admin` flag, and `is_suspended` status.
- **`barangays`**: Contains all **75 barangays of Dasmariñas City**, mapped with geographic coordinates (`latitude`, `longitude`), a `flood_risk_level` (`Low`, `Moderate`, or `High`), and historical flood frequency (`past_years_affected_count`).
- **`incident_reports`**: The core reporting table. Each entry logs a flood report (`Flash Flood`, `Clogged Drainage`, `Overflowing Creek`, `Street Flooding`, or `Road Washout`) along with its severity level, road passability, affected resident count, current status, and photo evidence. `is_done` is set to `1` once a report is closed (resolved, rejected, or retracted).
- **`status_logs`**: Tracks the complete history of status transitions per report, recording who made the change (an officer, an admin, or the reporting resident retracting their submission), `previous_status`, `new_status`, and official remarks.
- **`activity_logs`**: Maintains a timestamped audit trail of key system actions, including registrations, report submissions, edits and deletions, status updates, resident retractions, account suspensions/unsuspensions, role changes, and barangay historical record updates.
- **`notifications`**: Manages automated alerts delivered to users regarding specific reports, storing the alert `title`, `message`, and read status (`is_read`).

---

## Project Structure

```text
FloodHotspotReporting/
├── admin/                                     # City Administrator Portal (RBAC-protected)
│   ├── core/
│   │   ├── dbConfig.php                       # Shared database configuration loader
│   │   ├── handleForms.php                    # Admin POST handlers (status updates, ban/unban, role changes, admin registration)
│   │   ├── models.php                         # Admin PDO queries (user moderation, role management, barangay history updates)
│   │   └── validate.php                       # Shared validation & sanitization loader
│   ├── activitylogs.php                       # Admin view of system-wide audit logs
│   ├── alladmins.php                          # Directory of registered City Admins
│   ├── allusers.php                           # Directory of all Resident & Officer accounts
│   ├── index.php                              # Admin dashboard (report resolution, account suspension, & 75-barangay history)
│   ├── login.php                              # Dedicated administrator login portal
│   ├── navbar.php                             # Admin navigation bar
│   ├── profile.php                            # Administrator profile view
│   ├── register-an-admin.php                  # Form to register new City Admin accounts
│   └── suspend-an-account.php                 # Account suspension & reactivation confirmation view
├── core/                                      # Core Backend Logic & Database Layer
│   ├── dbConfig.php                           # PDO connection, Asia/Manila timezone, & auto-schema initializer
│   ├── handleForms.php                        # Main POST handlers (auth, report CRUD, Done/Not Done, retraction, notifications)
│   ├── models.php                             # Normalized PDO queries for users, barangays, reports, & logs
│   └── validate.php                           # Input sanitization (XSS) & password strength validation
├── sql/                                       # Database Schema & Populated Dataset
│   ├── data.sql                               # Base relational schema (6 normalized InnoDB tables)
│   └── dasma_flood_hotspot_1000residents.sql  # Full database dump (75 barangays + 1,000 Resident accounts)
├── tests/                                     # Automated Testing Suite
│   └── run_tests.php                          # Rollback-safe integration, RBAC, & security test runner
├── uploads/                                   # Resident-uploaded incident photo evidence (JPG/PNG)
├── .gitignore                                 # Excludes runtime uploaded images and OS/IDE temp files
├── activitylogs.php                           # System-wide timestamped audit trail
├── allusers.php                               # Public/staff user directory
├── barangay-impact.php                        # 75-barangay affected resident & multi-year flood history table
├── delete-report.php                          # Unverified report deletion confirmation & handler
├── edit-report.php                            # Resident unverified flood report edit form
├── index.php                                  # Main interactive Dasmariñas flood map, live feed, & DRRM officer controls
├── login.php                                  # Split-screen authentication portal with quick demo access
├── my-reports.php                             # Resident personal report tracker & retraction page
├── navbar.php                                 # Main navigation bar with role links & unread notification badge
├── notifications.php                          # Resident DRRM/Admin resolution notification inbox
├── profile.php                                # User profile & account details view
├── register.php                               # Resident self-registration page
├── submit-report.php                          # Resident flood incident submission form
├── suspended-account-error.php                # Access-denied notice for suspended accounts
├── viewuser.php                               # Individual user profile & report history view
└── README.md                                  # Project documentation & setup guide
