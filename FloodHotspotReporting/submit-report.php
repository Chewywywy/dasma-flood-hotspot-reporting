<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }
if ($getUserByID['role'] !== 'Resident') { header("Location: index.php"); exit(); }
$barangays = getAllBarangays($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Flood Report — Dasmariñas</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-2xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6">
      <h2 class="text-xl font-bold mb-1">Report Flood or Clogged Drainage in Dasmariñas</h2>
      <p class="text-sm text-slate-500 mb-5">Select any of the 75 barangays, estimated affected residents, and road passability.</p>
      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="space-y-4">
        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold mb-1">Barangay (Dasmariñas City)</label>
            <select name="barangay_id" required class="w-full px-3 py-2 border rounded-xl text-sm">
              <?php foreach ($barangays as $b) { ?>
                <option value="<?php echo $b['barangay_id']; ?>">
                  Brgy. <?php echo htmlspecialchars($b['barangay_name']); ?> (<?php echo htmlspecialchars($b['district_or_area']); ?>)
                </option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Street / Specific Landmark</label>
            <input type="text" name="street_landmark" required placeholder="e.g., Congressional Rd Corner Kadiwa" class="w-full px-3 py-2 border rounded-xl text-sm">
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold mb-1">Estimated Affected Residents</label>
            <input type="number" name="affected_residents" min="0" value="25" required class="w-full px-3 py-2 border rounded-xl text-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Incident Type</label>
            <select name="incident_type" class="w-full px-3 py-2 border rounded-xl text-sm">
              <option>Flash Flood</option>
              <option>Clogged Drainage</option>
              <option>Overflowing Creek</option>
                            <option value="Street Flooding">Street Flooding</option>
                            <option value="Road Washout">Road Washout</option>
            </select>
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold mb-1">Water Severity</label>
            <select name="severity_level" class="w-full px-3 py-2 border rounded-xl text-sm">
              <option>Ankle-Deep</option>
              <option>Knee-Deep</option>
              <option>Waist-Deep or Higher</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Road Passability</label>
            <select name="passability_status" class="w-full px-3 py-2 border rounded-xl text-sm">
              <option>Passable to All Vehicles</option>
              <option>Heavy Vehicles Only</option>
              <option>Impassable</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Description</label>
          <textarea name="description" rows="3" required placeholder="Describe water level, affected households, or blocked drainage..." class="w-full px-3 py-2 border rounded-xl text-sm"></textarea>
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1">Photo Evidence (JPG/PNG, Max 5MB)</label>
          <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="w-full text-sm">
        </div>
        <input type="submit" name="insertReportBtn" value="Submit Incident Report" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl cursor-pointer">
      </form>
    </div>
  </main>
</body>
</html>