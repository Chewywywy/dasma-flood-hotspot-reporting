<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }

$profileUser = getUserByID($pdo, $_GET['user_id'] ?? 0);
$userReports = getReportsByUser($pdo, $_GET['user_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-4xl mx-auto px-4 py-6 space-y-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-xl font-bold"><?php echo htmlspecialchars($profileUser['full_name'] ?? 'Unknown User'); ?></h2>
      <p class="text-sm text-slate-500">Email: <?php echo htmlspecialchars($profileUser['email'] ?? ''); ?> • Role: <?php echo htmlspecialchars($profileUser['role'] ?? ''); ?></p>
      <p class="text-xs text-slate-400 mt-1">Date Joined: <?php echo htmlspecialchars($profileUser['date_added'] ?? ''); ?></p>
    </div>
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h3 class="font-bold mb-3">Reports Submitted by User</h3>
      <div class="divide-y">
        <?php foreach ($userReports as $r) { ?>
          <div class="py-3">
            <p class="font-semibold text-sm">Brgy. <?php echo htmlspecialchars($r['barangay_name'] . " — " . $r['incident_type']); ?> (<?php echo htmlspecialchars($r['current_status']); ?>)</p>
            <p class="text-xs text-slate-600"><?php echo htmlspecialchars($r['description']); ?></p>
          </div>
        <?php } ?>
      </div>
    </div>
  </main>
</body>
</html>