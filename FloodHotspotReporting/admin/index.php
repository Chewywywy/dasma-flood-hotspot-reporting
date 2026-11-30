<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 0) { header("Location: ../index.php"); exit(); }

$allReports = getAllReports($pdo, "", "", "", true);
$allUsers = getAdminNonAdminUsers($pdo);
$barangayStats = getBarangayImpactStats($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard — Dasmariñas Flood Watch</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">
    <!-- 1. Admin Report Done / Not Done & Notify Resident Section -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b">
        <h2 class="text-lg font-bold">Incident Reports — Mark Done / Not Done & Notify Resident</h2>
        <p class="text-xs text-slate-500">Updating any report automatically sends a notification to the resident who submitted it.</p>
      </div>
      <div class="divide-y">
        <?php foreach ($allReports as $r) { ?>
          <div class="p-4 flex flex-wrap justify-between items-center gap-4">
            <div class="max-w-xl">
              <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-xs font-bold <?php echo $r['is_done']==1 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'; ?>">
                  <?php echo $r['is_done']==1 ? 'DONE' : 'NOT DONE'; ?>
                </span>
                <span class="font-bold text-sm">Brgy. <?php echo htmlspecialchars($r['barangay_name']); ?> — <?php echo htmlspecialchars($r['incident_type']); ?></span>
              </div>
              <p class="text-xs text-slate-600 mt-1"><?php echo htmlspecialchars($r['street_landmark']); ?> • Affected: <strong><?php echo number_format($r['affected_residents']); ?> residents</strong> • By: <?php echo htmlspecialchars($r['added_by']); ?></p>
            </div>
            <form action="core/handleForms.php" method="POST" class="flex flex-wrap items-center gap-2">
              <input type="hidden" name="report_id" value="<?php echo $r['report_id']; ?>">
              <select name="is_done" class="px-2.5 py-1.5 border rounded-lg text-xs font-bold">
                <option value="0" <?php echo $r['is_done']==0?'selected':''; ?>>Not Done</option>
                <option value="1" <?php echo $r['is_done']==1?'selected':''; ?>>Done (Resolved)</option>
              </select>
              <select name="new_status" class="px-2.5 py-1.5 border rounded-lg text-xs">
                <option <?php echo $r['current_status']==='Verified Active'?'selected':''; ?>>Verified Active</option>
                <option <?php echo $r['current_status']==='Clearing Dispatched'?'selected':''; ?>>Clearing Dispatched</option>
                <option <?php echo $r['current_status']==='Done / Resolved'?'selected':''; ?>>Done / Resolved</option>
              </select>
              <select name="passability_status" class="px-2.5 py-1.5 border rounded-lg text-xs">
                <option <?php echo $r['passability_status']==='Passable to All Vehicles'?'selected':''; ?>>Passable to All Vehicles</option>
                <option <?php echo $r['passability_status']==='Heavy Vehicles Only'?'selected':''; ?>>Heavy Vehicles Only</option>
                <option <?php echo $r['passability_status']==='Impassable'?'selected':''; ?>>Impassable</option>
              </select>
              <input type="text" name="remarks" required placeholder="Remarks for resident..." class="px-2.5 py-1.5 border rounded-lg text-xs">
              <input type="submit" name="adminUpdateReportBtn" value="Update & Notify" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-lg cursor-pointer">
            </form>
          </div>
        <?php } ?>
      </div>
    </div>

    <!-- 2. Non-Admin Account Ban / Suspension Control -->
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-bold">Non-Admin Accounts (Suspend / Ban Control)</h2>
        <a href="register-an-admin.php" class="px-3 py-1.5 bg-amber-600 text-white text-xs font-bold rounded-lg">+ Register an Admin</a>
      </div>
      <ul class="divide-y">
        <?php foreach ($allUsers as $row) { ?>
          <li class="py-3 flex flex-wrap justify-between items-center gap-2">
            <div>
              <span class="font-semibold text-sm"><?php echo htmlspecialchars($row['full_name']); ?></span>
              <span class="text-xs text-slate-500 ml-2">(<?php echo htmlspecialchars($row['email']); ?> — <?php echo htmlspecialchars($row['role']); ?>)</span>
              <?php if ((int)$row['is_suspended'] === 1) { ?>
                <span class="ml-2 px-2 py-0.5 text-xs font-bold bg-red-100 text-red-700 rounded">SUSPENDED</span>
              <?php } ?>
            </div>
            <div>
              <?php if ($row['is_suspended'] == 0) { ?>
                <a href="suspend-an-account.php?user_id=<?php echo $row['user_id']; ?>" style="float: right;" class="px-3 py-1 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-semibold">Suspend Account</a>
              <?php } else { ?>
                <a href="suspend-an-account.php?user_id=<?php echo $row['user_id']; ?>" style="float: right;" class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-semibold">Unsuspend Account</a>
              <?php } ?>
            </div>
          </li>
        <?php } ?>
      </ul>
    </div>

    <!-- 3. 75 Barangays Affected Residents & Past-Years Historical Count -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b">
        <h2 class="text-lg font-bold">75 Dasmariñas Barangays — Affected Residents & Past-Years Flood Count</h2>
      </div>
      <div class="overflow-x-auto max-h-96">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 text-xs uppercase border-b sticky top-0">
            <tr>
              <th class="px-4 py-3">Barangay</th>
              <th class="px-4 py-3">Currently Affected</th>
              <th class="px-4 py-3">Times Affected (Past Years)</th>
              <th class="px-4 py-3">Update Historical Record</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            <?php foreach ($barangayStats as $b) { ?>
              <tr>
                <td class="px-4 py-2.5 font-bold">Brgy. <?php echo htmlspecialchars($b['barangay_name']); ?></td>
                <td class="px-4 py-2.5 text-red-700 font-semibold"><?php echo number_format($b['current_affected_residents']); ?> residents</td>
                <td class="px-4 py-2.5 font-bold text-purple-700"><?php echo (int)$b['past_years_affected_count']; ?> times</td>
                <td class="px-4 py-2.5">
                  <form action="core/handleForms.php" method="POST" class="flex gap-2">
                    <input type="hidden" name="barangay_id" value="<?php echo $b['barangay_id']; ?>">
                    <input type="number" name="past_years_affected_count" value="<?php echo (int)$b['past_years_affected_count']; ?>" class="w-20 px-2 py-1 border rounded text-xs">
                    <input type="text" name="past_years_notes" value="<?php echo htmlspecialchars($b['past_years_notes'] ?? ''); ?>" class="w-56 px-2 py-1 border rounded text-xs">
                    <input type="submit" name="updateBarangayHistoryBtn" value="Save" class="px-2.5 py-1 bg-slate-800 text-white text-xs rounded cursor-pointer">
                  </form>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>