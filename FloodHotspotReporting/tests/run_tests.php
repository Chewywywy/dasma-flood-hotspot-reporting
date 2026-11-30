<?php
// Automated Smoke & Integration Test Suite for FloodHotspotReporting
require_once __DIR__ . '/../core/dbConfig.php';
require_once __DIR__ . '/../core/models.php';
require_once __DIR__ . '/../core/validate.php';
require_once __DIR__ . '/../admin/core/models.php';

$isCli = (php_sapi_name() === 'cli');
$results = [];

function assertTest($name, $condition, $details = '') {
    global $results;
    $results[] = [
        'name' => $name,
        'pass' => (bool)$condition,
        'details' => $details
    ];
}

// 1. Check required files exist
$requiredFiles = [
    'login.php', 'register.php', 'index.php', 'barangay-impact.php',
    'submit-report.php', 'my-reports.php', 'edit-report.php', 'delete-report.php',
    'notifications.php', 'allusers.php', 'viewuser.php', 'profile.php',
    'activitylogs.php', 'suspended-account-error.php',
    'core/dbConfig.php', 'core/models.php', 'core/handleForms.php', 'core/validate.php',
    'admin/index.php', 'admin/login.php', 'admin/allusers.php', 'admin/alladmins.php',
    'admin/register-an-admin.php', 'admin/suspend-an-account.php',
    'admin/core/models.php', 'admin/core/handleForms.php'
];
$missingFiles = [];
foreach ($requiredFiles as $rf) {
    if (!file_exists(__DIR__ . '/../' . $rf)) {
        $missingFiles[] = $rf;
    }
}
assertTest('All 26 Required Project Files Exist', count($missingFiles) === 0, count($missingFiles) ? 'Missing: ' . implode(', ', $missingFiles) : '26/26 files verified');

// 2. Check all 75 Dasmariñas Barangays seeded with valid Dasma coordinates
$barangays = getAllBarangays($pdo);
$validCoords = true;
foreach ($barangays as $b) {
    if ($b['latitude'] < 14.23 || $b['latitude'] > 14.38 || $b['longitude'] < 120.89 || $b['longitude'] > 121.03) {
        $validCoords = false;
        break;
    }
}
assertTest('All 75 Dasmariñas Barangays Seeded', count($barangays) === 75, 'Found ' . count($barangays) . ' barangays');
assertTest('All 75 Barangay Coordinates Inside Dasmariñas Bounds', $validCoords, 'Lat 14.23–14.38, Lng 120.89–121.03');

// 3. Check Demo Accounts & Password Hashing
$resUser = checkIfUserExists($pdo, 'resident@dasma.ph');
$offUser = checkIfUserExists($pdo, 'officer@dasma.ph');
$admUser = checkIfUserExists($pdo, 'admin@dasma.ph');
$banUser = checkIfUserExists($pdo, 'bong.magno@gmail.com');

assertTest('Demo Accounts Exist (Resident, Officer, Admin)', $resUser['result'] && $offUser['result'] && $admUser['result'], 'All 3 demo roles found');
assertTest('Password Hash Verification (Burol2026!)', password_verify('Burol2026!', $resUser['userInfoArray']['password']), 'password_verify() succeeded');
assertTest('Admin Role Flag (is_admin = 1) vs Non-Admin (is_admin = 0)', (int)$admUser['userInfoArray']['is_admin'] === 1 && (int)$resUser['userInfoArray']['is_admin'] === 0, 'RBAC flags verified');
assertTest('Pre-Suspended Account Flag (is_suspended = 1)', $banUser['result'] && (int)$banUser['userInfoArray']['is_suspended'] === 1, 'bong.magno@gmail.com is suspended');

// 4. Check Input Sanitization & Password Strength Validator
$xssInput = sanitizeInput("  <script>alert('xss')</script>  ");
assertTest('XSS Input Sanitization (sanitizeInput)', strpos($xssInput, '<script>') === false && strpos($xssInput, '&lt;script&gt;') !== false, 'Escaped safely');
assertTest('Password Policy Validator (validatePassword)', validatePassword('StrongPass123') === true && validatePassword('weak') === false, 'Enforces >8 chars, upper, lower, number');

// 5. Integration Tests inside Rollback Transaction (keeps DB clean)
$pdo->beginTransaction();
try {
    // 5a. Submit a new flood report
    $insRes = insertReport($pdo, 1, 5, 'Test St Corner Main', 'Flash Flood', 'Knee-Deep', 'Heavy Vehicles Only', 55, 'Automated test flood report', null, 'Juan Dela Cruz');
    $newReportId = (int)$pdo->lastInsertId();
    // Retrieve the actual report ID inserted right before activity log
    $latestReport = $pdo->query("SELECT * FROM incident_reports ORDER BY report_id DESC LIMIT 1")->fetch();
    $testReportId = (int)$latestReport['report_id'];
    assertTest('Insert Flood Report with Affected Residents', $insRes['status'] === '200' && (int)$latestReport['affected_residents'] === 55, "Report #{$testReportId} created");

    // 5b. Mark Done by DRRM/Admin & Verify Resident Notification Created
    $beforeNotifs = count(getUserNotifications($pdo, 1));
    $doneRes = updateReportStatusAndDone($pdo, $testReportId, 2, 'Carlo Reyes', 1, 'Done / Resolved', 'Passable to All Vehicles', 'Drainage cleared by BDRRM test crew');
    $afterNotifs = count(getUserNotifications($pdo, 1));
    $updatedReport = getReportByID($pdo, $testReportId);
    assertTest('DRRM/Admin Mark Done + Auto Resident Notification', $doneRes['status'] === '200' && (int)$updatedReport['is_done'] === 1 && $afterNotifs === $beforeNotifs + 1, 'is_done=1 & notification delivered');

    // 5c. Submit another report and test Resident Retraction
    insertReport($pdo, 1, 6, 'Retract Test Alley', 'Clogged Drainage', 'Ankle-Deep', 'Passable to All Vehicles', 10, 'False alarm test', null, 'Juan Dela Cruz');
    $retractTarget = $pdo->query("SELECT * FROM incident_reports ORDER BY report_id DESC LIMIT 1")->fetch();
    $retRes = retractReport($pdo, (int)$retractTarget['report_id'], 1, 'Juan Dela Cruz', 'Water subsided quickly');
    $retractedRow = getReportByID($pdo, (int)$retractTarget['report_id']);
    assertTest('Resident Report Retraction', $retRes['status'] === '200' && $retractedRow['current_status'] === 'Retracted by Resident' && (int)$retractedRow['is_done'] === 1, 'Status set to Retracted by Resident');

    // 5d. Admin Suspend & Unsuspend Account Toggle
    suspendAccount($pdo, 1, 'Kap. Maria Santos');
    $suspendedCheck = getUserByID($pdo, 1);
    unsuspendAccount($pdo, 1, 'Kap. Maria Santos');
    $unsuspendedCheck = getUserByID($pdo, 1);
    assertTest('Admin Account Ban / Unban Toggle', (int)$suspendedCheck['is_suspended'] === 1 && (int)$unsuspendedCheck['is_suspended'] === 0, 'is_suspended toggled 1 -> 0');

    // 5e. Duplicate User Check
    $dupCheck = insertNewUser($pdo, 'Duplicate User', 'resident@dasma.ph', '09170000000', 'hash', 0);
    assertTest('Duplicate Email Registration Blocked', $dupCheck['status'] === '400', $dupCheck['message']);
} finally {
    $pdo->rollBack();
}

$passed = count(array_filter($results, fn($r) => $r['pass']));
$total = count($results);

if ($isCli) {
    echo "\n=== DASMARIÑAS FLOOD HOTSPOT REPORTING — AUTOMATED TEST SUITE ===\n";
    foreach ($results as $r) {
        $badge = $r['pass'] ? "[PASS]" : "[FAIL]";
        echo sprintf("%-6s %-55s %s\n", $badge, $r['name'], $r['details']);
    }
    echo "\nResult: {$passed}/{$total} tests passed (Database changes rolled back cleanly).\n\n";
    exit($passed === $total ? 0 : 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Automated Test Suite — FloodHotspotReporting</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-6">
  <div class="max-w-4xl mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
    <div class="flex justify-between items-center border-b border-slate-800 pb-4 mb-5">
      <div>
        <h1 class="text-xl font-extrabold text-white">Automated Integration & Bug Test Suite</h1>
        <p class="text-xs text-slate-400">All write tests run inside a rollback transaction so your seeded data remains untouched.</p>
      </div>
      <span class="px-4 py-1.5 rounded-full text-sm font-bold <?php echo $passed === $total ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-red-500/20 text-red-300'; ?>">
        <?php echo "{$passed} / {$total} PASSED"; ?>
      </span>
    </div>
    <div class="space-y-2.5">
      <?php foreach ($results as $r) { ?>
        <div class="p-3.5 rounded-xl border flex justify-between items-center <?php echo $r['pass'] ? 'bg-slate-950/60 border-slate-800' : 'bg-red-950/40 border-red-800'; ?>">
          <div>
            <p class="font-semibold text-sm"><?php echo htmlspecialchars($r['name']); ?></p>
            <p class="text-xs text-slate-400"><?php echo htmlspecialchars($r['details']); ?></p>
          </div>
          <span class="px-2.5 py-1 rounded-lg text-xs font-bold <?php echo $r['pass'] ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'; ?>">
            <?php echo $r['pass'] ? 'PASS' : 'FAIL'; ?>
          </span>
        </div>
      <?php } ?>
    </div>
    <div class="mt-6 pt-4 border-t border-slate-800 flex justify-between text-xs text-slate-400">
      <span>Dasmariñas City Flood Hotspot System</span>
      <a href="../login.php" class="text-blue-400 hover:underline font-semibold">&larr; Return to Login Page</a>
    </div>
  </div>
</body>
</html>