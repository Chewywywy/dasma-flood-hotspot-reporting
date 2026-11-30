<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$BASE_URL = "/FloodHotspotReporting";
$host = "localhost";
$user = "root";
$password = "";
$dbname = "dasma_flood_hotspot";

try {
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    $pdo->exec("SET time_zone = '+08:00';");
    date_default_timezone_set('Asia/Manila');

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbname}`");

    if ($pdo->query("SHOW TABLES LIKE 'users'")->rowCount() === 0) {
        $schemaSql = file_get_contents(__DIR__ . "/../sql/data.sql");
        $pdo->exec($schemaSql);

        // 1. Seed Users (Password for all: Burol2026!)
        $hash = password_hash("Burol2026!", PASSWORD_DEFAULT);
        $uStmt = $pdo->prepare("INSERT INTO users (user_id, full_name, email, contact_no, password, role, is_admin, is_suspended, date_added) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $usersSeed = [
            [1, 'Juan Dela Cruz', 'resident@dasma.ph', '09171234567', $hash, 'Resident', 0, 0, '2026-10-01 08:00:00'],
            [2, 'Carlo Reyes', 'officer@dasma.ph', '09181234567', $hash, 'Officer', 0, 0, '2026-10-01 08:05:00'],
            [3, 'Kap. Maria Santos', 'admin@dasma.ph', '09191234567', $hash, 'Admin', 1, 0, '2026-10-01 08:10:00'],
            [4, 'Superadmin Dasma CDRRMO', 'superadmin@dasma.ph', '09170000001', $hash, 'Admin', 1, 0, '2026-10-01 08:12:00'],
            [5, 'Kagawad Roberto Mendoza', 'roberto.mendoza@dasma.ph', '09172345678', $hash, 'Admin', 1, 0, '2026-10-03 09:15:00'],
            [6, 'Angelica Bautista', 'angelica.bautista@dasma.ph', '09182345678', $hash, 'Officer', 0, 0, '2026-10-05 10:30:00'],
            [7, 'Mark Anthony Villanueva', 'mark.villanueva@dasma.ph', '09192345678', $hash, 'Officer', 0, 0, '2026-10-08 11:00:00'],
            [8, 'Clarissa Mae Navarro', 'clarissa.navarro@gmail.com', '09153456789', $hash, 'Resident', 0, 0, '2026-10-12 13:20:00'],
            [9, 'John Paul Ramos', 'jp.ramos@gmail.com', '09164567890', $hash, 'Resident', 0, 0, '2026-10-15 14:45:00'],
            [10, 'Kristine Joy Dizon', 'kristine.dizon@gmail.com', '09175678901', $hash, 'Resident', 0, 0, '2026-10-18 16:10:00'],
            [11, 'Marlon Ocampo', 'marlon.ocampo@gmail.com', '09186789012', $hash, 'Resident', 0, 0, '2026-10-21 09:05:00'],
            [12, 'Patricia Anne Tolentino', 'patricia.tolentino@gmail.com', '09197890123', $hash, 'Resident', 0, 0, '2026-10-25 10:50:00'],
            [13, 'Dennis Soriano', 'dennis.soriano@gmail.com', '09208901234', $hash, 'Resident', 0, 0, '2026-11-02 15:15:00'],
            [14, 'Shiela Marie Evangelista', 'shiela.evangelista@gmail.com', '09219012345', $hash, 'Resident', 0, 0, '2026-11-05 17:40:00'],
            [15, 'Rafaelito Cruz', 'rafael.cruz@gmail.com', '09220123456', $hash, 'Resident', 0, 0, '2026-11-10 08:30:00'],
            [16, 'Bong Magno', 'bong.magno@gmail.com', '09231234567', $hash, 'Resident', 0, 1, '2026-11-12 12:00:00']
        ];
        foreach ($usersSeed as $u) { $uStmt->execute($u); }

        // 2. Seed ALL 75 Barangays of Dasmariñas City, Cavite with coordinates & multi-year historical data
        $all75Barangays = [
            ["Burol Main", "Burol Cluster", 14.3278, 120.9462, "High", 14, "Affected 14 times (2020-2025) along Congressional Rd & Pasong Bayog"],
            ["Burol I", "Burol Cluster", 14.3315, 120.9438, "Moderate", 9, "Affected 9 times (2020-2025) during habagat downpours"],
            ["Burol II", "Burol Cluster", 14.3242, 120.9495, "High", 11, "Affected 11 times (2020-2025) near creekside easements"],
            ["Burol III", "Burol Cluster", 14.3210, 120.9522, "Moderate", 7, "Affected 7 times (2020-2025) along low-lying perimeter drains"],
            ["Cristina Homes", "DBB / Area Cluster", 14.3292, 120.9612, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Datu Esmael (Bago-a-Ingud)", "DBB / Area Cluster", 14.3338, 120.9675, "Moderate", 6, "Affected 6 times (2020-2025)"],
            ["Emmanuel Bergado I", "DBB / Area Cluster", 14.3365, 120.9620, "Low", 4, "Affected 4 times (2020-2025)"],
            ["Emmanuel Bergado II", "DBB / Area Cluster", 14.3380, 120.9645, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Fatima I", "DBB / Area Cluster", 14.3255, 120.9660, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["Fatima II", "DBB / Area Cluster", 14.3238, 120.9685, "Moderate", 6, "Affected 6 times (2020-2025)"],
            ["Fatima III", "DBB / Area Cluster", 14.3215, 120.9705, "Low", 4, "Affected 4 times (2020-2025)"],
            ["H-2", "DBB / Area Cluster", 14.3270, 120.9740, "Moderate", 7, "Affected 7 times (2020-2025)"],
            ["Langkaan I", "South / Industrial Cluster", 14.2895, 120.9410, "High", 12, "Affected 12 times (2020-2025) along Governor's Drive"],
            ["Langkaan II", "South / Industrial Cluster", 14.2760, 120.9515, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["Luzviminda I", "DBB / Area Cluster", 14.3195, 120.9635, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Luzviminda II", "DBB / Area Cluster", 14.3175, 120.9655, "Low", 4, "Affected 4 times (2020-2025)"],
            ["Paliparan I", "East / Paliparan Cluster", 14.2880, 120.9850, "Moderate", 9, "Affected 9 times (2020-2025)"],
            ["Paliparan II", "East / Paliparan Cluster", 14.2815, 120.9960, "High", 13, "Affected 13 times (2020-2025) along Molino-Paliparan Rd"],
            ["Paliparan III", "East / Paliparan Cluster", 14.2735, 121.0045, "High", 15, "Affected 15 times (2020-2025) near Mabuhay City low zones"],
            ["Sabang", "North / Aguinaldo Cluster", 14.3510, 120.9415, "High", 16, "Affected 16 times (2020-2025) along Emilio Aguinaldo Hwy"],
            ["Salawag", "Northeast / Molino Cluster", 14.3245, 120.9855, "High", 17, "Affected 17 times (2020-2025) near Salawag Crossing & creek"],
            ["Salitran I", "North / Salitran Cluster", 14.3455, 120.9380, "High", 13, "Affected 13 times (2020-2025) along Aguinaldo Hwy"],
            ["Salitran II", "North / Salitran Cluster", 14.3480, 120.9445, "High", 14, "Affected 14 times (2020-2025) near Central Mall / Salitran"],
            ["Salitran III", "North / Salitran Cluster", 14.3425, 120.9480, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["Salitran IV", "North / Salitran Cluster", 14.3400, 120.9520, "Moderate", 7, "Affected 7 times (2020-2025)"],
            ["Sampaloc I", "Central / Pala-Pala Cluster", 14.3110, 120.9420, "High", 12, "Affected 12 times (2020-2025) near Pala-Pala intersection"],
            ["Sampaloc II", "Central / Pala-Pala Cluster", 14.3045, 120.9475, "Moderate", 9, "Affected 9 times (2020-2025)"],
            ["Sampaloc III", "Central / Pala-Pala Cluster", 14.2985, 120.9535, "Moderate", 7, "Affected 7 times (2020-2025)"],
            ["Sampaloc IV", "Central / Pala-Pala Cluster", 14.2930, 120.9625, "High", 11, "Affected 11 times (2020-2025) along Governor's Drive"],
            ["Sampaloc V", "Central / Pala-Pala Cluster", 14.3080, 120.9560, "Low", 4, "Affected 4 times (2020-2025)"],
            ["San Agustin I", "Central / Bayan Cluster", 14.3220, 120.9365, "High", 13, "Affected 13 times (2020-2025) near Imus River tributary"],
            ["San Agustin II", "Central / Bayan Cluster", 14.3165, 120.9375, "Moderate", 9, "Affected 9 times (2020-2025)"],
            ["San Agustin III", "Central / Bayan Cluster", 14.3135, 120.9395, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["San Andres I", "DBB / Area Cluster", 14.3310, 120.9545, "Low", 4, "Affected 4 times (2020-2025)"],
            ["San Andres II", "DBB / Area Cluster", 14.3328, 120.9565, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Antonio de Padua I", "DBB / Area Cluster", 14.3350, 120.9585, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Antonio de Padua II", "DBB / Area Cluster", 14.3368, 120.9600, "Low", 2, "Affected 2 times (2020-2025)"],
            ["San Dionisio", "DBB / Area Cluster", 14.3265, 120.9585, "Moderate", 6, "Affected 6 times (2020-2025)"],
            ["San Esteban", "DBB / Area Cluster", 14.3248, 120.9610, "Low", 4, "Affected 4 times (2020-2025)"],
            ["San Francisco I", "DBB / Area Cluster", 14.3205, 120.9735, "Moderate", 7, "Affected 7 times (2020-2025)"],
            ["San Francisco II", "DBB / Area Cluster", 14.3188, 120.9755, "Low", 5, "Affected 5 times (2020-2025)"],
            ["San Isidro Labrador I", "DBB / Area Cluster", 14.3342, 120.9510, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Isidro Labrador II", "DBB / Area Cluster", 14.3358, 120.9530, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Jose", "West / Bayan Cluster", 14.3325, 120.9320, "High", 14, "Affected 14 times (2020-2025) along river embankment"],
            ["San Juan", "West / Bayan Cluster", 14.3295, 120.9335, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["San Lorenzo Ruiz I", "DBB / Area Cluster", 14.3155, 120.9680, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Lorenzo Ruiz II", "DBB / Area Cluster", 14.3140, 120.9700, "Low", 2, "Affected 2 times (2020-2025)"],
            ["San Luis I", "DBB / Area Cluster", 14.3125, 120.9615, "Moderate", 6, "Affected 6 times (2020-2025)"],
            ["San Luis II", "DBB / Area Cluster", 14.3110, 120.9640, "Low", 4, "Affected 4 times (2020-2025)"],
            ["San Manuel I", "DBB / Area Cluster", 14.3302, 120.9642, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Manuel II", "DBB / Area Cluster", 14.3318, 120.9660, "Low", 2, "Affected 2 times (2020-2025)"],
            ["San Mateo", "DBB / Area Cluster", 14.3285, 120.9695, "Moderate", 5, "Affected 5 times (2020-2025)"],
            ["San Miguel I", "Central / Bayan Cluster", 14.3260, 120.9410, "Moderate", 9, "Affected 9 times (2020-2025) bordering Burol"],
            ["San Miguel II", "Central / Bayan Cluster", 14.3245, 120.9428, "Moderate", 7, "Affected 7 times (2020-2025)"],
            ["San Nicolas I", "DBB / Area Cluster", 14.3385, 120.9560, "Low", 3, "Affected 3 times (2020-2025)"],
            ["San Nicolas II", "DBB / Area Cluster", 14.3402, 120.9580, "Low", 2, "Affected 2 times (2020-2025)"],
            ["San Roque", "DBB / Area Cluster", 14.3225, 120.9565, "Low", 4, "Affected 4 times (2020-2025)"],
            ["San Simon", "DBB / Area Cluster", 14.3168, 120.9585, "Moderate", 6, "Affected 6 times (2020-2025)"],
            ["Santa Cristina I", "DBB / Area Cluster", 14.3330, 120.9715, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Santa Cristina II", "DBB / Area Cluster", 14.3348, 120.9735, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Santa Cruz I", "DBB / Area Cluster", 14.3298, 120.9518, "Low", 4, "Affected 4 times (2020-2025)"],
            ["Santa Cruz II", "DBB / Area Cluster", 14.3312, 120.9532, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Santa Fe", "DBB / Area Cluster", 14.3182, 120.9605, "Moderate", 5, "Affected 5 times (2020-2025)"],
            ["Santa Lucia", "DBB / Area Cluster", 14.3218, 120.9675, "Low", 4, "Affected 4 times (2020-2025)"],
            ["Santa Maria", "DBB / Area Cluster", 14.3235, 120.9720, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Santo Cristo", "DBB / Area Cluster", 14.3275, 120.9548, "Low", 3, "Affected 3 times (2020-2025)"],
            ["Santo Niño I", "DBB / Area Cluster", 14.3150, 120.9550, "Moderate", 5, "Affected 5 times (2020-2025)"],
            ["Santo Niño II", "DBB / Area Cluster", 14.3132, 120.9570, "Low", 4, "Affected 4 times (2020-2025)"],
            ["Victoria Reyes", "East / Victoria Cluster", 14.3065, 120.9785, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["Zone I (Poblacion)", "Poblacion / City Proper", 14.3268, 120.9362, "High", 11, "Affected 11 times (2020-2025) near City Plaza & creek"],
            ["Zone I-B", "Poblacion / City Proper", 14.3282, 120.9378, "Moderate", 7, "Affected 7 times (2020-2025)"],
            ["Zone II (Poblacion)", "Poblacion / City Proper", 14.3252, 120.9350, "Moderate", 8, "Affected 8 times (2020-2025)"],
            ["Zone III (Poblacion)", "Poblacion / City Proper", 14.3238, 120.9342, "High", 10, "Affected 10 times (2020-2025)"],
            ["Zone IV (Poblacion)", "Poblacion / City Proper", 14.3275, 120.9345, "Moderate", 9, "Affected 9 times (2020-2025)"],
            ["H-2 (Upper Bagong Bayan)", "DBB / Area Cluster", 14.3290, 120.9765, "Low", 3, "Affected 3 times (2020-2025)"]
        ];

        $bStmt = $pdo->prepare("INSERT INTO barangays (barangay_name, district_or_area, latitude, longitude, flood_risk_level, past_years_affected_count, past_years_notes, added_by) VALUES (?, ?, ?, ?, ?, ?, ?, 'Superadmin Dasma CDRRMO')");
        foreach ($all75Barangays as $b) { $bStmt->execute($b); }

        // 3. Seed 14 Realistic Incident Reports across Dasmariñas Barangays (Active Flooded + Done/Resolved)
        $reportsSeed = [
            [1, 1, 'Congressional Rd Corner Kadiwa Park', 'Flash Flood', 'Knee-Deep', 'Heavy Vehicles Only', 145, 'Water rising fast near Kadiwa Park drainage inlet; 145 residents in low-lying homes affected.', 'Verified Active', 0, '2026-11-30 07:15:00', 'Juan Dela Cruz', '2026-11-30 07:32:00', 'Carlo Reyes'],
            [8, 21, 'Salawag Crossing & Creekside', 'Overflowing Creek', 'Waist-Deep or Higher', 'Impassable', 320, 'Salawag creek overflowed onto main intersection; 320 residents affected and road impassable.', 'Verified Active', 0, '2026-11-30 07:42:00', 'Clarissa Mae Navarro', '2026-11-30 08:01:00', 'Angelica Bautista'],
            [9, 20, 'Emilio Aguinaldo Hwy - Sabang Bridge', 'Flash Flood', 'Knee-Deep', 'Heavy Vehicles Only', 210, 'Knee-deep highway flooding near Sabang bridge; CDRRMO pump truck dispatched.', 'Clearing Dispatched', 0, '2026-11-30 08:05:00', 'John Paul Ramos', '2026-11-30 08:30:00', 'Carlo Reyes'],
            [10, 19, 'Mabuhay City Phase 2 Spillway', 'Overflowing Creek', 'Waist-Deep or Higher', 'Impassable', 410, 'Paliparan III spillway overflowed into residential blocks; evacuation assistance requested.', 'Clearing Dispatched', 0, '2026-11-30 08:20:00', 'Kristine Joy Dizon', '2026-11-30 08:45:00', 'Angelica Bautista'],
            [11, 22, 'Salitran I Highway Underpass', 'Flash Flood', 'Knee-Deep', 'Heavy Vehicles Only', 180, 'Storm runoff pooling along Aguinaldo Hwy Salitran I frontage.', 'Verified Active', 0, '2026-11-30 08:48:00', 'Marlon Ocampo', '2026-11-30 09:12:00', 'Mark Anthony Villanueva'],
            [12, 26, 'Pala-Pala Intersection / Governor Dr', 'Clogged Drainage', 'Ankle-Deep', 'Passable to All Vehicles', 95, 'Clogged storm grates causing ankle-deep water buildup near Sampaloc I overpass.', 'Unverified', 0, '2026-11-30 09:10:00', 'Patricia Anne Tolentino', '2026-11-30 09:10:00', 'Patricia Anne Tolentino'],
            [13, 31, 'San Agustin I Riverbank Alley', 'Overflowing Creek', 'Knee-Deep', 'Impassable', 165, 'Tributary water backed up into San Agustin I inner streets.', 'Verified Active', 0, '2026-11-30 09:34:00', 'Dennis Soriano', '2026-11-30 09:55:00', 'Mark Anthony Villanueva'],
            [1, 1, 'Pasong Bayog Bridge, Burol Main', 'Clogged Drainage', 'Ankle-Deep', 'Passable to All Vehicles', 60, 'Plastic waste blocking culvert grating near Pasong Bayog.', 'Unverified', 0, '2026-11-30 10:02:00', 'Juan Dela Cruz', '2026-11-30 10:02:00', 'Juan Dela Cruz'],
            [14, 13, 'Langkaan I Industrial Gate Canal', 'Clogged Drainage', 'Ankle-Deep', 'Passable to All Vehicles', 110, 'Silt accumulation slowing down drainage outflow along Governor Drive.', 'Unverified', 0, '2026-11-30 10:25:00', 'Shiela Marie Evangelista', '2026-11-30 10:25:00', 'Shiela Marie Evangelista'],
            [15, 70, 'Zone I Poblacion Market Creek', 'Flash Flood', 'Ankle-Deep', 'Passable to All Vehicles', 85, 'Shallow street flooding beside old public market drainage line.', 'Verified Active', 0, '2026-11-30 11:00:00', 'Rafaelito Cruz', '2026-11-30 11:22:00', 'Carlo Reyes'],
            [8, 2, 'Burol I Elementary School Frontage', 'Clogged Drainage', 'Ankle-Deep', 'Passable to All Vehicles', 75, 'Drainage declogged by barangay crew; roadway completely clear and passable.', 'Done / Resolved', 1, '2026-11-26 14:10:00', 'Clarissa Mae Navarro', '2026-11-26 17:45:00', 'Carlo Reyes'],
            [9, 17, 'Paliparan I Main Road Canal', 'Flash Flood', 'Knee-Deep', 'Passable to All Vehicles', 130, 'Floodwater subsided completely after CDRRMO clearing team removed debris.', 'Done / Resolved', 1, '2026-11-25 16:30:00', 'John Paul Ramos', '2026-11-25 18:10:00', 'Angelica Bautista'],
            [10, 44, 'San Jose Riverside Drive', 'Overflowing Creek', 'Knee-Deep', 'Passable to All Vehicles', 150, 'River water level receded back to normal; sandbagging completed.', 'Done / Resolved', 1, '2026-11-24 09:45:00', 'Kristine Joy Dizon', '2026-11-24 13:20:00', 'Mark Anthony Villanueva'],
            [1, 53, 'San Miguel I Border Culvert', 'Clogged Drainage', 'Ankle-Deep', 'Passable to All Vehicles', 45, 'Culvert flushed and cleared; normal vehicle passability restored.', 'Done / Resolved', 1, '2026-11-23 15:20:00', 'Juan Dela Cruz', '2026-11-23 17:00:00', 'Kap. Maria Santos']
        ];

        $rStmt = $pdo->prepare("INSERT INTO incident_reports (reporter_id, barangay_id, street_landmark, incident_type, severity_level, passability_status, affected_residents, description, current_status, is_done, date_added, added_by, last_updated, last_updated_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($reportsSeed as $r) { $rStmt->execute($r); }

        // 4. Seed Notifications & Activity Logs
        $nStmt = $pdo->prepare("INSERT INTO notifications (user_id, report_id, title, message, is_read, date_added) VALUES (?, ?, ?, ?, 0, ?)");
        $nStmt->execute([1, 14, "Report Marked DONE: San Miguel I", "Your report at San Miguel I Border Culvert was marked DONE / RESOLVED by Kap. Maria Santos. Remarks: Culvert flushed and cleared.", "2026-11-23 17:00:00"]);
        $nStmt->execute([1, 1, "Report Verified Active: Burol Main", "DRRM Officer Carlo Reyes verified your report at Congressional Rd Corner Kadiwa Park (Heavy Vehicles Only).", "2026-11-30 07:32:00"]);
        $nStmt->execute([8, 11, "Report Marked DONE: Burol I", "Your report at Burol I Elementary School Frontage is now DONE / RESOLVED.", "2026-11-26 17:45:00"]);

        $aStmt = $pdo->prepare("INSERT INTO activity_logs (operation, target_type, target_id, details, username, date_added) VALUES (?, ?, ?, ?, ?, ?)");
        $aStmt->execute(["INSERT", "barangay", 75, "Initialized all 75 Barangays of Dasmariñas City with multi-year flood history", "Superadmin Dasma CDRRMO", "2026-10-01 08:20:00"]);
        $aStmt->execute(["STATUS_UPDATE", "incident_report", 14, "Marked report #14 (San Miguel I) as DONE / RESOLVED", "Kap. Maria Santos", "2026-11-23 17:00:00"]);
        $aStmt->execute(["STATUS_UPDATE", "incident_report", 1, "Verified active flood report at Burol Main (145 affected residents)", "Carlo Reyes", "2026-11-30 07:32:00"]);
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>