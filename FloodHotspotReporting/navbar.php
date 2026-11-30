<?php $unreadCount = isset($_SESSION['user_id']) ? getUnreadNotificationCount($pdo, $_SESSION['user_id']) : 0; ?>
<header class="bg-slate-950 text-white shadow-lg border-b border-slate-800">
  <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <div class="h-10 w-10 rounded-xl bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-blue-400 font-extrabold text-lg">
        DF
      </div>
      <div>
        <a href="index.php" class="font-bold text-lg tracking-tight">Dasmariñas City Flood Hotspot Watch</a>
        <p class="text-xs text-slate-400">75 Barangays Live Passability, DRRM Dispatch & Impact Monitoring</p>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <a href="notifications.php" class="relative px-3 py-1.5 bg-slate-900 hover:bg-slate-800 border border-slate-700 rounded-lg text-xs font-semibold flex items-center gap-1.5">
        <span>Notifications</span>
        <?php if ($unreadCount > 0) { ?>
          <span class="px-1.5 py-0.5 bg-red-600 text-white rounded-full text-[11px] font-bold"><?php echo $unreadCount; ?></span>
        <?php } ?>
      </a>
      <div class="text-right">
        <p class="text-sm font-semibold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        <span class="text-[11px] px-2 py-0.5 rounded bg-blue-600 font-semibold"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
      </div>
      <a href="core/handleForms.php?logoutUserBtn=1" class="px-3 py-1.5 text-xs bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-lg">Logout</a>
    </div>
  </div>
  <nav class="bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 flex gap-5 py-2.5 text-sm overflow-x-auto">
      <a href="index.php" class="text-slate-200 hover:text-white font-medium">Live Map & Flood Board</a>
      <a href="barangay-impact.php" class="text-slate-200 hover:text-white font-medium">All 75 Barangays Impact & History</a>
      <?php if ($_SESSION['role'] === 'Resident') { ?>
        <a href="submit-report.php" class="text-blue-400 hover:text-blue-300 font-semibold">+ Submit Flood Report</a>
        <a href="my-reports.php" class="text-slate-200 hover:text-white font-medium">My Reports & Retract</a>
      <?php } ?>
      <a href="notifications.php" class="text-slate-200 hover:text-white font-medium">
        Notifications <?php if ($unreadCount > 0) echo "({$unreadCount})"; ?>
      </a>
      <a href="allusers.php" class="text-slate-200 hover:text-white font-medium">All Users</a>
      <a href="profile.php" class="text-slate-200 hover:text-white font-medium">Profile</a>
      <a href="activitylogs.php" class="text-slate-200 hover:text-white font-medium">Activity Logs</a>
    </div>
  </nav>
</header>

<?php if (isset($_SESSION['message']) && isset($_SESSION['status'])) { ?>
  <div class="max-w-7xl mx-auto px-4 pt-4">
    <div class="p-3.5 rounded-xl border text-sm font-semibold <?php echo $_SESSION['status'] == '200' ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-red-50 border-red-300 text-red-800'; ?>">
      <?php echo htmlspecialchars($_SESSION['message']); ?>
    </div>
  </div>
<?php } unset($_SESSION['message']); unset($_SESSION['status']); ?>