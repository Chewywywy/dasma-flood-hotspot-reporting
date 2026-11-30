<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }

$notifications = getUserNotifications($pdo, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Notifications — Dasmariñas Flood Watch</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-4xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b flex justify-between items-center">
        <div>
          <h2 class="text-lg font-bold">DRRM & Admin Status Notifications</h2>
          <p class="text-xs text-slate-500">Receive alerts whenever Admin or DRRM marks your reported incident as DONE or updates its status.</p>
        </div>
        <form action="core/handleForms.php" method="POST">
          <input type="submit" name="markNotificationsReadBtn" value="Mark All as Read" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-lg cursor-pointer">
        </form>
      </div>
      <div class="divide-y">
        <?php if (count($notifications) === 0) { ?>
          <p class="p-8 text-center text-sm text-slate-500">No notifications yet.</p>
        <?php } ?>
        <?php foreach ($notifications as $n) { ?>
          <div class="p-4 <?php echo $n['is_read'] == 0 ? 'bg-blue-50/60' : 'bg-white'; ?>">
            <div class="flex justify-between items-center mb-1">
              <h3 class="font-bold text-sm text-slate-900">
                <?php if ($n['is_read'] == 0) echo '<span class="inline-block h-2 w-2 rounded-full bg-blue-600 mr-1.5"></span>'; ?>
                <?php echo htmlspecialchars($n['title']); ?>
              </h3>
              <span class="text-xs text-slate-400"><?php echo htmlspecialchars($n['date_added']); ?></span>
            </div>
            <p class="text-xs text-slate-700"><?php echo htmlspecialchars($n['message']); ?></p>
          </div>
        <?php } ?>
      </div>
    </div>
  </main>
</body>
</html>