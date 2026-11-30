<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Account Suspended</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
  <div class="container bg-white border border-red-200 rounded-2xl shadow-md p-8" style="width: 75%; max-width: 650px; margin: auto;">
    <h1 class="text-xl font-bold text-slate-900" style="text-align: center;">
      Sorry, <span style="color: red"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></span>, but your account is currently suspended. Please contact an admin. Please <a href="core/handleForms.php?logoutUserBtn=1" class="text-blue-600 underline">logout</a> immediately.
    </h1>
  </div>
</body>
</html>