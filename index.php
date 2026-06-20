<?php 
include 'config/database.php';
include 'includes/header.php';

// Mengambil data lapangan langsung dari database db_futsal Anda
$result = $conn->query("SELECT * FROM lapangan");

// Mengambil statistik untuk widget ringkasan
$total_lapangan = $result ? $result->num_rows : 0;
?>

<div class="container py-5 font-jakarta">

    <div class="hero-sports-frame position-relative overflow-hidden rounded-4 mb-5 border border-white border-opacity-10 shadow-lg">
        <div class="hero-curtain-shadow position-absolute top-0 start-0 w-100 h-100"></div>
        <div class="hero-court-grid position-absolute top-0 start-0 w-100 h-100"></div>
        
        <div class="position-relative z-content p-4 p-md-5 my-md-3 container-fluid text-center text-md-start">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="badge-sports-tag mb-3 text-uppercase tracking-wider px-3 py-2 d-inline-flex align-items-center gap-2">
                        <span class="sports-pulse-dot"></span> <i class="bi bi-patch-check-fill text-volt-highlight"></i> Infrastruktur Lapangan Pro-Tier
                    </div>
                    <h1 class="display-4 fw-extrabold text-white lh-sm mb-3 text-uppercase tracking-tight">
                        DIRANCANG UNTUK PERFORMA.<br><span class="text-volt-highlight">DIBANGUN UNTUK KOMPETISI.</span>
                    </h1>
                    <p class="fs-6 text-slate-custom mb-4 col-lg-11 fw-normal text-start">
                        Rasakan pengalaman bertanding di arena futsal & minisoccer berstandar internasional. Dilengkapi rumput sintetis monofilamen bersertifikasi, sistem pencahayaan merata tanpa silau, dan manajemen pemesanan instan.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-md-start">
                        <a href="#arenas" class="btn btn-sports-prime px-4 py-3 text-uppercase fw-bold">
                            Amankan Slot Tanding <i class="bi bi-calendar-check ms-2"></i>
                        </a>
                        <button class="btn btn-sports-outline px-4 py-3 text-uppercase fw-bold" data-bs-toggle="modal" data-bs-target="#calculatorModal">
                            Kalkulator Estimasi <i class="bi bi-calculator ms-2"></i>
                        </button>
                    </div>
                </div>
                
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="d-flex flex-column gap-3 ps-4">
                        <div class="specs-editorial-card">
                            <div class="specs-num-badge"><i class="bi bi-lightbox"></i></div>
                            <div>
                                <h6 class="text-white mb-1 fw-bold text-uppercase tracking-wide">Pencahayaan Profesional</h6>
                                <p class="m-0 text-slate-custom small">Distribusi cahaya merata hingga 1200 Lumens untuk visibilitas malam hari yang sempurna tanpa efek silau.</p>
                            </div>
                        </div>
                        <div class="specs-editorial-card">
                            <div class="specs-num-badge"><i class="bi bi-shield-fill-check"></i></div>
                            <div>
                                <h6 class="text-white mb-1 fw-bold text-uppercase tracking-wide">Peredam Benturan Elite</h6>
                                <p class="m-0 text-slate-custom small">Sistem lantai interlock presisi tinggi dan lapisan turf tebal untuk proteksi maksimal pada engkel kaki pemain.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5 align-items-center">
        <div class="col-md-7 text-center text-md-start">
            <span class="d-block text-uppercase text-volt-highlight tracking-widest fw-bold mb-1 small font-monospace">Daftar Stadion</span>
            <h2 class="fw-extrabold text-uppercase text-white mb-0 tracking-tight">ARENA KOMPETISI KAMI</h2>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex bg-sports-dark-box p-1.5 rounded-3 border border-white border-opacity-5">
                <button class="btn btn-filter-sports active px-3 py-2 small fw-bold" onclick="filterLapangan('all')">Semua</button>
                <button class="btn btn-filter-sports px-3 py-2 small fw-bold" onclick="filterLapangan('vinyil')">Vinyl / Interlock</button>
                <button class="btn btn-filter-sports px-3 py-2 small fw-bold" onclick="filterLapangan('sintetis')">Rumput Sintetis</button>
            </div>
        </div>
    </div>

    <div id="arenas" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
        <?php if($total_lapangan > 0): ?>
            <?php while($lapangan = $result->fetch_assoc()): 
                $jenis_clean = strtolower($lapangan['jenis_lapangan']);
                $is_turf = (strpos($jenis_clean, 'sintetis') !== false || strpos($jenis_clean, 'turf') !== false);
                $filter_category = $is_turf ? 'sintetis' : 'vinyil';
                
                // --- KODE PEMBARUAN GAMBAR DINAMIS (LOKAL) ---
                // Memeriksa database kolom 'foto', jika ada file fisik di assets/images/ maka pakai itu.
                if (!empty($lapangan['foto']) && file_exists("assets/uploads/" . $lapangan['foto'])) {
                    $img_url = "assets/uploads/" . $lapangan['foto'];
                } else {
                    // Fallback gambar jika folder kosong / nama file di database tidak sinkron
                    $img_url = "assets/uploads/Lapangan1.png"; 
                }

                if (!empty($lapangan['foto']) && file_exists("assets/uploads/" . $lapangan['foto'])) {
                    $img_url = "assets/uploads/" . $lapangan['foto'];
                } else {
                    // Fallback gambar jika folder kosong / nama file di database tidak sinkron
                    $img_url = "assets/uploads/Lapangan2.png"; 
                }
                
                $status_clean = strtolower($lapangan['status_lapangan']);
                $is_available = ($status_clean == 'tersedia');
            ?>
            <div class="col pitch-card-item" data-category="<?= $filter_category; ?>">
                <div class="card card-sports-pitch h-100 overflow-hidden border-0 position-relative">
                    
                    <div class="position-absolute top-0 end-0 m-3 z-content">
                        <span class="pitch-status-indicator <?= $is_available ? 'status-ready' : 'status-booked'; ?>">
                            <i class="bi <?= $is_available ? 'bi-check-circle-fill' : 'bi-dash-circle-fill'; ?> me-1"></i>
                            <?= $is_available ? 'Tersedia' : 'Penuh'; ?>
                        </span>
                    </div>

                    <div class="pitch-media-container position-relative overflow-hidden">
                        <img src="<?= $img_url; ?>" class="img-fluid pitch-hero-img" alt="<?= htmlspecialchars($lapangan['nama_lapangan']); ?>">
                        <div class="pitch-shadow-overlay position-absolute bottom-0 start-0 w-100 h-100"></div>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="pitch-id-tag">
                                <i class="bi bi-dribbble text-volt-highlight me-1"></i> ARENA PITCH #<?= sprintf("%02d", $lapangan['id_lapangan']); ?>
                            </span>
                            <span class="text-slate-custom small font-monospace"><i class="bi bi-people-fill me-1"></i> 5v5 / 6v6</span>
                        </div>
                        
                        <h4 class="pitch-title mb-4"><?= htmlspecialchars($lapangan['nama_lapangan']); ?></h4>
                        
                        <div class="pitch-specs-row">
                            <span class="label"><i class="bi bi-layers-half me-1"></i> Jenis Lantai</span>
                            <span class="val fw-bold"><?= htmlspecialchars($lapangan['jenis_lapangan']); ?></span>
                        </div>

                        <div class="pitch-specs-row mb-2 border-0">
                            <span class="label"><i class="bi bi-tags-fill me-1"></i> Tarif Sewa</span>
                            <span class="val price-highlight font-monospace text-volt-highlight">
                                Rp <?= number_format($lapangan['harga_sewa'], 0, ',', '.'); ?><span class="fs-7 text-white-50 fw-normal">/jam</span>
                            </span>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-0 p-4 pt-0">
                        <?php if($is_available): ?>
                            <a href="booking.php?id_lapangan=<?= $lapangan['id_lapangan']; ?>" class="btn btn-pitch-book w-100 py-3 text-uppercase d-flex align-items-center justify-content-center gap-2">
                                <span>Pilih Slot Waktu</span> <i class="bi bi-chevron-right small"></i>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-pitch-locked w-100 py-3 text-uppercase" disabled>
                                <i class="bi bi-lock-fill me-1"></i> Blokir Terisi
                            </button>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-exclamation-triangle text-slate-custom display-4 mb-3"></i>
                <h5 class="text-white">Belum Ada Data Lapangan Terdaftar</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="calculatorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-sports-dark border border-white border-opacity-10 rounded-4">
            <div class="modal-header border-bottom border-white border-opacity-5 p-4">
                <h5 class="modal-title text-white fw-extrabold text-uppercase"><i class="bi bi-calculator-fill text-volt-highlight me-2"></i>Simulasi Biaya</h5>
                <button type="text" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label text-slate-custom small text-uppercase fw-bold">Pilih Lapangan</label>
                    <select id="calcLapangan" class="form-select sports-input">
                        <?php 
                        if($total_lapangan > 0) {
                            $result->data_seek(0);
                            while($lap = $result->fetch_assoc()) {
                                echo "<option value='". htmlspecialchars($lap['harga_sewa']) ."'>". htmlspecialchars($lap['nama_lapangan']) ." (Rp ". number_format($lap['harga_sewa'], 0, ',', '.') ."/jam)</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label text-slate-custom small text-uppercase fw-bold">Durasi Main (Jam)</label>
                    <input type="number" id="calcDurasi" class="form-control sports-input" value="1" min="1" max="10">
                </div>
                <hr class="border-white border-opacity-10 my-4">
                <div class="d-flex align-items-center justify-content-between bg-sports-dark-box p-3 rounded-3 border border-white border-opacity-5">
                    <span class="text-white small fw-bold text-uppercase">Total Estimasi</span>
                    <span id="calcTotal" class="text-volt-highlight fw-extrabold fs-4 font-monospace">Rp 0</span>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-secondary text-uppercase small fw-bold px-4 py-2.5 rounded-2" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-extrabold { font-weight: 800; }
    .text-slate-custom { color: #8e9cae; }
    .z-content { z-index: 5; }
    .fs-7 { font-size: 0.8rem; }
    .p-1\.5 { padding: 0.35rem; }

    /* Hero Unit Frame */
    .hero-sports-frame {
        background: #090d16 url('https://images.unsplash.com/photo-1518063319789-7217e6706b04?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
        min-height: 440px;
    }
    .hero-curtain-shadow {
        background: linear-gradient(90deg, #070a12 35%, rgba(7, 10, 18, 0.88) 65%, rgba(7, 10, 18, 0.4) 100%);
    }
    .hero-court-grid {
        background-image: linear-gradient(rgba(255, 255, 255, 0.012) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.012) 1px, transparent 1px);
        background-size: 35px 35px;
    }

    /* Badges & Elements */
    .badge-sports-tag {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1px;
        border-radius: 4px;
    }
    .text-volt-highlight { color: #d4ff00; }
    
    .sports-pulse-dot {
        width: 6px; height: 6px;
        background-color: #d4ff00;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 8px #d4ff00;
        animation: pulseEffect 2s infinite;
    }

    /* Premium Buttons Architecture */
    .btn-sports-prime {
        background: #d4ff00;
        color: #070a12 !important;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-radius: 6px;
        border: 1px solid #d4ff00;
        transition: all 0.2s ease;
    }
    .btn-sports-prime:hover {
        background: transparent;
        color: #d4ff00 !important;
    }
    .btn-sports-outline {
        background: transparent;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.15);
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .btn-sports-outline:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: #ffffff;
        color: #ffffff;
    }

    /* Filter UI Component */
    .bg-sports-dark-box { background-color: #0e1324; }
    .btn-filter-sports {
        background: transparent;
        border: none;
        color: #64748b;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .btn-filter-sports.active, .btn-filter-sports:hover {
        background: #d4ff00;
        color: #070a12;
    }

    /* Specs Blocks */
    .specs-editorial-card {
        background: rgba(14, 19, 36, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.04);
        padding: 18px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .specs-num-badge {
        font-size: 1.1rem;
        color: #d4ff00;
        background: rgba(212, 255, 0, 0.08);
        width: 38px; height: 38px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 6px;
    }

    /* Pitch Dynamic Cards */
    .card-sports-pitch {
        background: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
        border-radius: 12px !important;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .card-sports-pitch:hover {
        border-color: rgba(212, 255, 0, 0.25) !important;
        transform: translateY(-4px);
    }
    .pitch-media-container { height: 210px; }
    .pitch-hero-img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .card-sports-pitch:hover .pitch-hero-img { transform: scale(1.04); }
    .pitch-shadow-overlay {
        background: linear-gradient(180deg, rgba(14, 19, 36, 0) 50%, #0e1324 100%);
    }

    /* Card Details & Tags */
    .pitch-id-tag {
        font-size: 0.68rem;
        font-weight: 700;
        color: #d4ff00;
        letter-spacing: 0.5px;
    }
    .pitch-title {
        color: #ffffff;
        font-weight: 800;
        font-size: 1.25rem;
    }
    .pitch-specs-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
    }
    .pitch-specs-row .label {
        font-size: 0.78rem;
        color: #64748b;
    }
    .pitch-specs-row .val {
        font-size: 0.85rem;
        color: #cbd5e1;
    }
    .pitch-specs-row .price-highlight {
        font-weight: 700;
        font-size: 1.15rem;
    }

    /* Status Config */
    .pitch-status-indicator {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 4px;
        display: inline-flex; align-items: center;
    }
    .pitch-status-indicator.status-ready {
        background-color: rgba(0, 255, 135, 0.06);
        color: #00ff87;
        border: 1px solid rgba(0, 255, 135, 0.15);
    }
    .pitch-status-indicator.status-booked {
        background-color: rgba(239, 68, 68, 0.06);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.15);
    }

    /* Footer Card Buttons */
    .btn-pitch-book {
        background: transparent;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        transition: all 0.2s ease;
    }
    .btn-pitch-book:hover {
        background: #ffffff;
        color: #070a12 !important;
        border-color: #ffffff;
    }
    .btn-pitch-locked {
        background: rgba(255, 255, 255, 0.01);
        color: #475569;
        border: 1px solid rgba(255, 255, 255, 0.03);
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    /* Modals & Inputs Element */
    .bg-sports-dark { background-color: #070a12; }
    .sports-input {
        background-color: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
    }
    .sports-input:focus { border-color: #d4ff00 !important; box-shadow: none !important; }

    @keyframes pulseEffect {
        0% { transform: scale(0.9); opacity: 0.5; }
        50% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(0.9); opacity: 0.5; }
    }
</style>

<script>
// Fitur 1: Live Category Filter Tanpa Reload
function filterLapangan(category) {
    const cards = document.querySelectorAll('.pitch-card-item');
    cards.forEach(card => {
        if (category === 'all' || card.getAttribute('data-category') === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Fitur 2: Simulasi Kalkulator Instan
document.addEventListener("DOMContentLoaded", function () {
    const calcLapangan = document.getElementById("calcLapangan");
    const calcDurasi = document.getElementById("calcDurasi");
    const calcTotal = document.getElementById("calcTotal");

    function hitungEstimasi() {
        if(!calcLapangan.value) return;
        const harga = parseInt(calcLapangan.value);
        const durasi = parseInt(calcDurasi.value) || 1;
        const total = harga * durasi;
        
        calcTotal.textContent = "Rp " + total.toLocaleString('id-ID');
    }

    if(calcLapangan && calcDurasi) {
        calcLapangan.addEventListener("change", hitungEstimasi);
        calcDurasi.addEventListener("input", hitungEstimasi);
        hitungEstimasi();
    }
});
</script>

<?php include 'includes/footer.php'; ?>