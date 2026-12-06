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
$barangays = getAllBarangays($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Report</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-2xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-xl font-bold mb-4">Edit Unverified Flood Report</h2>
      <form action="core/handleForms.php?report_id=<?php echo $report['report_id']; ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold mb-1">Barangay</label>
            <select name="barangay_id" class="w-full px-3 py-2 border rounded-xl text-sm">
              <?php foreach ($barangays as $b) { ?>
                <option value="<?php echo $b['barangay_id']; ?>" <?php echo $b['barangay_id'] == $report['barangay_id'] ? 'selected' : ''; ?>>
                  Brgy. <?php echo htmlspecialchars($b['barangay_name']); ?>
                </option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Street / Landmark</label>
            <input type="text" name="street_landmark" required value="<?php echo htmlspecialchars($report['street_landmark']); ?>" class="w-full px-3 py-2 border rounded-xl text-sm">
          </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold mb-1">Affected Residents</label>
            <input type="number" name="affected_residents" min="0" required value="<?php echo (int)$report['affected_residents']; ?>" class="w-full px-3 py-2 border rounded-xl text-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Incident Type</label>
            <select name="incident_type" class="w-full px-3 py-2 border rounded-xl text-sm">
              <option <?php echo $report['incident_type']==='Flash Flood'?'selected':''; ?>>Flash Flood</option>
              <option <?php echo $report['incident_type']==='Clogged Drainage'?'selected':''; ?>>Clogged Drainage</option>
              <option <?php echo $report['incident_type']==='Overflowing Creek', 'Street Flooding', 'Road Washout'?'selected':''; ?>>Overflowing Creek</option>
                            <option value="Street Flooding" <?= ($report['incident_type'] ?? '') === 'Street Flooding' ? 'selected' : '' ?>>Street Flooding</option>
                            <option value="Road Washout" <?= ($report['incident_type'] ?? '') === 'Road Washout' ? 'selected' : '' ?>>Road Washout</option>
            </select>
          </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold mb-1">Water Severity</label>
            <select name="severity_level" class="w-full px-3 py-2 border rounded-xl text-sm">
              <option <?php echo $report['severity_level']==='Ankle-Deep'?'selected':''; ?>>Ankle-Deep</option>
              <option <?php echo $report['severity_level']==='Knee-Deep'?'selected':''; ?>>Knee-Deep</option>
              <option <?php echo $report['severity_level']==='Waist-Deep or Higher'?'selected':''; ?>>Waist-Deep or Higher</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Road Passability</label>
            <select name="passability_status" class="w-full px-3 py-2 border rounded-xl text-sm">
              <option <?php echo $report['passability_status']==='Passable to All Vehicles'?'selected':''; ?>>Passable to All Vehicles</option>
              <option <?php echo $report['passability_status']==='Heavy Vehicles Only'?'selected':''; ?>>Heavy Vehicles Only</option>
              <option <?php echo $report['passability_status']==='Impassable'?'selected':''; ?>>Impassable</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1">Description</label>
          <textarea name="description" rows="3" required class="w-full px-3 py-2 border rounded-xl text-sm"><?php echo htmlspecialchars($report['description']); ?></textarea>
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1">Replace Photo (Optional)</label>
          <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="w-full text-sm">
        </div>
        <div class="flex gap-2">
          <input type="submit" name="editReportBtn" value="Save Changes" class="px-5 py-2 bg-blue-600 text-white text-sm font-bold rounded-xl cursor-pointer">
          <a href="my-reports.php" class="px-4 py-2 bg-slate-100 text-sm rounded-xl">Cancel</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>