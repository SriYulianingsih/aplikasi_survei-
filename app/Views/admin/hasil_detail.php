<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<?php
$labels = [
    4 => ['label' => 'Sangat Setuju', 'color' => 'bg-green-100 text-green-800'],
    3 => ['label' => 'Setuju', 'color' => 'bg-blue-100 text-blue-800'],
    2 => ['label' => 'Tidak Setuju', 'color' => 'bg-yellow-100 text-yellow-800'],
    1 => ['label' => 'Sangat Tidak Setuju', 'color' => 'bg-red-100 text-red-800'],
];

function labelJawaban($nilai, $labels) {
    return $labels[$nilai] ?? ['label' => $nilai, 'color' => 'bg-gray-100 text-gray-800'];
}
?>

<div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-100">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Detail Hasil Survei</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Nama -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Nama</span>
            <span class="text-lg font-semibold text-gray-800"><?= esc($survei['nama']) ?></span>
        </div>

        <!-- Email -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Email</span>
            <span class="text-lg font-semibold text-gray-800"><?= esc($survei['email']) ?></span>
        </div>

        <!-- Pertanyaan 1 -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Pertanyaan 1</span>
            <?php $jawaban = labelJawaban($survei['pertanyaan1'], $labels); ?>
            <span class="px-3 py-1 mt-1 text-sm font-medium rounded-full <?= $jawaban['color'] ?>">
                <?= $jawaban['label'] ?>
            </span>
        </div>

        <!-- Pertanyaan 2 -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Pertanyaan 2</span>
            <?php $jawaban = labelJawaban($survei['pertanyaan2'], $labels); ?>
            <span class="px-3 py-1 mt-1 text-sm font-medium rounded-full <?= $jawaban['color'] ?>">
                <?= $jawaban['label'] ?>
            </span>
        </div>

        <!-- Pertanyaan 3 -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Pertanyaan 3</span>
            <?php $jawaban = labelJawaban($survei['pertanyaan3'], $labels); ?>
            <span class="px-3 py-1 mt-1 text-sm font-medium rounded-full <?= $jawaban['color'] ?>">
                <?= $jawaban['label'] ?>
            </span>
        </div>

        <!-- Pertanyaan 4 -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Pertanyaan 4</span>
            <?php $jawaban = labelJawaban($survei['pertanyaan4'], $labels); ?>
            <span class="px-3 py-1 mt-1 text-sm font-medium rounded-full <?= $jawaban['color'] ?>">
                <?= $jawaban['label'] ?>
            </span>
        </div>

        <!-- Tanggal Submit -->
        <div class="flex flex-col">
            <span class="text-sm text-gray-500">Tanggal Submit</span>
            <span class="text-lg font-semibold text-gray-800">
                <?= date('d M Y H:i', strtotime($survei['created_at'])) ?>
            </span>
        </div>
    </div>

    <div class="mt-8">
        <a href="<?= base_url('admin/survei') ?>" 
           class="inline-flex items-center px-5 py-2.5 bg-gray-700 text-white text-sm font-medium rounded-xl shadow hover:bg-gray-800 transition">
            ← Kembali
        </a>
    </div>
</div>

<?= $this->endSection() ?>
