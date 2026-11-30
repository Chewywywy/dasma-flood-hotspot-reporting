<?php
require_once __DIR__ . '/dbConfig.php';
require_once __DIR__ . '/models.php';
require_once __DIR__ . '/validate.php';

if (isset($_POST['registerUserBtn'])) {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $contact_no = sanitizeInput($_POST['contact_no']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($full_name) && !empty($email) && !empty($contact_no) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (validatePassword($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insertQuery = insertNewUser($pdo, $full_name, $email, $contact_no, $hashedPassword, 0);
                $_SESSION['message'] = $insertQuery['message'];
                $_SESSION['status'] = $insertQuery['status'];
                header("Location: {$BASE_URL}/" . ($insertQuery['status'] == '200' ? 'login.php' : 'register.php'));
                exit();
            } else {
                $_SESSION['message'] = "Password must be more than 8 characters and include uppercase, lowercase, and numbers.";
                $_SESSION['status'] = "400";
                header("Location: {$BASE_URL}/register.php");
                exit();
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords are equal!";
            $_SESSION['status'] = "400";
            header("Location: {$BASE_URL}/register.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields!";
        $_SESSION['status'] = "400";
        header("Location: {$BASE_URL}/register.php");
        exit();
    }
}

if (isset($_POST['loginUserBtn'])) {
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
                    header("Location: {$BASE_URL}/suspended-account-error.php");
                    exit();
                }

                $_SESSION['message'] = "Welcome back, " . $userRow['full_name'] . "!";
                $_SESSION['status'] = "200";
                header("Location: {$BASE_URL}/" . ((int)$userRow['is_admin'] === 1 ? 'admin/index.php' : 'index.php'));
                exit();
            } else {
                $_SESSION['message'] = "Invalid email or password!";
                $_SESSION['status'] = "400";
                header("Location: {$BASE_URL}/login.php");
                exit();
            }
        } else {
            $_SESSION['message'] = $loginQuery['message'];
            $_SESSION['status'] = "400";
            header("Location: {$BASE_URL}/login.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Please make sure input fields are not empty!";
        $_SESSION['status'] = "400";
        header("Location: {$BASE_URL}/login.php");
        exit();
    }
}

if (isset($_GET['logoutUserBtn'])) {
    session_unset();
    session_destroy();
    header("Location: {$BASE_URL}/login.php");
    exit();
}

if (isset($_POST['insertReportBtn'])) {
    $barangay_id = sanitizeInput($_POST['barangay_id']);
    $street_landmark = sanitizeInput($_POST['street_landmark']);
    $incident_type = sanitizeInput($_POST['incident_type']);
    $severity_level = sanitizeInput($_POST['severity_level']);
    $passability_status = sanitizeInput($_POST['passability_status']);
    $affected_residents = max(0, (int)$_POST['affected_residents']);
    $description = sanitizeInput($_POST['description']);
    $reporter_id = $_SESSION['user_id'];
    $added_by = $_SESSION['full_name'];
    $imageName = null;

    if (!empty($_FILES['photo']['name'])) {
        $fileName = $_FILES['photo']['name'];
        $tempFileName = $_FILES['photo']['tmp_name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
            $_SESSION['message'] = "Only JPG and PNG images are allowed.";
            $_SESSION['status'] = "400";
            header("Location: {$BASE_URL}/submit-report.php");
            exit();
        }
        if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            $_SESSION['message'] = "Photo must be less than 5 MB.";
            $_SESSION['status'] = "400";
            header("Location: {$BASE_URL}/submit-report.php");
            exit();
        }

        $uniqueID = sha1(md5(rand(1, 9999999)));
        $imageName = $uniqueID . "." . $fileExtension;
        move_uploaded_file($tempFileName, __DIR__ . "/../uploads/" . $imageName);
    }

    if (!empty($barangay_id) && !empty($street_landmark) && !empty($description)) {
        $res = insertReport($pdo, $reporter_id, $barangay_id, $street_landmark, $incident_type, $severity_level, $passability_status, $affected_residents, $description, $imageName, $added_by);
        $_SESSION['message'] = $res['message'];
        $_SESSION['status'] = $res['status'];
        header("Location: {$BASE_URL}/index.php");
    } else {
        $_SESSION['message'] = "Please fill in all required fields!";
        $_SESSION['status'] = "400";
        header("Location: {$BASE_URL}/submit-report.php");
    }
    exit();
}

if (isset($_POST['editReportBtn'])) {
    $report_id = $_GET['report_id'];
    $existing = getReportByID($pdo, $report_id);

    if (!$existing || $existing['reporter_id'] != $_SESSION['user_id'] || $existing['current_status'] !== 'Unverified') {
        $_SESSION['message'] = "You can only edit your own Unverified reports.";
        $_SESSION['status'] = "400";
        header("Location: {$BASE_URL}/my-reports.php");
        exit();
    }

    $barangay_id = sanitizeInput($_POST['barangay_id']);
    $street_landmark = sanitizeInput($_POST['street_landmark']);
    $incident_type = sanitizeInput($_POST['incident_type']);
    $severity_level = sanitizeInput($_POST['severity_level']);
    $passability_status = sanitizeInput($_POST['passability_status']);
    $affected_residents = max(0, (int)$_POST['affected_residents']);
    $description = sanitizeInput($_POST['description']);
    $imageName = $existing['photo_name'];

    if (!empty($_FILES['photo']['name'])) {
        $fileName = $_FILES['photo']['name'];
        $tempFileName = $_FILES['photo']['tmp_name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
            if (!empty($imageName) && file_exists(__DIR__ . "/../uploads/" . $imageName)) {
                unlink(__DIR__ . "/../uploads/" . $imageName);
            }
            $uniqueID = sha1(md5(rand(1, 9999999)));
            $imageName = $uniqueID . "." . $fileExtension;
            move_uploaded_file($tempFileName, __DIR__ . "/../uploads/" . $imageName);
        }
    }

    $now = date('Y-m-d H:i:s');
    $res = editReport($pdo, $report_id, $barangay_id, $street_landmark, $incident_type, $severity_level, $passability_status, $affected_residents, $description, $imageName, $now, $_SESSION['full_name']);
    $_SESSION['message'] = $res['message'];
    $_SESSION['status'] = $res['status'];
    header("Location: {$BASE_URL}/my-reports.php");
    exit();
}

// Resident Retract Report Handler
if (isset($_POST['retractReportBtn'])) {
    $report_id = $_POST['report_id'];
    $retract_reason = sanitizeInput($_POST['retract_reason'] ?? 'Floodwater subsided / Retracted by resident');
    $res = retractReport($pdo, $report_id, $_SESSION['user_id'], $_SESSION['full_name'], $retract_reason);
    $_SESSION['message'] = $res['message'];
    $_SESSION['status'] = $res['status'];
    header("Location: {$BASE_URL}/my-reports.php");
    exit();
}

if (isset($_POST['deleteReportBtn'])) {
    $report_id = $_GET['report_id'];
    $existing = getReportByID($pdo, $report_id);

    if (!$existing || $existing['reporter_id'] != $_SESSION['user_id'] || $existing['current_status'] !== 'Unverified') {
        $_SESSION['message'] = "Only unverified reports can be permanently deleted.";
        $_SESSION['status'] = "400";
        header("Location: {$BASE_URL}/my-reports.php");
        exit();
    }

    $res = deleteReport($pdo, $report_id, $_SESSION['full_name']);
    if ($res['status'] == '200' && !empty($res['photo_name'])) {
        $filePath = __DIR__ . "/../uploads/" . $res['photo_name'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    $_SESSION['message'] = $res['message'];
    $_SESSION['status'] = $res['status'];
    header("Location: {$BASE_URL}/my-reports.php");
    exit();
}

// DRRM Officer Done / Not Done Update + Resident Notification
if (isset($_POST['updateStatusBtn'])) {
    if ($_SESSION['role'] !== 'Officer') {
        $_SESSION['message'] = "Unauthorized action.";
        $_SESSION['status'] = "400";
        header("Location: {$BASE_URL}/index.php");
        exit();
    }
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
        $_SESSION['message'] = "Remarks are required when updating Done / Not Done status.";
        $_SESSION['status'] = "400";
    }
    header("Location: {$BASE_URL}/index.php");
    exit();
}

if (isset($_POST['markNotificationsReadBtn'])) {
    markNotificationsRead($pdo, $_SESSION['user_id']);
    $_SESSION['message'] = "All notifications marked as read.";
    $_SESSION['status'] = "200";
    header("Location: {$BASE_URL}/notifications.php");
    exit();
}
?>