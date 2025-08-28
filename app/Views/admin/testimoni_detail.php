<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto mt-10 px-4">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Detail Testimoni</h3>

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 transition hover:shadow-xl">
        <!-- Nama -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-500">Nama</label>
            <p class="mt-2 text-lg font-semibold text-gray-900">
                <?= esc($testimoni['nama'] ?: 'Anonim') ?>
            </p>
        </div>

        <!-- Pesan -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-500">Pesan</label>
            <p class="mt-2 text-gray-700 leading-relaxed">
                <?= esc($testimoni['pesan']) ?>
            </p>
        </div>

        <!-- Tanggal -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-500">Tanggal</label>
            <p class="mt-2 text-gray-800">
                <?= date('d M Y, H:i', strtotime($testimoni['created_at'])) ?>
            </p>
        </div>

        <!-- Aksi -->
        <div class="flex flex-wrap gap-3 pt-4 border-t">
            <a href="<?= base_url('/admin/testimoni') ?>" 
               class="inline-flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-xl shadow transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <form action="<?= base_url('/admin/testimoni/delete/'.$testimoni['id']) ?>" method="post" 
                  onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                <?= csrf_field() ?>
                <button type="submit" 
                        class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-xl shadow transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
