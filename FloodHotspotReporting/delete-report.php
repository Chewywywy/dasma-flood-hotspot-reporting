<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }

$report = getReportByID($pdo, $_GET['report_id'] ?? 0);
if (!$report || $report['reporter_id'] != $_SESSION['user_id'] || $report['current_status'] !== 'Unverified') {
    header("Location: my-reports.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Report</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl border border-red-200 shadow-sm p-6">
      <h2 class="text-lg font-bold text-red-700 mb-2">Are you sure you want to delete this report?</h2>
      <p class="font-semibold">Brgy. <?php echo htmlspecialchars($report['barangay_name'] . " — " . $report['incident_type']); ?></p>
      <p class="text-xs text-slate-500 mb-3"><?php echo htmlspecialchars($report['street_landmark']); ?> • <?php echo htmlspecialchars($report['date_added']); ?></p>
      <p class="text-sm text-slate-700 mb-4"><?php echo htmlspecialchars($report['description']); ?></p>
      <form action="core/handleForms.php?report_id=<?php echo $report['report_id']; ?>" method="POST" class="flex gap-3">
        <input type="submit" name="deleteReportBtn" value="Confirm Delete" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl cursor-pointer">
        <a href="my-reports.php" class="px-4 py-2 bg-slate-100 text-sm rounded-xl">Cancel</a>
      </form>
    </div>
  </main>
</body>
</html>