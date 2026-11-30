<?php
require_once __DIR__ . '/dbConfig.php';
require_once __DIR__ . '/../../core/models.php';

function insertNewAdmin($pdo, $full_name, $email, $contact_no, $password, $created_by) {
    $response = array();
    $checkUser = checkIfUserExists($pdo, $email);
    if (!$checkUser['result']) {
        $sql = "INSERT INTO users (full_name, email, contact_no, password, role, is_admin, is_suspended) VALUES (?, ?, ?, ?, 'Admin', 1, 0)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$full_name, $email, $contact_no, $password])) {
            $newId = $pdo->lastInsertId();
            insertAnActivityLog($pdo, "INSERT", "admin", $newId, "Registered new Admin account: {$email}", $created_by);
            $response = array("status" => "200", "message" => "New Admin account successfully registered!");
        } else {
            $response = array("status" => "400", "message" => "Failed to register admin account.");
        }
    } else {
        $response = array("status" => "400", "message" => "Email is already registered!");
    }
    return $response;
}

function getAdminNonAdminUsers($pdo) {
    $sql = "SELECT * FROM users WHERE is_admin = 0 ORDER BY user_id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllAdmins($pdo) {
    $sql = "SELECT * FROM users WHERE is_admin = 1 ORDER BY user_id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function suspendAccount($pdo, $user_id, $admin_name = 'Admin') {
    $target = getUserByID($pdo, $user_id);
    $sql = "UPDATE users SET is_suspended = 1 WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$user_id])) {
        insertAnActivityLog($pdo, "SUSPEND", "user", $user_id, "Suspended/Banned account: " . ($target['email'] ?? $user_id), $admin_name);
        return true;
    }
    return false;
}

function unsuspendAccount($pdo, $user_id, $admin_name = 'Admin') {
    $target = getUserByID($pdo, $user_id);
    $sql = "UPDATE users SET is_suspended = 0 WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$user_id])) {
        insertAnActivityLog($pdo, "UNSUSPEND", "user", $user_id, "Unsuspended/Unbanned account: " . ($target['email'] ?? $user_id), $admin_name);
        return true;
    }
    return false;
}

function updateUserRole($pdo, $user_id, $new_role, $admin_name) {
    $target = getUserByID($pdo, $user_id);
    $is_admin = ($new_role === 'Admin') ? 1 : 0;
    $sql = "UPDATE users SET role = ?, is_admin = ? WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$new_role, $is_admin, $user_id])) {
        insertAnActivityLog($pdo, "UPDATE", "user", $user_id, "Changed role of " . ($target['email'] ?? $user_id) . " to {$new_role}", $admin_name);
        return true;
    }
    return false;
}

function updateBarangayHistory($pdo, $barangay_id, $past_years_count, $past_years_notes, $admin_name) {
    $sql = "UPDATE barangays SET past_years_affected_count = ?, past_years_notes = ? WHERE barangay_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$past_years_count, $past_years_notes, $barangay_id])) {
        insertAnActivityLog($pdo, "UPDATE", "barangay", $barangay_id, "Updated past-years flood count to {$past_years_count}", $admin_name);
        return true;
    }
    return false;
}
?>