# Dasmariñas City Flood Hotspot & DRRM Incident Reporting System

A full-stack civic web application built with **PHP (PDO)**, **MySQL**, **Tailwind CSS**, and **Leaflet.js** for real-time flood incident reporting, road passability tracking, and disaster response coordination across all **75 barangays of Dasmariñas City, Cavite**.

---

## Key Features

- **Interactive Dasmariñas City Flood Map (`Leaflet.js`):** Bounded strictly to Dasmariñas City coordinates (`14.23°N–14.38°N, 120.89°E–121.02°E`), plotting **Flooded / Active Hotspots** vs. **Non-Flooded / Clear Barangays** with popups showing affected residents, road passability, and multi-year flood history.
- **Complete 75-Barangay Impact & Historical Analytics:** Tracks currently affected residents, total recorded affected residents, and historical flood frequency across past years for every barangay in Dasmariñas.
- **Role-Based Access Control (RBAC):**
  - **Residents:** Submit geotagged flood/drainage reports with photo evidence, monitor road passability, retract active reports when water subsides, and receive real-time status notifications.
  - **BDRRM / DRRM Officers:** Verify incoming reports, update road passability (`Passable to All Vehicles`, `Heavy Vehicles Only`, `Impassable`), dispatch clearing crews, and mark incidents **Done / Resolved** or **Not Done**.
  - **City Administrators (`admin/`):** Manage user roles, suspend/unsuspend accounts, update multi-year barangay flood records, mark reports Done/Not Done, and audit system-wide activity logs.
- **Automated Resident Notifications:** Updating any report's resolution status (`Done / Resolved` or active dispatch) automatically notifies the reporting resident with officer remarks and an unread badge counter.
- **Security & Audit Trail:** Implements PDO prepared statements, `password_hash()` / `password_verify()`, XSS input sanitization (`htmlspecialchars`), file upload validation (`JPG`/`PNG` up to 5 MB), and timestamped `activity_logs` (`Asia/Manila`).

---

## Tech Stack

- **Backend:** PHP 8.0+ (PDO MySQL)
- **Database:** MySQL / MariaDB (`dasma_flood_hotspot`)
- **Frontend:** HTML5, Tailwind CSS (CDN), Vanilla JavaScript, Leaflet.js
- **Local Server:** XAMPP (Apache + MySQL)

---

Important: After extracting the GitHub ZIP inside htdocs, move the inner FloodHotspotReporting folder out of dasma-flood-hotspot-reporting-main directly into htdocs/FloodHotspotReporting/ (and delete the empty -main folder) so all internal routes and quick demo logins work without a 404 error.

---

## Project Structure

```text
FloodHotspotReporting/
├── admin/                                     # City Administrator Portal (RBAC-protected)
│   ├── core/
│   │   ├── handleForms.php                    # Admin POST handlers (ban/unban, role changes, admin registration)
│   │   └── models.php                         # Admin PDO queries (user moderation, role management)
│   ├── alladmins.php                          # Directory of registered City Admins
│   ├── allusers.php                           # Directory of all Resident & Officer accounts
│   ├── index.php                              # Admin dashboard & quick user/incident controls
│   ├── login.php                              # Dedicated administrator login entry
│   ├── navbar.php                             # Admin navigation bar
│   ├── register-an-admin.php                  # Form to register new City Admin accounts
│   └── suspend-an-account.php                 # Account suspension & reactivation confirmation view
├── core/                                      # Core Backend Logic & Database Layer
│   ├── dbConfig.php                           # PDO connection, Asia/Manila timezone, & auto-schema initializer
│   ├── handleForms.php                        # Main POST handlers (auth, report CRUD, Done/Not Done, retraction)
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
├── delete-report.php                          # Report deletion confirmation & handler
├── edit-report.php                            # Report & DRRM status/passability update form
├── index.php                                  # Main interactive Dasmariñas flood map & live incident feed
├── login.php                                  # Split-screen authentication portal with quick demo access
├── my-reports.php                             # Resident personal report tracker & retraction page
├── navbar.php                                 # Main navigation bar with role links & notification badge
├── notifications.php                          # Resident DRRM/Admin resolution notification inbox
├── profile.php                                # User profile & account details view
├── register.php                               # Resident self-registration page
├── submit-report.php                          # Resident flood incident submission form
├── suspended-account-error.php                # Access-denied notice for suspended accounts
├── viewuser.php                               # Individual user profile & report history view
└── README.md                                  # Project documentation & setup guide
