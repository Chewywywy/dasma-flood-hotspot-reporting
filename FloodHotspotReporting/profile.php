<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }
$myReports = getReportsByUser($pdo, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-3xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-xl font-bold mb-4">My Account Profile</h2>
      <div class="space-y-2 text-sm">
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($getUserByID['full_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($getUserByID['email']); ?></p>
        <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($getUserByID['contact_no']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($getUserByID['role']); ?></p>
        <p><strong>Total Reports Submitted:</strong> <?php echo count($myReports); ?></p>
      </div>
    </div>
  </main>
</body>
</html>