<?php
require_once __DIR__ . '/dbConfig.php';
require_once __DIR__ . '/models.php';
require_once __DIR__ . '/validate.php';

if (isset($_POST['loginAdminBtn'])) {
    $email = sanitizeInput($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $loginQuery = checkIfUserExists($pdo, $email);
        if ($loginQuery['status'] == '200') {
            $userRow = $loginQuery['userInfoArray'];
            if (password_verify($password, $userRow['password'])) {
                $_SESSION['user_id'] = $userRow['user_id'];
                $_SESSION['full_name'] = $userRow['full_name'];
                $_SESSION['username'] = $userRow['full_name'];
                $_SESSION['email'] = $userRow['email'];
                $_SESSION['role'] = $userRow['role'];
                $_SESSION['is_admin'] = (int)$userRow['is_admin'];

                if ((int)$userRow['is_suspended'] === 1) {
                    header("Location: ../../suspended-account-error.php");
                    exit();
                }

                if ((int)$userRow['is_admin'] === 1) {
                    $_SESSION['message'] = "Welcome back, " . $userRow['full_name'] . "!";
                    $_SESSION['status'] = "200";
                    header("Location: ../index.php");
                } else {
                    header("Location: ../../index.php");
                }
                exit();
            } else {
                $_SESSION['message'] = "Invalid admin email or password!";
                $_SESSION['status'] = "400";
                header("Location: ../login.php");
                exit();
            }
        } else {
            $_SESSION['message'] = $loginQuery['message'];
            $_SESSION['status'] = "400";
            header("Location: ../login.php");
            exit();
        }
    }
}

if (isset($_POST['registerAdminBtn'])) {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $contact_no = sanitizeInput($_POST['contact_no']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($full_name) && !empty($email) && !empty($contact_no) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (validatePassword($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $res = insertNewAdmin($pdo, $full_name, $email, $contact_no, $hashedPassword, $_SESSION['full_name'] ?? 'Admin');
                $_SESSION['message'] = $res['message'];
                $_SESSION['status'] = $res['status'];
                header("Location: ../" . ($res['status'] == '200' ? 'alladmins.php' : 'register-an-admin.php'));
                exit();
            } else {
                $_SESSION['message'] = "Password must be more than 8 characters and include uppercase, lowercase, and numbers.";
                $_SESSION['status'] = "400";
                header("Location: ../register-an-admin.php");
                exit();
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords are equal!";
            $_SESSION['status'] = "400";
            header("Location: ../register-an-admin.php");
            exit();
        }
    }
}

// Admin Mark Report Done / Not Done + Notify Resident
if (isset($_POST['adminUpdateReportBtn'])) {
    $report_id = $_POST['report_id'];
    $is_done = (int)$_POST['is_done'];
    $new_status = sanitizeInput($_POST['new_status']);
    $passability_status = sanitizeInput($_POST['passability_status']);
    $remarks = sanitizeInput($_POST['remarks']);

    if (!empty($remarks)) {
        $res = updateReportStatusAndDone($pdo, $report_id, $_SESSION['user_id'], $_SESSION['full_name'], $is_done, $new_status, $passability_status, $remarks);
        $_SESSION['message'] = $res['message'];
        $_SESSION['status'] = $res['status'];
    } else {
        $_SESSION['message'] = "Remarks are required when marking a report Done or Not Done.";
        $_SESSION['status'] = "400";
    }
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['suspendAccountBtn'])) {
    $user_id = $_POST['user_id'];
    if (suspendAccount($pdo, $user_id, $_SESSION['full_name'] ?? 'Admin')) {
        $_SESSION['message'] = "Account has been suspended/banned!";
        $_SESSION['status'] = "200";
    }
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['unsuspendAccountBtn'])) {
    $user_id = $_POST['user_id'];
    if (unsuspendAccount($pdo, $user_id, $_SESSION['full_name'] ?? 'Admin')) {
        $_SESSION['message'] = "Account has been unsuspended/restored!";
        $_SESSION['status'] = "200";
    }
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['changeRoleBtn'])) {
    $new_role = sanitizeInput($_POST['role']);
    if (updateUserRole($pdo, $_POST['user_id'], $new_role, $_SESSION['full_name'] ?? 'Admin')) {
        $_SESSION['message'] = "User role updated to {$new_role}!";
        $_SESSION['status'] = "200";
    }
    header("Location: ../allusers.php");
    exit();
}

if (isset($_POST['updateBarangayHistoryBtn'])) {
    $barangay_id = (int)$_POST['barangay_id'];
    $past_years_count = max(0, (int)$_POST['past_years_affected_count']);
    $past_years_notes = sanitizeInput($_POST['past_years_notes']);
    if (updateBarangayHistory($pdo, $barangay_id, $past_years_count, $past_years_notes, $_SESSION['full_name'] ?? 'Admin')) {
        $_SESSION['message'] = "Barangay historical flood record updated!";
        $_SESSION['status'] = "200";
    }
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['logoutUserBtn'])) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}
?>