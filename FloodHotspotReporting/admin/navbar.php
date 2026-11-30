<header class="bg-slate-950 text-white shadow-md">
  <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
    <div>
      <a href="index.php" class="font-bold text-lg">Dasmariñas City — Admin & CDRRMO Portal</a>
      <p class="text-xs text-slate-400">Mark Reports Done/Not Done, 75-Barangay Impact History & Account Banning</p>
    </div>
    <div class="flex items-center gap-3">
      <span class="text-sm font-semibold"><?php echo htmlspecialchars($_SESSION['full_name']); ?> (Admin)</span>
      <a href="core/handleForms.php?logoutUserBtn=1" class="px-3 py-1.5 text-xs bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-lg">Logout</a>
    </div>
  </div>
  <nav class="bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 flex gap-5 py-2.5 text-sm overflow-x-auto">
      <a href="index.php" class="text-slate-200 hover:text-white font-medium">Admin Dashboard (Reports Done/Not Done & Ban)</a>
      <a href="allusers.php" class="text-slate-200 hover:text-white font-medium">All Users</a>
      <a href="alladmins.php" class="text-slate-200 hover:text-white font-medium">All Admins</a>
      <a href="register-an-admin.php" class="text-slate-200 hover:text-white font-medium">+ Register an Admin</a>
      <a href="profile.php" class="text-slate-200 hover:text-white font-medium">Admin Profile</a>
      <a href="activitylogs.php" class="text-slate-200 hover:text-white font-medium">Activity Logs</a>
    </div>
  </nav>
</header>

<?php if (isset($_SESSION['message']) && isset($_SESSION['status'])) { ?>
  <div class="max-w-7xl mx-auto px-4 pt-4">
    <div class="p-3 rounded-xl border text-sm font-semibold <?php echo $_SESSION['status'] == '200' ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-red-50 border-red-300 text-red-800'; ?>">
      <?php echo htmlspecialchars($_SESSION['message']); ?>
    </div>
  </div>
<?php } unset($_SESSION['message']); unset($_SESSION['status']); ?>