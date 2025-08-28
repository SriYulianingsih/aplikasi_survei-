<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="bg-gradient-to-br from-blue-50 via-pink-50 to-indigo-100 rounded-2xl shadow-xl p-6">
    <!-- Header -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-indigo-700 drop-shadow">Daftar Hasil Survey</h2>
            <p class="text-pink-600 text-sm mt-1">Kelola dan analisis hasil survey kepuasan pasien</p>
        </div>
        <!-- Tombol Download PDF -->
        <a href="<?= base_url('admin/survei/download-pdf') ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-pink-500 to-blue-500 text-white hover:from-pink-600 hover:to-blue-600 transition text-sm font-semibold shadow-lg">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </div>

    <!-- Search -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <form action="<?= base_url('admin/survei') ?>" method="get" class="relative w-full md:w-1/2 flex items-center">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-indigo-400">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" 
                   name="keyword" 
                   value="<?= esc($keyword ?? '') ?>" 
                   placeholder="Cari survey atau departemen..." 
                   class="w-full pl-10 pr-4 py-2 border border-indigo-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:outline-none text-sm bg-white shadow">
            <button type="submit" class="ml-2 px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-pink-500 text-white font-semibold shadow hover:from-blue-500 hover:to-pink-500 transition">
                <i></i> Cari
            </button>
                <a href="<?= base_url('admin/survei') ?>" class="ml-2 px-4 py-2 rounded-xl bg-gradient-to-r from-gray-300 to-gray-400 text-gray-800 font-semibold shadow hover:from-gray-400 hover:to-gray-500 transition text-center" style="text-decoration:none;">
                    Reset
                </a>
        </form>
    </div>

    <!-- Table -->
    <div class="border border-indigo-200 rounded-xl shadow-lg overflow-x-auto">
        <table class="w-full text-sm table-auto">
            <thead>
                <tr class="bg-gradient-to-r from-blue-100 to-pink-100 text-indigo-700 text-left">
                    <th class="px-4 py-3 font-bold w-12">No</th>
                    <th class="px-4 py-3 font-bold w-40">Nama</th>
                    <th class="px-4 py-3 font-bold w-52">Email</th>
                    <th class="px-4 py-3 font-bold">Pertanyaan 1</th>
                    <th class="px-4 py-3 font-bold">Pertanyaan 2</th>
                    <th class="px-4 py-3 font-bold">Pertanyaan 3</th>
                    <th class="px-4 py-3 font-bold">Pertanyaan 4</th>
                    <th class="px-4 py-3 font-bold w-40">Tanggal</th>
                    <th class="px-4 py-3 text-center font-bold w-24">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50">
                <?php if (!empty($survei)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($survei as $row): ?>
                        <tr class="odd:bg-white even:bg-indigo-50 hover:bg-pink-100 transition">
                            <td class="px-4 py-3 text-indigo-700 font-bold"><?= $no++ ?></td>
                            <td class="px-4 py-3 font-semibold text-pink-700 break-words"><?= esc($row['nama']) ?></td>
                            <td class="px-4 py-3 text-indigo-600 break-words"><?= esc($row['email']) ?></td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    <?php if(strtolower($row['pertanyaan1'])=='puas') echo 'bg-green-100 text-green-700';
                                    elseif(strtolower($row['pertanyaan1'])=='tidak puas') echo 'bg-red-100 text-red-700';
                                    elseif(strtolower($row['pertanyaan1'])=='cukup') echo 'bg-yellow-100 text-yellow-700';
                                    else echo 'bg-gray-100 text-gray-600'; ?>">
                                    <?= esc($row['pertanyaan1']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    <?php if(strtolower($row['pertanyaan2'])=='puas') echo 'bg-green-100 text-green-700';
                                    elseif(strtolower($row['pertanyaan2'])=='tidak puas') echo 'bg-red-100 text-red-700';
                                    elseif(strtolower($row['pertanyaan2'])=='cukup') echo 'bg-yellow-100 text-yellow-700';
                                    else echo 'bg-gray-100 text-gray-600'; ?>">
                                    <?= esc($row['pertanyaan2']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    <?php if(strtolower($row['pertanyaan3'])=='puas') echo 'bg-green-100 text-green-700';
                                    elseif(strtolower($row['pertanyaan3'])=='tidak puas') echo 'bg-red-100 text-red-700';
                                    elseif(strtolower($row['pertanyaan3'])=='cukup') echo 'bg-yellow-100 text-yellow-700';
                                    else echo 'bg-gray-100 text-gray-600'; ?>">
                                    <?= esc($row['pertanyaan3']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    <?php if(strtolower($row['pertanyaan4'])=='puas') echo 'bg-green-100 text-green-700';
                                    elseif(strtolower($row['pertanyaan4'])=='tidak puas') echo 'bg-red-100 text-red-700';
                                    elseif(strtolower($row['pertanyaan4'])=='cukup') echo 'bg-yellow-100 text-yellow-700';
                                    else echo 'bg-gray-100 text-gray-600'; ?>">
                                    <?= esc($row['pertanyaan4']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-indigo-500 font-semibold"><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                            <td class="px-4 py-3 flex items-center justify-center gap-2">
                                <!-- Tombol Lihat -->
                                <a href="<?= base_url('admin/survei/show/'.$row['id']) ?>" 
                                   class="p-2 rounded-full bg-blue-100 text-blue-600 hover:bg-blue-200 transition shadow"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Tombol Hapus -->
                                <form action="<?= base_url('admin/survei/delete/'.$row['id']) ?>" method="post" 
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" 
                                            class="p-2 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition shadow"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="px-6 py-6 text-center text-gray-500 italic">
                            Belum ada data survei.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
