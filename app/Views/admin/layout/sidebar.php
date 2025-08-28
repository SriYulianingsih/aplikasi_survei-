<!-- Sidebar -->
<div class="flex flex-col h-screen w-64 bg-gradient-to-b from-pink-100 via-blue-100 to-purple-200 shadow-2xl">

  <!-- Brand Logo -->
  <a href="#" class="flex items-center px-4 py-4 transition-transform duration-300 hover:scale-105 hover:shadow-xl cursor-pointer">
    <img src="<?= base_url('uploads/logo_klinik.png') ?>" 
         alt="Logo Klinik" 
         class="h-10 w-auto mr-3">
    <div>
      <span class="block text-lg font-bold bg-gradient-to-r from-pink-500 to-blue-600 bg-clip-text text-transparent">
        HealthSurvey
      </span>
      <span class="block text-sm text-gray-500">Admin Dashboard</span>
    </div>
  </a>

  <!-- Profile Card -->
  <div class="mx-4 my-3 p-4 bg-gradient-to-r from-pink-500 to-purple-500 rounded-2xl text-white shadow-md flex items-center justify-between transition-transform duration-300 hover:scale-105 hover:shadow-xl cursor-pointer">
    <div class="flex items-center">
      <div class="h-10 w-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
        <i class="fas fa-user text-xl"></i>
      </div>
      <div>
        <p class="font-semibold">
          <?= esc(session()->get('admin_username') ?? 'Administrator') ?>
        </p>
        <p class="text-sm opacity-80">Administrator</p>
      </div>
    </div>
    <div class="relative">
      <i class="fas fa-bell text-lg"></i>
      <span class="absolute -top-2 -right-2 bg-red-500 text-xs rounded-full px-1.5">5</span>
    </div>
  </div>

  <!-- Menu -->
  <nav class="flex-1 px-4 py-2 overflow-y-auto">
    <h2 class="text-xs text-gray-400 uppercase tracking-wider mb-3">Menu Utama</h2>
  <ul class="space-y-2">
      <?php 
        $uri = service('uri');
        $segment = $uri->getSegment(2); // ambil segment ke-2 misal /admin/statistik
      ?>

      <!-- Statistik Survey -->
      <li>
  <a href="<?= base_url('admin/statistik') ?>" 
     class="flex items-center px-4 py-2 rounded-xl transition menu-link duration-300 hover:scale-105 hover:shadow-lg cursor-pointer 
     <?= $segment === 'statistik' ? 'bg-gradient-to-r from-red-500 to-blue-500 text-white shadow-md' : 'text-gray-700 hover:bg-gray-200' ?>">
          <i class="fas fa-chart-line mr-3 w-5"></i>
          <span>Statistik Survey</span>
        </a>
      </li>

      <!-- Daftar Hasil Survey -->
      <li>
  <a href="<?= base_url('admin/hasil') ?>" 
     class="flex items-center px-4 py-2 rounded-xl transition menu-link duration-300 hover:scale-105 hover:shadow-lg cursor-pointer 
     <?= $segment === 'hasil' ? 'bg-gradient-to-r from-red-500 to-blue-500 text-white shadow-md' : 'text-gray-700 hover:bg-gray-200' ?>">
          <i class="fas fa-poll mr-3 w-5"></i>
          <span>Daftar Hasil Survey</span>
        </a>
      </li>

      <!-- Daftar Testimoni -->
      <li>
  <a href="<?= base_url('admin/testimoni') ?>" 
     class="flex items-center px-4 py-2 rounded-xl transition menu-link duration-300 hover:scale-105 hover:shadow-lg cursor-pointer 
     <?= $segment === 'testimoni' ? 'bg-gradient-to-r from-red-500 to-blue-500 text-white shadow-md' : 'text-gray-700 hover:bg-gray-200' ?>">
          <i class="fas fa-comments mr-3 w-5"></i>
          <span>Daftar Testimoni</span>
        </a>
      </li>

      <!-- Kelola Admin -->
      <li>
  <a href="<?= base_url('admin/kelola-admin') ?>" 
     class="flex items-center px-4 py-2 rounded-xl transition menu-link duration-300 hover:scale-105 hover:shadow-lg cursor-pointer 
     <?= $segment === 'kelola-admin' ? 'bg-gradient-to-r from-red-500 to-blue-500 text-white shadow-md' : 'text-gray-700 hover:bg-gray-200' ?>">
          <i class="fas fa-user-cog mr-3 w-5"></i>
          <span>Kelola Admin</span>
        </a>
      </li>

  <!-- Logout dipindahkan ke bawah -->

    </ul>
  </nav>

  <!-- Tombol Keluar di paling bawah -->
  <div class="mt-auto px-4 py-4">
  <a href="<?= base_url('/admin/logout') ?>" 
     class="flex items-center justify-center px-4 py-2 rounded-xl border border-red-500 text-red-500 hover:bg-red-500 hover:text-white transition w-full shadow-lg duration-300 hover:scale-105 hover:shadow-xl cursor-pointer">
      <i class="fas fa-sign-out-alt mr-3 w-5"></i>
      <span>Keluar</span>
    </a>
  </div>
  <!-- Footer -->
  <div class="px-4 py-3 text-xs text-gray-500 text-center border-t">
    v2.0.1 • Klinik Cipanas
  </div>
</div>
