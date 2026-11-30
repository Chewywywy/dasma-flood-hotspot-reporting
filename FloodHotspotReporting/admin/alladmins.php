<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 0) { header("Location: ../index.php"); exit(); }
$admins = getAllAdmins($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Admins</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-3xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-lg font-bold mb-4">Registered City Administrators</h2>
      <ul class="divide-y">
        <?php foreach ($admins as $a) { ?>
          <li class="py-3 flex justify-between">
            <span class="font-semibold"><?php echo htmlspecialchars($a['full_name']); ?></span>
            <span class="text-sm text-slate-500"><?php echo htmlspecialchars($a['email']); ?></span>
          </li>
        <?php } ?>
      </ul>
    </div>
  </main>
</body>
</html>