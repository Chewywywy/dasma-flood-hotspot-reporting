<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$currentAdmin = getUserByID($pdo, $_SESSION['user_id']);
if ($currentAdmin['is_admin'] == 0) { header("Location: ../index.php"); exit(); }
$getUserByID = getUserByID($pdo, $_GET['user_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Suspend / Unsuspend Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-lg mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border shadow-sm p-8">
      <?php if ($getUserByID['is_suspended'] == 0) { ?>
        <h1 class="text-xl font-bold text-slate-900 mb-2" style="text-align: center;">Are you sure you want to suspend user?</h1>
        <p class="text-sm text-slate-500 text-center mb-6">Target: <strong><?php echo htmlspecialchars($getUserByID['full_name']); ?></strong></p>
        <form action="core/handleForms.php" method="POST" class="flex justify-center gap-3">
          <input type="hidden" name="user_id" value="<?php echo $getUserByID['user_id']; ?>">
          <input type="submit" name="suspendAccountBtn" value="Suspend Account" class="px-5 py-2 bg-red-600 text-white text-sm font-bold rounded-xl cursor-pointer">
          <a href="index.php" class="px-4 py-2 bg-slate-100 text-sm rounded-xl">Cancel</a>
        </form>
      <?php } else { ?>
        <h1 class="text-xl font-bold text-slate-900 mb-2" style="text-align: center;">Are you sure to want to allow the user to get back?</h1>
        <p class="text-sm text-slate-500 text-center mb-6">Target: <strong><?php echo htmlspecialchars($getUserByID['full_name']); ?></strong></p>
        <form action="core/handleForms.php" method="POST" class="flex justify-center gap-3">
          <input type="hidden" name="user_id" value="<?php echo $getUserByID['user_id']; ?>">
          <input type="submit" name="unsuspendAccountBtn" value="Unsuspend Account" class="px-5 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl cursor-pointer">
          <a href="index.php" class="px-4 py-2 bg-slate-100 text-sm rounded-xl">Cancel</a>
        </form>
      <?php } ?>
    </div>
  </main>
</body>
</html>