<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$getUserByID = getUserByID($pdo, $_SESSION['user_id']);
if ($getUserByID['is_admin'] == 0) { header("Location: ../index.php"); exit(); }
$users = getAdminNonAdminUsers($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
  <?php include 'navbar.php'; ?>
  <main class="max-w-5xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
      <div class="p-5 border-b"><h2 class="text-lg font-bold">Manage Residents & DRRM Officers</h2></div>
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs uppercase border-b">
          <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Status</th></tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($users as $row) { ?>
            <tr>
              <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($row['full_name']); ?></td>
              <td class="px-4 py-3 text-slate-500"><?php echo htmlspecialchars($row['email']); ?></td>
              <td class="px-4 py-3">
                <form action="core/handleForms.php" method="POST" class="flex gap-2">
                  <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                  <select name="role" class="border rounded px-2 py-1 text-xs">
                    <option <?php echo $row['role']==='Resident'?'selected':''; ?>>Resident</option>
                    <option <?php echo $row['role']==='Officer'?'selected':''; ?>>Officer</option>
                    <option <?php echo $row['role']==='Admin'?'selected':''; ?>>Admin</option>
                  </select>
                  <input type="submit" name="changeRoleBtn" value="Save" class="px-2.5 py-1 bg-slate-800 text-white text-xs rounded cursor-pointer">
                </form>
              </td>
              <td class="px-4 py-3">
                <a href="suspend-an-account.php?user_id=<?php echo $row['user_id']; ?>" class="px-3 py-1 rounded text-xs font-semibold border <?php echo $row['is_suspended']==0 ? 'bg-red-50 text-red-700 border-red-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'; ?>">
                  <?php echo $row['is_suspended']==0 ? 'Suspend Account' : 'Unsuspend Account'; ?>
                </a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>