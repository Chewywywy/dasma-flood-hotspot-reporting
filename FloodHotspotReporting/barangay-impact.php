<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }

$stats = getBarangayImpactStats($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>75 Barangays Impact & Historical Flood Frequency</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-7xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b flex flex-wrap justify-between items-center gap-3">
        <div>
          <h2 class="text-xl font-bold">All 75 Dasmariñas Barangays — Affected Residents & Multi-Year History</h2>
          <p class="text-xs text-slate-500">Shows currently affected residents, total recorded affected residents, and how many times each barangay flooded in past years.</p>
        </div>
        <input type="text" id="brgySearch" onkeyup="filterTable()" placeholder="Filter barangay name..." class="px-3.5 py-2 border rounded-xl text-sm">
      </div>
      <div class="overflow-x-auto">
        <table id="brgyTable" class="w-full text-sm text-left">
          <thead class="bg-slate-50 text-xs uppercase border-b text-slate-600">
            <tr>
              <th class="px-4 py-3">Barangay</th>
              <th class="px-4 py-3">Area / Cluster</th>
              <th class="px-4 py-3">Current Map Status</th>
              <th class="px-4 py-3">Currently Affected Residents</th>
              <th class="px-4 py-3">Total Recorded Affected</th>
              <th class="px-4 py-3">Times Affected (Past Years)</th>
              <th class="px-4 py-3">Historical Notes</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            <?php foreach ($stats as $row) {
              $isFlooded = ((int)$row['active_reports'] > 0);
            ?>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-bold text-slate-900">Brgy. <?php echo htmlspecialchars($row['barangay_name']); ?></td>
                <td class="px-4 py-3 text-xs text-slate-500"><?php echo htmlspecialchars($row['district_or_area']); ?></td>
                <td class="px-4 py-3">
                  <?php if ($isFlooded) { ?>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Flooded (<?php echo $row['active_reports']; ?>)</span>
                  <?php } else { ?>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Non-Flooded</span>
                  <?php } ?>
                </td>
                <td class="px-4 py-3 font-bold <?php echo $isFlooded ? 'text-red-700' : 'text-slate-600'; ?>">
                  <?php echo number_format($row['current_affected_residents']); ?> residents
                </td>
                <td class="px-4 py-3 font-semibold text-slate-700"><?php echo number_format($row['total_recorded_affected']); ?></td>
                <td class="px-4 py-3">
                  <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-800 font-bold text-xs">
                    <?php echo (int)$row['past_years_affected_count']; ?> times
                  </span>
                </td>
                <td class="px-4 py-3 text-xs text-slate-500"><?php echo htmlspecialchars($row['past_years_notes'] ?? ''); ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
  <script>
    function filterTable() {
      const q = document.getElementById('brgySearch').value.toLowerCase();
      document.querySelectorAll('#brgyTable tbody tr').forEach(tr => {
        tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none';
      });
    }
  </script>
</body>
</html>