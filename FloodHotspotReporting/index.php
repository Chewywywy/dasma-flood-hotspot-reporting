<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 1) { header("Location: admin/index.php"); exit(); }
if ($getUserByID['is_suspended'] == 1) { header("Location: suspended-account-error.php"); exit(); }

$searchQuery = $_GET['searchInput'] ?? '';
$barangayFilter = $_GET['barangayFilter'] ?? '';
$passFilter = $_GET['passFilter'] ?? '';
$isOfficer = ($getUserByID['role'] === 'Officer');

$barangays = getAllBarangays($pdo);
$barangayStats = getBarangayImpactStats($pdo);
$reports = getAllReports($pdo, $searchQuery, $barangayFilter, $passFilter, $isOfficer);

$floodedCount = 0;
$nonFloodedCount = 0;
$totalAffectedNow = 0;
foreach ($barangayStats as $bs) {
    if ((int)$bs['active_reports'] > 0) {
        $floodedCount++;
        $totalAffectedNow += (int)$bs['current_affected_residents'];
    } else {
        $nonFloodedCount++;
    }
}

function passBadgeClass($s) {
    if ($s === 'Impassable') return 'bg-red-100 text-red-800 border-red-300';
    if ($s === 'Heavy Vehicles Only') return 'bg-amber-100 text-amber-800 border-amber-300';
    return 'bg-emerald-100 text-emerald-800 border-emerald-300';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dasmariñas City Flood Hotspot Map & Board</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>

  <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">
    <!-- City-Wide KPI Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white p-4 rounded-2xl border shadow-sm">
        <p class="text-xs font-bold text-red-600 uppercase">Flooded Barangays (Active)</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1"><?php echo $floodedCount; ?> <span class="text-xs font-normal text-slate-400">/ 75</span></p>
      </div>
      <div class="bg-white p-4 rounded-2xl border shadow-sm">
        <p class="text-xs font-bold text-emerald-600 uppercase">Non-Flooded / Clear Barangays</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1"><?php echo $nonFloodedCount; ?> <span class="text-xs font-normal text-slate-400">/ 75</span></p>
      </div>
      <div class="bg-white p-4 rounded-2xl border shadow-sm">
        <p class="text-xs font-bold text-amber-600 uppercase">Currently Affected Residents</p>
        <p class="text-2xl font-extrabold text-amber-700 mt-1"><?php echo number_format($totalAffectedNow); ?></p>
      </div>
      <div class="bg-white p-4 rounded-2xl border shadow-sm">
        <p class="text-xs font-bold text-blue-600 uppercase">Active Incident Reports</p>
        <p class="text-2xl font-extrabold text-blue-700 mt-1"><?php echo count($reports); ?></p>
      </div>
    </div>

    <!-- Dasmariñas City Only Interactive Flood Map -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-4 border-b flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="font-bold text-slate-900">Dasmariñas City Interactive Flood Map (75 Barangays)</h2>
          <p class="text-xs text-slate-500">Map restricted strictly to Dasmariñas City, Cavite. Click any barangay pin for affected resident counts & past-year history.</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-semibold">
          <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-red-600 inline-block"></span> Flooded / Active Incident</span>
          <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-emerald-500 inline-block"></span> Non-Flooded / Passable</span>
        </div>
      </div>
      <div id="dasmaMap" class="w-full h-96 z-0"></div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border shadow-sm">
      <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET" class="grid sm:grid-cols-4 gap-3">
        <input type="text" name="searchInput" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Search barangay, street, or keyword..." class="px-3 py-2 border rounded-xl text-sm">
        <select name="barangayFilter" class="px-3 py-2 border rounded-xl text-sm">
          <option value="">All 75 Dasmariñas Barangays</option>
          <?php foreach ($barangays as $b) { ?>
            <option value="<?php echo $b['barangay_id']; ?>" <?php echo $barangayFilter == $b['barangay_id'] ? 'selected' : ''; ?>>
              Brgy. <?php echo htmlspecialchars($b['barangay_name']); ?>
            </option>
          <?php } ?>
        </select>
        <select name="passFilter" class="px-3 py-2 border rounded-xl text-sm">
          <option value="">All Passability Levels</option>
          <option <?php echo $passFilter === 'Passable to All Vehicles' ? 'selected' : ''; ?>>Passable to All Vehicles</option>
          <option <?php echo $passFilter === 'Heavy Vehicles Only' ? 'selected' : ''; ?>>Heavy Vehicles Only</option>
          <option <?php echo $passFilter === 'Impassable' ? 'selected' : ''; ?>>Impassable</option>
        </select>
        <div class="flex gap-2">
          <input type="submit" name="searchBtn" value="Search / Filter" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl cursor-pointer py-2">
          <a href="index.php" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl text-sm font-medium">Reset</a>
        </div>
      </form>
    </div>

    <!-- Incident Reports Feed -->
    <div class="grid md:grid-cols-2 gap-4">
      <?php if (count($reports) === 0) { ?>
        <div class="col-span-2 bg-white p-10 rounded-2xl border text-center text-slate-500">No incident reports matching your filter.</div>
      <?php } ?>

      <?php foreach ($reports as $row) {
        $logs = getLogsByReportID($pdo, $row['report_id']);
      ?>
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden flex flex-col">
          <div class="p-5 flex-1">
            <div class="flex flex-wrap justify-between gap-2 mb-3">
              <span class="text-xs font-bold px-2.5 py-1 rounded-full border <?php echo passBadgeClass($row['passability_status']); ?>">
                <?php echo htmlspecialchars($row['passability_status']); ?>
              </span>
              <div class="flex items-center gap-1.5">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full <?php echo $row['is_done'] == 1 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'; ?>">
                  <?php echo $row['is_done'] == 1 ? 'DONE / RESOLVED' : 'NOT DONE (' . htmlspecialchars($row['current_status']) . ')'; ?>
                </span>
              </div>
            </div>

            <h3 class="font-bold text-lg text-slate-900">Brgy. <?php echo htmlspecialchars($row['barangay_name']); ?></h3>
            <p class="text-xs text-slate-500 mb-3"><?php echo htmlspecialchars($row['street_landmark']); ?> • <?php echo htmlspecialchars($row['district_or_area']); ?></p>

            <div class="flex flex-wrap gap-2 mb-3">
              <span class="text-xs bg-slate-100 px-2.5 py-1 rounded-lg font-medium"><?php echo htmlspecialchars($row['incident_type']); ?></span>
              <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-lg font-medium">Depth: <?php echo htmlspecialchars($row['severity_level']); ?></span>
              <span class="text-xs bg-red-50 text-red-700 px-2.5 py-1 rounded-lg font-semibold">Affected: <?php echo number_format($row['affected_residents']); ?> residents</span>
              <span class="text-xs bg-purple-50 text-purple-700 px-2.5 py-1 rounded-lg font-medium">Past Years Flooded: <?php echo (int)$row['past_years_affected_count']; ?>x</span>
            </div>

            <p class="text-sm text-slate-700 mb-3"><?php echo htmlspecialchars($row['description']); ?></p>

            <?php if (!empty($row['photo_name'])) { ?>
              <img src="uploads/<?php echo htmlspecialchars($row['photo_name']); ?>" alt="Incident Photo" class="w-full h-44 object-cover rounded-xl border mb-3">
            <?php } ?>

            <?php if (count($logs) > 0) {
              $latest = $logs[count($logs) - 1];
            ?>
              <div class="mt-2 p-2.5 bg-slate-50 border rounded-xl text-xs">
                <strong>Latest DRRM/Admin Update (<?php echo htmlspecialchars($latest['new_status']); ?>):</strong>
                <?php echo htmlspecialchars($latest['remarks']); ?>
                <span class="block text-slate-400 mt-1">By <?php echo htmlspecialchars($latest['officer_name']); ?> • <?php echo htmlspecialchars($latest['date_added']); ?></span>
              </div>
            <?php } ?>

            <!-- DRRM Officer Done / Not Done Controls -->
            <?php if ($isOfficer) { ?>
              <form action="core/handleForms.php" method="POST" class="mt-4 pt-4 border-t space-y-2.5">
                <input type="hidden" name="report_id" value="<?php echo $row['report_id']; ?>">
                <p class="text-xs font-bold text-blue-700 uppercase">DRRM Officer Verification & Done Status</p>
                <div class="grid grid-cols-3 gap-2">
                  <select name="is_done" class="px-2.5 py-1.5 border rounded-lg text-xs font-bold bg-slate-50">
                    <option value="0" <?php echo $row['is_done']==0?'selected':''; ?>>Not Done (Active)</option>
                    <option value="1" <?php echo $row['is_done']==1?'selected':''; ?>>Done (Resolved)</option>
                  </select>
                  <select name="new_status" class="px-2.5 py-1.5 border rounded-lg text-xs">
                    <option <?php echo $row['current_status']==='Verified Active'?'selected':''; ?>>Verified Active</option>
                    <option <?php echo $row['current_status']==='Clearing Dispatched'?'selected':''; ?>>Clearing Dispatched</option>
                    <option <?php echo $row['current_status']==='Done / Resolved'?'selected':''; ?>>Done / Resolved</option>
                    <option <?php echo $row['current_status']==='Rejected/Duplicate'?'selected':''; ?>>Rejected/Duplicate</option>
                  </select>
                  <select name="passability_status" class="px-2.5 py-1.5 border rounded-lg text-xs">
                    <option <?php echo $row['passability_status']==='Passable to All Vehicles'?'selected':''; ?>>Passable to All Vehicles</option>
                    <option <?php echo $row['passability_status']==='Heavy Vehicles Only'?'selected':''; ?>>Heavy Vehicles Only</option>
                    <option <?php echo $row['passability_status']==='Impassable'?'selected':''; ?>>Impassable</option>
                  </select>
                </div>
                <input type="text" name="remarks" required placeholder="Update remarks (sent as notification to Resident)..." class="w-full px-3 py-1.5 border rounded-lg text-xs">
                <input type="submit" name="updateStatusBtn" value="Save Status & Notify Resident" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg cursor-pointer">
              </form>
            <?php } ?>
          </div>

          <div class="bg-slate-50 px-5 py-2.5 border-t text-xs text-slate-500 flex flex-wrap justify-between gap-2">
            <span>Reported by: <a href="viewuser.php?user_id=<?php echo $row['reporter_id']; ?>" class="text-blue-600 hover:underline font-semibold"><?php echo htmlspecialchars($row['added_by']); ?></a></span>
            <span>Updated: <?php echo htmlspecialchars($row['last_updated']); ?></span>
          </div>
        </div>
      <?php } ?>
    </div>
  </main>

  <script>
    // Restrict map strictly to Dasmariñas City, Cavite bounds
    const dasmaBounds = L.latLngBounds([14.2350, 120.8950], [14.3750, 121.0250]);
    const map = L.map('dasmaMap', {
      center: [14.3260, 120.9550],
      zoom: 13,
      minZoom: 12,
      maxZoom: 17,
      maxBounds: dasmaBounds,
      maxBoundsViscosity: 1.0
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap | Dasmariñas City CDRRMO'
    }).addTo(map);

    const barangaysData = <?php echo json_encode($barangayStats); ?>;
    barangaysData.forEach(b => {
      const isFlooded = parseInt(b.active_reports) > 0;
      const markerColor = isFlooded ? '#dc2626' : '#10b981';
      const circle = L.circleMarker([parseFloat(b.latitude), parseFloat(b.longitude)], {
        radius: isFlooded ? 10 : 6,
        fillColor: markerColor,
        color: '#ffffff',
        weight: 2,
        opacity: 1,
        fillOpacity: 0.9
      }).addTo(map);

      circle.bindPopup(`
        <div style="min-width: 210px; font-family: sans-serif;">
          <strong style="font-size: 14px;">Brgy. ${b.barangay_name}</strong><br>
          <span style="font-size: 11px; color: #64748b;">${b.district_or_area}</span><hr style="margin: 6px 0;">
          <span style="font-size: 12px; font-weight: bold; color: ${isFlooded ? '#dc2626' : '#059669'};">
            Status: ${isFlooded ? 'FLOODED (' + b.active_reports + ' Active)' : 'NON-FLOODED / CLEAR'}
          </span><br>
          <span style="font-size: 12px;">Currently Affected Residents: <strong>${Number(b.current_affected_residents).toLocaleString()}</strong></span><br>
          <span style="font-size: 12px;">Affected in Past Years: <strong>${b.past_years_affected_count} times</strong></span><br>
          ${b.worst_passability ? `<span style="font-size: 11px; color: #b45309;">Road: ${b.worst_passability}</span>` : ''}
        </div>
      `);
    });
  </script>
</body>
</html>