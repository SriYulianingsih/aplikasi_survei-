<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto mt-6 px-4 bg-gradient-to-br from-blue-50 via-pink-50 to-indigo-100 rounded-2xl shadow-xl py-8">
     <!-- Header + Tombol PDF -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h3 class="text-3xl font-extrabold text-indigo-700 drop-shadow">Manajemen Testimoni</h3>
            <p class="text-pink-600 text-sm mt-1">Kelola testimoni dan feedback dari pasien</p>
        </div>
        <div class="mt-2 md:mt-0">
            <a href="<?= base_url('admin/testimoni/download-pdf') ?>" 
           class="bg-gradient-to-r from-blue-500 to-pink-500 text-white px-4 py-2 rounded-xl shadow hover:from-blue-600 hover:to-pink-600 font-semibold transition">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
        </div>
    </div>
    <!-- Form Search -->
    <form action="<?= base_url('/admin/testimoni') ?>" method="get" 
          class="mb-6 flex flex-col md:flex-row items-center gap-3">
        <div class="relative w-full">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-indigo-400" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
            </svg>
            <input type="text" name="keyword" placeholder="Cari testimoni..." 
                   value="<?= esc($keyword ?? '') ?>" 
                   class="w-full border border-indigo-300 rounded-xl pl-10 pr-4 py-2 focus:ring-2 focus:ring-pink-500 focus:outline-none bg-white shadow">
        </div>
        <div class="flex gap-2">
            <button type="submit" 
                class="bg-gradient-to-r from-blue-500 to-pink-500 text-white px-4 py-2 rounded-xl shadow hover:from-blue-600 hover:to-pink-600 font-semibold transition">
                <i ></i> Cari
            </button>
            <a href="<?= base_url('/admin/testimoni') ?>" 
               class="bg-gray-500 text-white px-4 py-2 rounded-xl shadow hover:bg-gray-600 font-semibold transition">
                Reset
            </a>
        </div>
    </form>

    <!-- List Testimoni -->
    <div class="space-y-4">
        <?php if(!empty($testimoni) && is_array($testimoni)): ?>
            <?php foreach($testimoni as $t): ?>
                <div class="bg-white border border-indigo-200 rounded-xl shadow-lg p-6 transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <h4 class="text-lg font-bold text-pink-700">
                            <?= esc($t['nama'] ?: 'Anonim') ?>
                        </h4>
                        <span class="text-sm text-indigo-500 font-semibold">
                            <?= date('d M Y', strtotime($t['created_at'])) ?>
                        </span>
                    </div>

                    <!-- Deskripsi -->
                    <p class="mt-2 text-indigo-700 leading-relaxed">
                        <?= esc($t['pesan']) ?>
                    </p>

                    <!-- Aksi -->
                    <div class="mt-4 flex gap-2">
                        <a href="<?= base_url('/admin/testimoni/view/'.$t['id']) ?>" 
                           class="flex items-center gap-1 px-3 py-1.5 border border-blue-300 rounded-lg text-blue-600 hover:bg-blue-50 text-sm font-semibold shadow transition">
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                 class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Detail
                        </a>
                        <form action="<?= base_url('/admin/testimoni/delete/'.$t['id']) ?>" 
                              method="post" 
                              onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" 
                                    class="flex items-center gap-1 px-3 py-1.5 border border-red-300 rounded-lg text-red-600 hover:bg-red-50 text-sm font-semibold shadow transition">
                                <svg xmlns="http://www.w3.org/2000/svg" 
                                     class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="bg-white border border-indigo-200 rounded-xl shadow-lg p-6 text-center text-indigo-500 italic">
                Belum ada testimoni
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
