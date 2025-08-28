<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-1">Kelola Admin</h2>
    <p class="text-gray-500 mb-6">Kelola profil dan pengaturan akun administrator</p>

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-4">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="adminTab">
            <li class="me-2">
                <button class="inline-flex items-center gap-1 p-4 text-red-600 border-b-2 border-red-600 rounded-t-lg active" data-tab="profil">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </button>
            </li>
            <li class="me-2">
                <button class="inline-flex items-center gap-1 p-4 border-b-2 border-transparent hover:text-red-600 hover:border-red-600 rounded-t-lg" data-tab="password">
                    <i class="bi bi-lock"></i> Ubah Password
                </button>
            </li>
            <li class="me-2">
                <button class="inline-flex items-center gap-1 p-4 border-b-2 border-transparent hover:text-red-600 hover:border-red-600 rounded-t-lg" data-tab="log">
                    <i class="bi bi-list-check"></i> Log Aktivitas
                </button>
            </li>
            <li class="me-2">
                <button class="inline-flex items-center gap-1 p-4 border-b-2 border-transparent hover:text-red-600 hover:border-red-600 rounded-t-lg" data-tab="crud">
                    <i class="bi bi-people"></i> Manajemen Admin
                </button>
            </li>
        </ul>
    </div>

    <div id="tabContent">
        <!-- PROFIL -->
        <div id="profil" class="tab-pane">
            <?php if(session()->getFlashdata('success_profile')): ?>
                <div class="p-3 mb-4 text-green-800 rounded-lg bg-green-100 flex items-center gap-2">
                    <i class="fa fa-user"></i> <?= session()->getFlashdata('success_profile') ?>
                </div>
            <?php endif; ?>

            <div class="grid md:grid-cols-3 gap-4">
    <!-- Card Profil -->
    <div class="bg-white shadow rounded-xl p-6 text-center border border-gray-100">
        <!-- Avatar dengan Icon -->
<div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-r from-red-400 to-red-600 
            flex items-center justify-center text-white shadow-lg ring-4 ring-red-100">
    <i class="fa-solid fa-user text-4xl drop-shadow-md"></i>
</div>

        <!-- Nama & Username -->
        <h5 class="mt-4 font-semibold text-lg text-gray-800">
            <?= esc($admin['nama'] ?? '-') ?>
        </h5>
        <p class="text-gray-500"><?= esc($admin['username'] ?? '-') ?></p>

        <!-- Tanggal Join -->
        <?php if(isset($admin['created_at'])): ?>
            <p class="text-gray-400 text-sm mt-2">
                Bergabung sejak <?= date('d F Y', strtotime($admin['created_at'])) ?>
            </p>
        <?php endif; ?>
    </div>

    <!-- Form Profil -->
    <div class="bg-white shadow rounded-xl p-6 md:col-span-2 border border-gray-100">
        <h5 class="font-semibold mb-4 flex items-center gap-2 text-gray-700">
            <i class="bi bi-pencil-square text-red-600"></i> Informasi Profil
        </h5>

        <form action="<?= site_url('admin/kelola-admin/update-profile') ?>" 
              method="post" class="space-y-4">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-600">Nama Lengkap</label>
                <input type="text" name="nama" 
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" 
                       value="<?= esc($admin['nama'] ?? '') ?>" required>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-600">Username</label>
                <input type="text" name="username" 
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" 
                       value="<?= esc($admin['username'] ?? '') ?>" required>
            </div>
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow-md transition">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

        </div>

        <!-- PASSWORD -->
        <div id="password" class="tab-pane hidden">
            <?php if(session()->getFlashdata('error_password')): ?>
                <div class="p-3 mb-4 text-red-800 rounded-lg bg-red-100 flex items-center gap-2">
                    <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error_password') ?>
                </div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('success_password')): ?>
                <div class="p-3 mb-4 text-green-800 rounded-lg bg-green-100 flex items-center gap-2">
                    <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success_password') ?>
                </div>
            <?php endif; ?>

            <div class="bg-white shadow rounded-xl p-6 border border-gray-100">
                <h5 class="font-semibold mb-4 flex items-center gap-2"><i class="bi bi-key"></i> Ubah Password</h5>
                <form action="<?= site_url('admin/kelola-admin/update-password') ?>" method="post" class="space-y-4">
                    <div class="relative">
    <label class="block mb-1 text-sm font-medium">Password Lama</label>
    <input type="password" name="old_password" class="w-full border rounded-lg p-2 pr-10" required>
    <i class="fa-solid fa-eye absolute right-3 top-9 cursor-pointer toggle-eye"></i>
</div>

<div class="relative">
    <label class="block mb-1 text-sm font-medium">Password Baru</label>
    <input type="password" name="new_password" class="w-full border rounded-lg p-2 pr-10" required>
    <i class="fa-solid fa-eye absolute right-3 top-9 cursor-pointer toggle-eye"></i>
</div>

<div class="relative">
    <label class="block mb-1 text-sm font-medium">Konfirmasi Password Baru</label>
    <input type="password" name="confirm_password" class="w-full border rounded-lg p-2 pr-10" required>
    <i class="fa-solid fa-eye absolute right-3 top-9 cursor-pointer toggle-eye"></i>
</div>

                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow">
                        <i class="bi bi-arrow-repeat"></i> Ubah Password
                    </button>
                </form>
            </div>
        </div>

        <!-- LOG AKTIVITAS -->
        <div id="log" class="tab-pane hidden">
            <div class="bg-gradient-to-br from-gray-50 to-white shadow-xl rounded-xl p-6 border border-gray-100">
                <h5 class="font-semibold mb-4 flex items-center gap-2"><i class="bi bi-clock-history"></i> Log Aktivitas</h5>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gradient-to-r from-red-500 to-red-600 text-white uppercase text-xs">
                            <tr>
                                <th class="px-4 py-2">No</th>
                                <th class="px-4 py-2">Aktivitas</th>
                                <th class="px-4 py-2">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($logs) && count($logs) > 0): ?>
                                <?php foreach($logs as $i => $log): ?>
                                    <tr class="hover:bg-gray-50 border-b">
                                        <td class="px-4 py-2"><?= $i+1 ?></td>
                                        <td class="px-4 py-2"><?= esc($log['aktivitas']) ?></td>
                                        <td class="px-4 py-2"><?= date('d-m-Y H:i:s', strtotime($log['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-gray-500">Belum ada aktivitas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- CRUD ADMIN -->
        <div id="crud" class="tab-pane hidden">
            <div class="bg-gradient-to-br from-gray-50 to-white shadow-xl rounded-xl p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h5 class="font-semibold flex items-center gap-2"><i class="bi bi-person-lines-fill"></i> Manajemen Admin</h5>
                    <button onclick="openModal('modalCreate')" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow">
                        <i class="bi bi-plus-circle"></i> Tambah Admin
                    </button>
                </div>

                <?php if(session()->getFlashdata('success_crud')): ?>
                    <div class="p-3 mb-4 text-green-800 rounded-lg bg-green-100 flex items-center gap-2">
                        <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success_crud') ?>
                    </div>
                <?php endif; ?>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gradient-to-r from-red-500 to-red-600 text-white uppercase text-xs">
                            <tr>
                                <th class="px-4 py-2">No</th>
                                <th class="px-4 py-2">Nama</th>
                                <th class="px-4 py-2">Username</th>
                                <th class="px-4 py-2">Dibuat</th>
                                <th class="px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($allAdmins) && count($allAdmins) > 0): ?>
                                <?php foreach($allAdmins as $i => $a): ?>
                                    <tr class="hover:bg-gray-50 border-b">
                                        <td class="px-4 py-2"><?= $i+1 ?></td>
                                        <td class="px-4 py-2"><?= esc($a['nama']) ?></td>
                                        <td class="px-4 py-2"><?= esc($a['username']) ?></td>
                                        <td class="px-4 py-2"><?= date('d-m-Y', strtotime($a['created_at'])) ?></td>
                                        <td class="px-4 py-2 flex gap-2">
                                            <button onclick="openEditModal(<?= $a['id'] ?>,'<?= esc($a['nama']) ?>','<?= esc($a['username']) ?>')" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <form action="<?= site_url('admin/kelola-admin/delete/'.$a['id']) ?>" method="post" onsubmit="return confirm('Yakin hapus admin ini?')">
                                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data admin.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL CREATE -->
        <div id="modalCreate" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-2xl border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2"><i class="bi bi-plus-circle"></i> Tambah Admin</h3>
                <form action="<?= site_url('admin/kelola-admin/create') ?>" method="post" class="space-y-3">
                    <div>
                        <label class="block text-sm">Nama</label>
                        <input type="text" name="nama" required class="w-full border rounded-lg p-2">
                    </div>
                    <div>
                        <label class="block text-sm">Username</label>
                        <input type="text" name="username" required class="w-full border rounded-lg p-2">
                    </div>
                    <div class="relative">
                        <label class="block text-sm">Password</label>
                        <input type="password" name="password" required class="w-full border rounded-lg p-2 pr-10">
                        <i class="bi bi-eye absolute right-3 top-9 cursor-pointer toggle-eye"></i>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal('modalCreate')" class="inline-flex items-center gap-1 px-3 py-2 bg-gray-300 rounded">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 bg-red-600 text-white rounded">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT -->
        <div id="modalEdit" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-2xl border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2"><i class="bi bi-pencil-square"></i> Edit Admin</h3>
                <form id="formEdit" method="post" class="space-y-3">
                    <div>
                        <label class="block text-sm">Nama</label>
                        <input type="text" id="editNama" name="nama" required class="w-full border rounded-lg p-2">
                    </div>
                    <div>
                        <label class="block text-sm">Username</label>
                        <input type="text" id="editUsername" name="username" required class="w-full border rounded-lg p-2">
                    </div>
                    <div class="relative">
                        <label class="block text-sm">Password (opsional)</label>
                        <input type="password" name="password" class="w-full border rounded-lg p-2 pr-10">
                        <i class="bi bi-eye absolute right-3 top-9 cursor-pointer toggle-eye"></i>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal('modalEdit')" class="inline-flex items-center gap-1 px-3 py-2 bg-gray-300 rounded">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-600 text-white rounded">
                            <i class="bi bi-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.querySelectorAll('.toggle-eye').forEach(icon => {
    icon.addEventListener('click', () => {
        const input = icon.parentNode.querySelector('input');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
});


</script>


<?= $this->endSection() ?>
