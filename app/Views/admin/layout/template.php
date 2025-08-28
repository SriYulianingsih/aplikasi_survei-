<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'Dashboard Admin || Klinik Cipanas' ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-800">

  <div class="flex h-screen">

    <!-- Sidebar -->
    <aside id="sidebar" 
           class="fixed lg:static inset-y-0 left-0 w-64 transform -translate-x-full lg:translate-x-0 
                  transition-transform duration-300 ease-in-out z-40 bg-gray-800 text-white shadow-lg">
      <?= $this->include('admin/layout/sidebar') ?>
    </aside>

    <!-- Overlay (muncul hanya di mobile pas sidebar terbuka) -->
    <div id="overlay" 
         class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden">
    </div>

    <!-- Konten utama -->
    <div class="flex-1 flex flex-col">
      
      <!-- Navbar / Topbar -->
      <header class="flex items-center justify-between bg-white border-b px-4 py-3 shadow-sm lg:hidden">
        <!-- Hamburger -->
        <button id="hamburger" class="text-gray-700 focus:outline-none">
          <i class="fas fa-bars text-2xl"></i>
        </button>
        <h1 class="text-lg font-bold">Dashboard</h1>
      </header>

      <!-- Content -->
      <main class="flex-1 overflow-y-auto p-6">
        <?= $this->renderSection('content') ?>
      </main>

      <!-- Footer -->
      <footer class="bg-white shadow-inner py-3 text-center text-sm text-gray-600">
        <?= $this->include('admin/layout/footer') ?>
      </footer>
    </div>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const hamburger = document.getElementById('hamburger');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
      sidebar.classList.toggle('-translate-x-full');
      overlay.classList.toggle('hidden');
    }

    hamburger?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);
  </script>
</body>
</html>
