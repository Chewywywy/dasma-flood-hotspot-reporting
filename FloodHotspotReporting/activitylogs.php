<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }
$logs = getAllActivityLogs($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>System Activity Logs</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-5xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b"><h2 class="text-lg font-bold">System Activity Logs</h2></div>
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs uppercase border-b">
          <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Operation</th><th class="px-4 py-3">Details</th><th class="px-4 py-3">Performed By</th><th class="px-4 py-3">Date Added</th></tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($logs as $l) { ?>
            <tr>
              <td class="px-4 py-3"><?php echo $l['activity_log_id']; ?></td>
              <td class="px-4 py-3 font-semibold text-blue-700"><?php echo htmlspecialchars($l['operation']); ?></td>
              <td class="px-4 py-3"><?php echo htmlspecialchars($l['details']); ?></td>
              <td class="px-4 py-3"><?php echo htmlspecialchars($l['username']); ?></td>
              <td class="px-4 py-3 text-xs text-slate-500"><?php echo htmlspecialchars($l['date_added']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>