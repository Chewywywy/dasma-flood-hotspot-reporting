<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — Dasmariñas Flood Watch</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8">
    <span class="inline-block px-3 py-1 text-xs font-bold uppercase bg-blue-100 text-blue-800 rounded-full mb-2">Dasmariñas City, Cavite</span>
    <h1 class="text-2xl font-extrabold text-slate-900">Resident Registration</h1>
    <p class="text-xs text-slate-500 mt-1 mb-5">Join the 75-Barangay Community Flood Reporting Network</p>

    <?php if (isset($_SESSION['message']) && isset($_SESSION['status'])) { ?>
      <div class="mb-4 p-3 rounded-xl text-sm font-semibold <?php echo $_SESSION['status'] == '200' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
        <?php echo htmlspecialchars($_SESSION['message']); ?>
      </div>
    <?php } unset($_SESSION['message']); unset($_SESSION['status']); ?>

    <form action="core/handleForms.php" method="POST" class="space-y-3">
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Full Name</label>
        <input type="text" name="full_name" required placeholder="e.g., Maria Clara Santos" class="w-full px-4 py-2.5 border rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Email Address</label>
        <input type="email" name="email" required placeholder="maria@example.com" class="w-full px-4 py-2.5 border rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Contact Number</label>
        <input type="text" name="contact_no" required placeholder="0917XXXXXXX" class="w-full px-4 py-2.5 border rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Password</label>
        <input type="password" name="password" required placeholder="Min 9 chars, upper, lower & number" class="w-full px-4 py-2.5 border rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Confirm Password</label>
        <input type="password" name="confirm_password" required placeholder="Re-enter password" class="w-full px-4 py-2.5 border rounded-xl text-sm">
      </div>
      <input type="submit" name="registerUserBtn" value="Create Resident Account" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl cursor-pointer">
    </form>

    <p class="mt-4 text-center text-sm text-slate-600">
      Already have an account? <a href="login.php" class="text-blue-600 font-bold hover:underline">Sign in here</a>
    </p>
  </div>
</body>
</html>