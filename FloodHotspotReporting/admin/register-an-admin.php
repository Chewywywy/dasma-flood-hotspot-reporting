<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 0) { header("Location: ../index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register an Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-md mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-xl font-bold mb-1">Register a New City Admin</h2>
      <p class="text-xs text-slate-500 mb-5">Only existing administrators can create new Admin accounts.</p>
      <form action="core/handleForms.php" method="POST" class="space-y-3">
        <div><label class="block text-xs font-bold mb-1">Full Name</label><input type="text" name="full_name" required class="w-full px-3 py-2 border rounded-xl text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Admin Email</label><input type="email" name="email" required class="w-full px-3 py-2 border rounded-xl text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Contact Number</label><input type="text" name="contact_no" required class="w-full px-3 py-2 border rounded-xl text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Password</label><input type="password" name="password" required placeholder="Min 9 chars, upper, lower & number" class="w-full px-3 py-2 border rounded-xl text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Confirm Password</label><input type="password" name="confirm_password" required class="w-full px-3 py-2 border rounded-xl text-sm"></div>
        <input type="submit" name="registerAdminBtn" value="Register Admin Account" class="w-full py-2.5 bg-amber-600 text-white font-bold rounded-xl cursor-pointer">
      </form>
    </div>
  </main>
</body>
</html>