<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }
$allUsers = getAllUsers($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registered Users</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-3xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-lg font-bold mb-4">Registered Users List</h2>
      <ul class="divide-y">
        <?php foreach ($allUsers as $row) { ?>
          <li class="py-3 flex justify-between items-center">
            <a href="viewuser.php?user_id=<?php echo $row['user_id']; ?>" class="text-blue-600 font-semibold hover:underline">
              <?php echo htmlspecialchars($row['full_name']); ?>
            </a>
            <span class="text-xs px-2 py-0.5 rounded bg-slate-100"><?php echo htmlspecialchars($row['role']); ?></span>
          </li>
        <?php } ?>
      </ul>
    </div>
  </main>
</body>
</html>