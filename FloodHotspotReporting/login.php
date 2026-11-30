<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Dasmariñas City Flood Hotspot System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4 relative overflow-x-hidden">
  <!-- Decorative Ambient Glows -->
  <div class="pointer-events-none fixed -top-24 -left-24 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl"></div>
  <div class="pointer-events-none fixed -bottom-24 -right-24 w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl"></div>

  <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden grid lg:grid-cols-12 border border-slate-800/40 relative z-10">
    <!-- Left Branding & Live Dasma Highlights Panel -->
    <div class="lg:col-span-6 bg-gradient-to-br from-slate-900 via-blue-950 to-cyan-950 text-white p-8 lg:p-10 flex flex-col justify-between">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold mb-6">
          <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
          City Government of Dasmariñas, Cavite
        </div>
        <h1 class="text-3xl lg:text-4xl font-extrabold leading-tight tracking-tight">
          Dasmariñas City <span class="text-cyan-400">Flood Hotspot</span> & DRRM Watch
        </h1>
        <p class="text-sm text-slate-300 mt-3 leading-relaxed">
          Real-time street flood reporting, interactive 75-barangay hazard mapping, affected resident tracking, and coordinated CDRRMO response across Dasmariñas.
        </p>

        <div class="mt-8 space-y-3">
          <div class="flex items-start gap-3 bg-white/5 border border-white/10 rounded-2xl p-3.5">
            <div class="h-8 w-8 rounded-lg bg-cyan-500/20 text-cyan-300 flex items-center justify-center font-bold text-sm shrink-0">75</div>
            <div>
              <p class="text-sm font-semibold text-white">Complete Dasmariñas Barangay Coverage</p>
              <p class="text-xs text-slate-400">Tracks current affected residents & multi-year flood history per barangay.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 bg-white/5 border border-white/10 rounded-2xl p-3.5">
            <div class="h-8 w-8 rounded-lg bg-emerald-500/20 text-emerald-300 flex items-center justify-center font-bold text-sm shrink-0">24/7</div>
            <div>
              <p class="text-sm font-semibold text-white">Live Interactive Flooded vs. Clear Map</p>
              <p class="text-xs text-slate-400">Instant DRRM & Admin resolution updates with resident notifications.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
        <span>CDRRMO Operations Portal</span>
        <span>Cavite, Philippines</span>
      </div>
    </div>

    <!-- Right Sign-In Form Panel -->
    <div class="lg:col-span-6 p-8 lg:p-10 flex flex-col justify-center bg-white">
      <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Welcome Back</h2>
        <p class="text-sm text-slate-500 mt-1">Sign in to report flood incidents or monitor road passability.</p>
      </div>

      <?php if (isset($_SESSION['message']) && isset($_SESSION['status'])) { ?>
        <div class="mb-4 p-3.5 rounded-xl text-sm font-semibold <?php echo $_SESSION['status'] == '200' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
          <?php echo htmlspecialchars($_SESSION['message']); ?>
        </div>
      <?php } unset($_SESSION['message']); unset($_SESSION['status']); ?>

      <form action="core/handleForms.php" method="POST" class="space-y-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
          <input type="email" name="email" required placeholder="resident@dasma.ph" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 rounded-xl text-sm outline-none transition">
        </div>
        <div>
          <div class="flex justify-between items-center mb-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Password</label>
            <button type="button" onclick="togglePass()" class="text-xs text-blue-600 hover:underline font-medium">Show / Hide</button>
          </div>
          <input id="loginPassword" type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 rounded-xl text-sm outline-none transition">
        </div>
        <input type="submit" name="loginUserBtn" value="Sign In to Flood Watch" class="w-full py-3 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 cursor-pointer transition">
      </form>

      <div class="mt-5 flex items-center justify-between text-sm">
        <span class="text-slate-500">New resident? <a href="register.php" class="text-blue-600 font-bold hover:underline">Create Account</a></span>
        <a href="admin/login.php" class="text-amber-700 font-semibold hover:underline text-xs">Admin Portal &rarr;</a>
      </div>

      <div class="mt-6 pt-5 border-t border-slate-100">
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center mb-3">Quick Demo Role Access (Password: Burol2026!)</p>
        <div class="grid grid-cols-3 gap-2">
          <form action="core/handleForms.php" method="POST">
            <input type="hidden" name="email" value="resident@dasma.ph">
            <input type="hidden" name="password" value="Burol2026!">
            <input type="submit" name="loginUserBtn" value="Resident" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl text-xs font-bold cursor-pointer transition">
          </form>
          <form action="core/handleForms.php" method="POST">
            <input type="hidden" name="email" value="officer@dasma.ph">
            <input type="hidden" name="password" value="Burol2026!">
            <input type="submit" name="loginUserBtn" value="DRRM Officer" class="w-full py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-xl text-xs font-bold cursor-pointer transition">
          </form>
          <form action="core/handleForms.php" method="POST">
            <input type="hidden" name="email" value="admin@dasma.ph">
            <input type="hidden" name="password" value="Burol2026!">
            <input type="submit" name="loginUserBtn" value="City Admin" class="w-full py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold cursor-pointer transition">
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePass() {
      const inp = document.getElementById('loginPassword');
      inp.type = inp.type === 'password' ? 'text' : 'password';
    }
  </script>
</body>
</html>