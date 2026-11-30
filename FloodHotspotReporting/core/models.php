<?php
require_once __DIR__ . '/dbConfig.php';

function insertAnActivityLog($pdo, $operation, $target_type, $target_id, $details, $username) {
    $sql = "INSERT INTO activity_logs (operation, target_type, target_id, details, username) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$operation, $target_type, $target_id, $details, $username]);
}

function getAllActivityLogs($pdo) {
    $sql = "SELECT * FROM activity_logs ORDER BY activity_log_id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function checkIfUserExists($pdo, $email) {
    $response = array();
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$email])) {
        $userInfoArray = $stmt->fetch();
        if ($stmt->rowCount() > 0) {
            $response = array("result" => true, "status" => "200", "userInfoArray" => $userInfoArray);
        } else {
            $response = array("result" => false, "status" => "400", "message" => "User doesn't exist from the database");
        }
    }
    return $response;
}

function insertNewUser($pdo, $full_name, $email, $contact_no, $password, $is_admin = 0) {
    $response = array();
    $checkUser = checkIfUserExists($pdo, $email);
    if (!$checkUser['result']) {
        $role = ($is_admin == 1) ? 'Admin' : 'Resident';
        $sql = "INSERT INTO users (full_name, email, contact_no, password, role, is_admin, is_suspended) VALUES (?, ?, ?, ?, ?, ?, 0)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$full_name, $email, $contact_no, $password, $role, $is_admin])) {
            $newId = $pdo->lastInsertId();
            insertAnActivityLog($pdo, "INSERT", "user", $newId, "Registered new {$role} account: {$email}", $full_name);
            $response = array("status" => "200", "message" => "{$role} account successfully registered! You may now log in.");
        } else {
            $response = array("status" => "400", "message" => "An error occurred while creating the account.");
        }
    } else {
        $response = array("status" => "400", "message" => "Email is already registered!");
    }
    return $response;
}

function getAllUsers($pdo) {
    $sql = "SELECT * FROM users ORDER BY user_id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getUserByID($pdo, $user_id) {
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function getAllBarangays($pdo) {
    $sql = "SELECT * FROM barangays ORDER BY barangay_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Barangay Impact Analytics: Current Affected Residents + Multi-Year Historical Flood Frequency + Map Status
function getBarangayImpactStats($pdo) {
    $sql = "SELECT b.*,
                   COUNT(CASE WHEN r.current_status IN ('Unverified', 'Verified Active', 'Clearing Dispatched') AND r.is_done = 0 THEN r.report_id END) AS active_reports,
                   COALESCE(SUM(CASE WHEN r.current_status IN ('Unverified', 'Verified Active', 'Clearing Dispatched') AND r.is_done = 0 THEN r.affected_residents ELSE 0 END), 0) AS current_affected_residents,
                   COALESCE(SUM(CASE WHEN r.current_status != 'Retracted by Resident' THEN r.affected_residents ELSE 0 END), 0) AS total_recorded_affected,
                   COUNT(CASE WHEN r.current_status != 'Retracted by Resident' THEN r.report_id END) AS total_reports_logged,
                   MAX(CASE WHEN r.current_status IN ('Unverified', 'Verified Active', 'Clearing Dispatched') AND r.is_done = 0 THEN r.passability_status ELSE NULL END) AS worst_passability
            FROM barangays b
            LEFT JOIN incident_reports r ON b.barangay_id = r.barangay_id
            GROUP BY b.barangay_id
            ORDER BY current_affected_residents DESC, b.past_years_affected_count DESC, b.barangay_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllReports($pdo, $searchQuery = "", $barangayFilter = "", $passFilter = "", $includeAll = false) {
    $conditions = [];
    $params = [];

    if (!$includeAll) {
        $conditions[] = "r.current_status NOT IN ('Done / Resolved', 'Rejected/Duplicate', 'Retracted by Resident') AND r.is_done = 0";
    } else {
        $conditions[] = "r.current_status != 'Retracted by Resident'";
    }
    if (!empty($barangayFilter)) {
        $conditions[] = "r.barangay_id = ?";
        $params[] = $barangayFilter;
    }
    if (!empty($passFilter)) {
        $conditions[] = "r.passability_status = ?";
        $params[] = $passFilter;
    }
    if (!empty($searchQuery)) {
        $conditions[] = "CONCAT(b.barangay_name, ' ', b.district_or_area, ' ', r.street_landmark, ' ', r.incident_type, ' ', r.severity_level, ' ', r.passability_status, ' ', r.description, ' ', u.full_name) LIKE ?";
        $params[] = "%" . $searchQuery . "%";
    }

    $whereClause = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";

    $sql = "SELECT r.*, u.full_name AS reporter_name, b.barangay_name, b.district_or_area, b.past_years_affected_count, b.latitude, b.longitude
            FROM incident_reports r
            JOIN users u ON r.reporter_id = u.user_id
            JOIN barangays b ON r.barangay_id = b.barangay_id
            {$whereClause}
            ORDER BY r.is_done ASC, r.report_id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getReportsByUser($pdo, $user_id) {
    $sql = "SELECT r.*, u.full_name AS reporter_name, b.barangay_name, b.district_or_area, b.past_years_affected_count
            FROM incident_reports r
            JOIN users u ON r.reporter_id = u.user_id
            JOIN barangays b ON r.barangay_id = b.barangay_id
            WHERE r.reporter_id = ?
            ORDER BY r.report_id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getReportByID($pdo, $report_id) {
    $sql = "SELECT r.*, u.full_name AS reporter_name, b.barangay_name, b.district_or_area, b.past_years_affected_count
            FROM incident_reports r
            JOIN users u ON r.reporter_id = u.user_id
            JOIN barangays b ON r.barangay_id = b.barangay_id
            WHERE r.report_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$report_id]);
    return $stmt->fetch();
}

function getLogsByReportID($pdo, $report_id) {
    $sql = "SELECT s.*, u.full_name AS officer_name
            FROM status_logs s
            JOIN users u ON s.updated_by = u.user_id
            WHERE s.report_id = ?
            ORDER BY s.log_id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$report_id]);
    return $stmt->fetchAll();
}

function createNotification($pdo, $user_id, $report_id, $title, $message) {
    $sql = "INSERT INTO notifications (user_id, report_id, title, message, is_read) VALUES (?, ?, ?, ?, 0)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$user_id, $report_id, $title, $message]);
}

function getUserNotifications($pdo, $user_id) {
    $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY notification_id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getUnreadNotificationCount($pdo, $user_id) {
    $sql = "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return (int)$stmt->fetchColumn();
}

function markNotificationsRead($pdo, $user_id) {
    $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$user_id]);
}

function insertReport($pdo, $reporter_id, $barangay_id, $street_landmark, $incident_type, $severity_level, $passability_status, $affected_residents, $description, $photo_name, $added_by) {
    $sql = "INSERT INTO incident_reports (reporter_id, barangay_id, street_landmark, incident_type, severity_level, passability_status, affected_residents, description, photo_name, current_status, is_done, added_by, last_updated_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Unverified', 0, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$reporter_id, $barangay_id, $street_landmark, $incident_type, $severity_level, $passability_status, $affected_residents, $description, $photo_name, $added_by, $added_by])) {
        $reportId = $pdo->lastInsertId();
        insertAnActivityLog($pdo, "INSERT", "incident_report", $reportId, "Submitted {$incident_type} report ({$affected_residents} affected residents)", $added_by);
        return array("status" => "200", "message" => "Incident report submitted to Dasmariñas CDRRMO!");
    }
    return array("status" => "400", "message" => "Failed to submit incident report.");
}

function editReport($pdo, $report_id, $barangay_id, $street_landmark, $incident_type, $severity_level, $passability_status, $affected_residents, $description, $photo_name, $last_updated, $last_updated_by) {
    $sql = "UPDATE incident_reports
            SET barangay_id = ?, street_landmark = ?, incident_type = ?, severity_level = ?, passability_status = ?, affected_residents = ?, description = ?, photo_name = ?, last_updated = ?, last_updated_by = ?
            WHERE report_id = ? AND current_status = 'Unverified'";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$barangay_id, $street_landmark, $incident_type, $severity_level, $passability_status, $affected_residents, $description, $photo_name, $last_updated, $last_updated_by, $report_id])) {
        insertAnActivityLog($pdo, "UPDATE", "incident_report", $report_id, "Edited unverified {$incident_type} report", $last_updated_by);
        return array("status" => "200", "message" => "Report updated successfully!");
    }
    return array("status" => "400", "message" => "Failed to update report.");
}

// Resident Retract Report Feature
function retractReport($pdo, $report_id, $resident_id, $resident_name, $retract_reason) {
    $report = getReportByID($pdo, $report_id);
    if (!$report || $report['reporter_id'] != $resident_id) {
        return array("status" => "400", "message" => "Unauthorized retraction request.");
    }
    if ($report['is_done'] == 1 || $report['current_status'] === 'Retracted by Resident') {
        return array("status" => "400", "message" => "This report is already closed or retracted.");
    }
    $now = date('Y-m-d H:i:s');
    $logStmt = $pdo->prepare("INSERT INTO status_logs (report_id, updated_by, previous_status, new_status, remarks) VALUES (?, ?, ?, 'Retracted by Resident', ?)");
    $logStmt->execute([$report_id, $resident_id, $report['current_status'], "Retracted by resident: " . $retract_reason]);

    $updStmt = $pdo->prepare("UPDATE incident_reports SET current_status = 'Retracted by Resident', is_done = 1, last_updated = ?, last_updated_by = ? WHERE report_id = ?");
    if ($updStmt->execute([$now, $resident_name, $report_id])) {
        insertAnActivityLog($pdo, "RETRACT", "incident_report", $report_id, "Resident retracted report in {$report['barangay_name']}: {$retract_reason}", $resident_name);
        return array("status" => "200", "message" => "Your report has been retracted and removed from active flood alerts.");
    }
    return array("status" => "400", "message" => "Failed to retract report.");
}

function deleteReport($pdo, $report_id, $deleted_by) {
    $report = getReportByID($pdo, $report_id);
    if (!$report) {
        return array("status" => "400", "message" => "Report not found.");
    }
    insertAnActivityLog($pdo, "DELETE", "incident_report", $report_id, "Deleted report in {$report['barangay_name']} ({$report['incident_type']})", $deleted_by);
    $sql = "DELETE FROM incident_reports WHERE report_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$report_id])) {
        return array("status" => "200", "message" => "Report permanently deleted!", "photo_name" => $report['photo_name']);
    }
    return array("status" => "400", "message" => "Failed to delete report.");
}

// DRRM Officer & Admin: Mark Done / Not Done + Notify Resident
function updateReportStatusAndDone($pdo, $report_id, $actor_id, $actor_name, $is_done, $new_status, $passability_status, $remarks) {
    $report = getReportByID($pdo, $report_id);
    if (!$report) {
        return array("status" => "400", "message" => "Report not found.");
    }
    if ((int)$is_done === 1) {
        $new_status = 'Done / Resolved';
        $passability_status = 'Passable to All Vehicles';
    }
    $now = date('Y-m-d H:i:s');
    $logStmt = $pdo->prepare("INSERT INTO status_logs (report_id, updated_by, previous_status, new_status, remarks) VALUES (?, ?, ?, ?, ?)");
    $logStmt->execute([$report_id, $actor_id, $report['current_status'], $new_status, $remarks]);

    $updStmt = $pdo->prepare("UPDATE incident_reports SET current_status = ?, is_done = ?, passability_status = ?, last_updated = ?, last_updated_by = ? WHERE report_id = ?");
    if ($updStmt->execute([$new_status, $is_done, $passability_status, $now, $actor_name, $report_id])) {
        $doneLabel = ((int)$is_done === 1) ? "DONE / RESOLVED" : "NOT DONE ({$new_status})";
        insertAnActivityLog($pdo, "STATUS_UPDATE", "incident_report", $report_id, "Marked report #{$report_id} ({$report['barangay_name']}) as {$doneLabel}", $actor_name);

        // Send automatic notification to the reporting Resident
        $notifTitle = ((int)$is_done === 1)
            ? "Report Marked DONE: {$report['barangay_name']}"
            : "DRRM/Admin Update ({$new_status}): {$report['barangay_name']}";
        $notifMsg = "Your {$report['incident_type']} report at {$report['street_landmark']}, Brgy. {$report['barangay_name']} was updated to {$doneLabel} by {$actor_name}. Remarks: {$remarks}";
        createNotification($pdo, $report['reporter_id'], $report_id, $notifTitle, $notifMsg);

        return array("status" => "200", "message" => "Report marked as {$doneLabel} and Resident has been notified!");
    }
    return array("status" => "400", "message" => "Failed to update report.");
}
?>