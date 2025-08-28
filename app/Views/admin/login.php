<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-red-600 to-blue-600">

  <div class="w-full max-w-md">
    <!-- Card Utama -->
    <div class="bg-white border border-gray-200 rounded-lg shadow p-6 text-center space-y-6">
      
      <!-- Logo / Judul -->
      <div>
        <div class="w-14 h-14 mx-auto flex items-center justify-center rounded-xl bg-gradient-to-r from-purple-500 to-blue-500 shadow-md">
          <i class="fa-solid fa-heart text-white text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mt-4">HealthSurvey Admin</h1>
        <p class="text-sm text-gray-500">Masuk ke dashboard administrasi<br>Klinik Cipanas</p>
      </div>

      <!-- Alert Error -->
      <?php if(session()->getFlashdata('error')): ?>
        <div class="p-3 text-sm text-red-700 bg-red-100 border border-red-200 rounded-lg text-left">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <!-- Form -->
      <form action="<?= base_url('admin/login') ?>" method="post" class="space-y-4 text-left">
        <div>
          <label class="block text-sm font-medium text-gray-700">Username</label>
          <div class="relative">
            <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="username" placeholder="Masukkan username"
              class="mt-1 block w-full pl-10 rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-3 py-2" required>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <div class="relative">
            <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="password" name="password" id="password"
              placeholder="Masukkan password"
              class="mt-1 block w-full pl-10 rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-3 py-2" required>
            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>
        <button type="submit"
  class="w-full py-2 rounded-lg bg-gradient-to-r from-red-600 to-blue-600 text-white font-semibold shadow hover:opacity-90 transition">
  <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk
</button>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="absolute bottom-4 text-center text-xs text-white/80">
    © 2025 HealthSurvey. Sistem Survey Kepuasan Pasien.
  </footer>

  <script>
    function togglePassword() {
      const input = document.getElementById("password");
      input.type = input.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>
