<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }
if ($getUserByID['role'] !== 'Resident') { header("Location: index.php"); exit(); }
$myReports = getReportsByUser($pdo, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Reports & Retract</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-5xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b">
        <h2 class="text-lg font-bold">My Submitted Flood Reports</h2>
        <p class="text-xs text-slate-500">You can retract any active report if floodwaters have subsided or if reported in error.</p>
      </div>
      <div class="divide-y">
        <?php if (count($myReports) === 0) { ?>
          <p class="p-8 text-center text-sm text-slate-500">You have not submitted any reports yet.</p>
        <?php } ?>
        <?php foreach ($myReports as $r) { ?>
          <div class="p-5 flex flex-wrap justify-between items-center gap-4">
            <div class="space-y-1">
              <p class="font-bold text-slate-900">Brgy. <?php echo htmlspecialchars($r['barangay_name']); ?> — <span class="text-blue-600"><?php echo htmlspecialchars($r['incident_type']); ?></span></p>
              <p class="text-xs text-slate-600"><?php echo htmlspecialchars($r['street_landmark']); ?> • Affected: <strong><?php echo number_format($r['affected_residents']); ?> residents</strong></p>
              <p class="text-xs text-slate-400">Status: <strong><?php echo htmlspecialchars($r['current_status']); ?></strong> (<?php echo $r['is_done'] == 1 ? 'DONE' : 'NOT DONE'; ?>) • Updated: <?php echo htmlspecialchars($r['last_updated']); ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <?php if ($r['current_status'] === 'Unverified') { ?>
                <a href="edit-report.php?report_id=<?php echo $r['report_id']; ?>" class="px-3 py-1.5 bg-amber-50 text-amber-800 border border-amber-200 rounded-lg text-xs font-semibold">Edit</a>
                <a href="delete-report.php?report_id=<?php echo $r['report_id']; ?>" class="px-3 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-semibold">Delete</a>
              <?php } ?>

              <?php if ($r['is_done'] == 0 && $r['current_status'] !== 'Retracted by Resident') { ?>
                <form action="core/handleForms.php" method="POST" class="flex items-center gap-1.5" onsubmit="return confirm('Retract this report and remove it from active flood alerts?');">
                  <input type="hidden" name="report_id" value="<?php echo $r['report_id']; ?>">
                  <input type="text" name="retract_reason" required placeholder="Reason to retract..." class="px-2.5 py-1.5 border rounded-lg text-xs">
                  <input type="submit" name="retractReportBtn" value="Retract Report" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold cursor-pointer">
                </form>
              <?php } ?>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </main>
</body>
</html>