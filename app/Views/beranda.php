<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- wajib biar mobile responsive -->
  <title>Beranda - Survei Kepuasan Klinik Cipanas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    .section-card {
      background-color: #fafafaff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      height: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .section-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .section-title {
      font-weight: bold;
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
      color: #1e73be;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
    }
    .section-title i { margin-right: 8px; }

    .section-divider {
      height: 2px;
      width: 100%;
      background-color: #0d6efd;
      border-radius: 2px;
      margin: 15px 0;
    }

    .card.border-start {
      border-left-width: 5px !important;
      border-radius: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      header img {
        width: 55px; /* logo lebih kecil */
      }
      header h2 {
        font-size: 1.25rem;
      }
      header p {
        font-size: 0.9rem;
      }
      .section-card {
        padding: 15px; /* padding lebih kecil di mobile */
      }
      .section-title {
        font-size: 1rem;
      }
      .section-title i {
        margin-bottom: 4px;
      }
      .card.shadow-sm .row > div {
        margin-bottom: 1rem; /* statistik jadi stack */
      }
    }

    @media (max-width: 576px) {
      .section-title {
        justify-content: center;
        text-align: center;
      }
      .section-divider {
        margin: 10px auto;
      }
      .border-start {
        border-left: none !important;
        border-top: 4px solid #0d6efd !important; /* ganti ke top border biar rapih di layar kecil */
      }
      footer p, footer small {
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body style="background-color: #e4edf8ff;">

<!-- Header Hero -->
<header class="py-5 text-white" style="background: linear-gradient(to right, #1e73be, #2176bd);">
  <div class="container text-center">
    <img src="<?= base_url('uploads/logo_klinik.png') ?>" 
         alt="Logo Klinik Cipanas" 
         width="70" 
         style="background-color: white; border-radius: 10px; padding: 4px;">
    <h2 class="mt-3 fw-bold">Survey Kepuasan & Testimoni Pasien</h2>
    <p class="mb-0">Silahkan berikan penilaian dan testimoni anda terhadap layanan pendaftaran online di Klinik Cipanas</p>
  </div>
</header>

<!-- Flash Message -->
<div class="container mt-4">
  <?php foreach (['success', 'error', 'success_testimoni', 'error_testimoni'] as $type): ?>
    <?php if (session()->getFlashdata($type)) : ?>
      <div class="alert alert-<?= str_contains($type, 'success') ? 'success' : 'danger' ?> alert-dismissible fade show flash-message" role="alert">
        <?= session()->getFlashdata($type) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>

<!-- Statistik Penilaian -->
<div class="container mt-4 mb-5">
  <div class="card shadow-sm p-4 text-center">
    <div class="row">
      <div class="col-6 col-md-3 mb-3 mb-md-0">
        <h3 class="text-primary fw-bold mb-1"><?= $total ? round(($sangatPuas / ($total*5)) * 100) : 0 ?>%</h3>
        <div class="text-muted small">Sangat Puas</div>
      </div>
      <div class="col-6 col-md-3 mb-3 mb-md-0">
        <h3 class="text-primary fw-bold mb-1"><?= $total ? round(($puas / ($total*5)) * 100) : 0 ?>%</h3>
        <div class="text-muted small">Puas</div>
      </div>
      <div class="col-6 col-md-3">
        <h3 class="text-primary fw-bold mb-1"><?= $total ? round(($tidakPuas / ($total*5)) * 100) : 0 ?>%</h3>
        <div class="text-muted small">Tidak Puas</div>
      </div>
      <div class="col-6 col-md-3">
        <h3 class="text-primary fw-bold mb-1"><?= $total ? round(($sangatTidakPuas / ($total*5)) * 100) : 0 ?>%</h3>
        <div class="text-muted small">Sangat Tidak Puas</div>
      </div>
    </div>
  </div>
</div>

<!-- Form Survei & Testimoni -->
<div class="container mb-5">
  <div class="row g-4 align-items-stretch">
    <!-- Kolom Survei -->
    <div class="col-md-6">
      <div class="section-card h-100 d-flex flex-column">
        <div class="section-title">
          <i class="bi bi-clipboard2-check-fill"></i>Form Survei Kepuasan
        </div>
        <div class="section-divider"></div>
        <?= view('survei/survei_form') ?>
      </div>
    </div>

    <!-- Kolom Testimoni -->
    <div class="col-md-6 d-flex flex-column h-100">
      <!-- Form Testimoni -->
      <div class="section-card mb-4">
        <div class="section-title">
          <i class="bi bi-chat-left-quote-fill"></i>Form Testimoni Pasien
        </div>
        <div class="section-divider"></div>
        <?= view('testimoni_form') ?>
      </div>

      <!-- Daftar Testimoni -->
      <div class="section-card">
        <div class="section-title">
          <i class="bi bi-chat-left-dots-fill"></i>Testimoni Pasien
        </div>
        <div class="section-divider"></div>
        <?php if (!empty($testimoni)) : ?>
          <?php foreach ($testimoni as $t) : ?>
            <div class="border-start border-4 border-primary bg-white rounded shadow-sm p-3 mb-3">
              <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-4 text-primary me-2"></i>
                <h6 class="mb-0"><?= esc($t['nama']) ?: 'Anonim' ?></h6>
              </div>
              <p class="mb-2">
                <i class="bi bi-chat-dots text-success me-2"></i><?= esc($t['pesan']) ?>
              </p>
              <small class="text-muted">
                <i class="bi bi-calendar-event me-1"></i><?= date('d-m-Y', strtotime($t['created_at'])) ?>
              </small>
            </div>
          <?php endforeach; ?>
        <?php else : ?>
          <p class="text-muted">Belum ada testimoni yang ditampilkan.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  setTimeout(() => {
    const alerts = document.querySelectorAll('.flash-message');
    alerts.forEach(alert => bootstrap.Alert.getOrCreateInstance(alert).close());
  }, 5000);
</script>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4 mt-5 shadow-sm">
  <div class="container">
    <p class="mb-1">&copy; <?= date('Y') ?> Klinik Cipanas | Survei kepuasan & Testimoni pasien.</p>
    <small>Developed with <i class="bi bi-heart-fill text-danger"></i> by Mahasiswa Magang Sistem Informasi</small>
  </div>
</footer>

</body>
</html>
