<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login — Dasmariñas Flood Watch</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-amber-950 flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 border border-amber-500/20">
    <span class="inline-block px-3 py-1 text-xs font-bold uppercase bg-amber-100 text-amber-800 rounded-full mb-2">Dasmariñas CDRRMO</span>
    <h1 class="text-2xl font-extrabold text-slate-900">City Administrator Login</h1>
    <p class="text-xs text-slate-500 mt-1 mb-5">Authorized Dasmariñas City Administrators Only</p>

    <?php if (isset($_SESSION['message']) && isset($_SESSION['status'])) { ?>
      <div class="mb-4 p-3 rounded-xl text-sm font-semibold <?php echo $_SESSION['status'] == '200' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'; ?>">
        <?php echo htmlspecialchars($_SESSION['message']); ?>
      </div>
    <?php } unset($_SESSION['message']); unset($_SESSION['status']); ?>

    <form action="core/handleForms.php" method="POST" class="space-y-4">
      <div>
        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Admin Email</label>
        <input type="email" name="email" required placeholder="superadmin@dasma.ph" class="w-full px-4 py-3 bg-slate-50 border rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Password</label>
        <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 bg-slate-50 border rounded-xl text-sm">
      </div>
      <input type="submit" name="loginAdminBtn" value="Sign In as Administrator" class="w-full py-3 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl cursor-pointer">
    </form>

    <p class="mt-4 text-center text-sm text-slate-600">
      <a href="../login.php" class="text-blue-600 font-semibold hover:underline">&larr; Back to Main Flood Watch Login</a>
    </p>
  </div>
</body>
</html>