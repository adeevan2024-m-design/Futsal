<?php
include 'config/database.php';
include 'includes/header.php';

// Memanfaatkan view v_booking sesuai arsitektur database Anda
$query = "SELECT v.*, b.tanggal_booking FROM v_booking v JOIN booking b ON v.id_booking = b.id_booking ORDER BY v.id_booking DESC";
$result = $conn->query($query);

// Mengambil total counts untuk widget statistik premium
$total_records = $result ? $result->num_rows : 0;

// Fitur Canggih: Mengambil list nama lapangan untuk tombol filter dinamis
$lapangan_query = "SELECT DISTINCT nama_lapangan FROM v_booking";
$lapangan_result = $conn->query($lapangan_query);
?>

<div class="container py-5 font-jakarta">
    <!-- Header & Statistik -->
    <div class="row g-4 mb-5 align-items-center">
        <div class="col-lg-6 text-center text-lg-start">
            <div class="d-inline-flex align-items-center gap-3 mb-2">
                <div class="dashboard-sports-badge">
                    <i class="bi bi-calendar-event text-volt-highlight"></i>
                </div>
                <div>
                    <h2 class="fw-extrabold text-uppercase text-white mb-0 tracking-tight">Match <span class="text-volt-highlight">Schedules</span></h2>
                    <p class="text-slate-400 mb-0 mt-1 small">Kalender reservasi tim, jadwal kick-off, dan pemantauan slot arena secara real-time.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row g-3 justify-content-center justify-content-lg-end">
                <div class="col-sm-6 col-md-5">
                    <div class="stats-sports-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-uppercase tracking-wider extra-small text-slate-500 fw-bold">TOTAL RESERVASI</span>
                            <div class="stats-sports-icon text-volt-highlight"><i class="bi bi-trophy-fill"></i></div>
                        </div>
                        <h3 class="text-white fw-extrabold mb-0"><?= $total_records; ?> <span class="fs-6 fw-normal text-slate-500">Slot Terkunci</span></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-md-5">
                    <div class="stats-sports-card border-sports-live">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-uppercase tracking-wider extra-small text-volt-highlight fw-bold">STATUS SISTEM</span>
                            <div class="stats-sports-icon"><span class="sports-pulse-dot"></span></div>
                        </div>
                        <h3 class="text-white fw-extrabold mb-0">TERINTEGRASI <span class="fs-6 fw-normal text-slate-500">Live</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fitur Canggih: Kontrol Filter & Pencarian Interaktif -->
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-4">
            <div class="sports-search-box">
                <i class="bi bi-search search-icon text-slate-500"></i>
                <input type="text" id="sportsSearchInput" class="form-control" placeholder="Cari nama tim atau penanggung jawab...">
            </div>
        </div>
        <div class="col-md-8 text-md-end">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end" id="filterButtonGroup">
                <button class="btn btn-filter-sports active" data-filter="all">Semua Lapangan</button>
                <?php if($lapangan_result && $lapangan_result->num_rows > 0): ?>
                    <?php while($lap = $lapangan_result->fetch_assoc()): ?>
                        <button class="btn btn-filter-sports" data-filter="<?= htmlspecialchars($lap['nama_lapangan']); ?>">
                            <?= htmlspecialchars($lap['nama_lapangan']); ?>
                        </button>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tabel Utama Jadwal Match -->
    <div class="card card-sports-table border-0 overflow-hidden mb-5 rounded-4">
        <div class="card-header bg-sports-table-header p-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-list-stars text-volt-highlight fs-5"></i>
                <span class="text-white text-uppercase tracking-wider fw-bold small">Daftar Roster & Slot Lapangan</span>
            </div>
            <span class="badge badge-sports-sync py-2 px-3 rounded-1 text-uppercase"><i class="bi bi-arrow-repeat me-1"></i> Auto-Synced</span>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sports align-middle mb-0" id="matchTable">
                    <thead>
                        <tr>
                            <th class="ps-4">ID Match</th>
                            <th>Penanggung Jawab / Tim</th>
                            <th>Arena Lapangan</th>
                            <th>Tanggal Kick-Off</th>
                            <th>Alokasi Waktu</th>
                            <th class="pe-4 text-center">Status Jadwal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($total_records > 0): ?>
                            <?php 
                            // Reset pointer result setelah digunakan di count atas
                            $result->data_seek(0);
                            while($row = $result->fetch_assoc()): 
                            ?>
                            <tr class="match-sports-row" data-lapangan="<?= htmlspecialchars($row['nama_lapangan']); ?>">
                                <td class="ps-4">
                                    <span class="match-sports-id-tag font-monospace">
                                        #<?= sprintf("%04d", $row['id_booking']); ?>
                                    </span>
                                </td>
                                
                                <td class="target-search-name">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sports-team me-3">
                                            <i class="bi bi-shield-shaded"></i>
                                        </div>
                                        <div>
                                            <span class="text-white fw-bold d-block mb-0"><?= htmlspecialchars($row['nama_pelanggan']); ?></span>
                                            <small class="text-slate-500 text-uppercase tracking-widest extra-small">Pendaftar Terverifikasi</small>
                                        </div>
                                    </div>
                                </td>
                                
                                <td>
                                    <span class="badge bg-sports-arena-pill">
                                        <i class="bi bi-geo-alt-fill text-volt-highlight me-1"></i> <?= htmlspecialchars($row['nama_lapangan']); ?>
                                    </span>
                                </td>
                                
                                <td class="text-white-50">
                                    <div class="d-flex align-items-center gap-2 small">
                                        <i class="bi bi-calendar3 text-slate-500"></i>
                                        <span class="fw-medium"><?= date('d M Y', strtotime($row['tanggal_booking'])); ?></span>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="sports-time-block">
                                        <i class="bi bi-clock text-slate-500 me-2 small"></i>
                                        <span class="fw-bold text-white small"><?= date('H:i', strtotime($row['jam_mulai'])); ?></span>
                                        <span class="text-volt-highlight mx-2 extra-small">▶</span>
                                        <span class="fw-bold text-white small"><?= date('H:i', strtotime($row['jam_selesai'])); ?></span>
                                    </div>
                                </td>

                                <td class="pe-4 text-center">
                                    <span class="badge-sports-schedule-status">
                                        <span class="sports-pulse-dot-active"></span> Terjadwal
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted bg-sports-empty">
                                    <div class="py-5">
                                        <div class="empty-sports-icon-wrapper mb-3 mx-auto">
                                            <i class="bi bi-calendar-x text-slate-500 display-5"></i>
                                        </div>
                                        <span class="fs-5 d-block text-white fw-bold mb-1">Belum Ada Jadwal Pertandingan</span>
                                        <p class="text-slate-500 small col-md-6 mx-auto mb-4">Jadwal tanding seluruh tim akan otomatis tercantum di papan ini secara real-time setelah penyelesaian administrasi transaksi.</p>
                                        <a href="booking.php" class="btn btn-sports-action btn-sm py-2 px-4 text-uppercase fw-bold rounded-2">Booking Lapangan Sekarang</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     STYLING SYSTEM (PREMIUM SPORTS EDITORIAL)
     ========================================== -->
<style>
    .fw-extrabold { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.5px; }
    .tracking-wider { letter-spacing: 1px; }
    .tracking-widest { letter-spacing: 1.5px; }
    .text-slate-400 { color: #8e9cae; }
    .text-slate-500 { color: #64748b; }
    .text-volt-highlight { color: #d4ff00; }
    .extra-small { font-size: 0.72rem; }

    /* Dashboard Badge */
    .dashboard-sports-badge {
        width: 48px; height: 48px;
        background: rgba(212, 255, 0, 0.05);
        border: 1px solid rgba(212, 255, 0, 0.15);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem;
    }

    /* Stats Cards */
    .stats-sports-card {
        background: #0e1324;
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        padding: 16px 20px;
    }
    .border-sports-live {
        border-color: rgba(212, 255, 0, 0.15);
        background: linear-gradient(180deg, #0e1324 0%, rgba(212, 255, 0, 0.01) 100%);
    }
    .stats-sports-icon { font-size: 1.1rem; }

    /* Filter & Search Bar Dinamis */
    .sports-search-box {
        position: relative;
        display: flex; align-items: center;
    }
    .sports-search-box .search-icon {
        position: absolute; left: 14px; z-index: 5; pointer-events: none;
    }
    .sports-search-box .form-control {
        background: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
        color: #ffffff !important;
        padding-left: 42px !important;
        padding-top: 10px; padding-bottom: 10px;
        border-radius: 8px;
        font-size: 0.88rem;
    }
    .sports-search-box .form-control:focus { box-shadow: none; border-color: #d4ff00; }
    
    .btn-filter-sports {
        background: #0e1324;
        border: 1px solid rgba(255, 255, 255, 0.06);
        color: #8e9cae;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-filter-sports:hover, .btn-filter-sports.active {
        background: #d4ff00;
        border-color: #d4ff00;
        color: #060913;
    }

    /* Table Architecture */
    .card-sports-table {
        background: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
    }
    .bg-sports-table-header {
        background-color: #060913 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04) !important;
    }
    .badge-sports-sync {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        color: #8e9cae;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .table-sports { background: transparent !important; }
    .table-sports thead th {
        background-color: #060913 !important;
        color: #64748b !important;
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04) !important;
    }
    .table-sports tbody td {
        padding: 16px 12px;
        color: #ffffff !important;
        background-color: transparent !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.02) !important;
    }
    .match-sports-row:hover td {
        background-color: rgba(255, 255, 255, 0.01) !important;
    }

    /* Roster Row Components */
    .match-sports-id-tag {
        background: #060913;
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 4px 10px; border-radius: 4px;
        color: #8e9cae;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .avatar-sports-team {
        width: 36px; height: 36px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 1rem;
    }
    .match-sports-row:hover .avatar-sports-team {
        color: #d4ff00;
        border-color: rgba(212, 255, 0, 0.2);
        background: rgba(212, 255, 0, 0.04);
    }
    .bg-sports-arena-pill {
        background-color: rgba(255, 255, 255, 0.02) !important;
        border: 1px solid rgba(255, 255, 255, 0.04);
        color: #ffffff !important;
        padding: 6px 12px !important;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .sports-time-block {
        display: inline-flex; align-items: center;
        background: #060913;
        padding: 4px 12px; border-radius: 6px;
        border: 1px solid rgba(255, 255, 255, 0.03);
    }

    /* Status Badges & Animations */
    .badge-sports-schedule-status {
        background: rgba(212, 255, 0, 0.06);
        color: #d4ff00;
        border: 1px solid rgba(212, 255, 0, 0.15);
        padding: 4px 12px; border-radius: 4px;
        font-size: 0.72rem; font-weight: 700;
        text-transform: uppercase;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .sports-pulse-dot, .sports-pulse-dot-active {
        width: 6px; height: 6px;
        background-color: #d4ff00; border-radius: 50%;
        display: inline-block; box-shadow: 0 0 6px #d4ff00;
    }
    .sports-pulse-dot { animation: sportsPulse 2s infinite; }
    
    .btn-sports-action {
        background: #d4ff00; color: #060913; font-weight: 700; border: none;
        transition: opacity 0.2s ease;
    }
    .btn-sports-action:hover { opacity: 0.9; color: #060913; }
    .bg-sports-empty { background-color: transparent !important; }

    @keyframes sportsPulse {
        0% { transform: scale(0.9); opacity: 0.4; }
        50% { transform: scale(1.2); opacity: 1; box-shadow: 0 0 10px #d4ff00; }
        100% { transform: scale(0.9); opacity: 0.4; }
    }
</style>

<!-- ==========================================
     INTERACTIVE JAVASCRIPT FILTER ENGINE
     ========================================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("sportsSearchInput");
    const filterButtons = document.querySelectorAll(".btn-filter-sports");
    const tableRows = document.querySelectorAll(".match-sports-row");

    let currentFilter = "all";
    let currentSearchTerm = "";

    // Fungsi Gabungan Filter & Search
    function applyFilterAndSearch() {
        tableRows.forEach(row => {
            const rowLapangan = row.getAttribute("data-lapangan");
            const teamName = row.querySelector(".target-search-name").textContent.toLowerCase();
            
            const matchesFilter = (currentFilter === "all" || rowLapangan === currentFilter);
            const matchesSearch = teamName.includes(currentSearchTerm);

            if (matchesFilter && matchesSearch) {
                row.style.setProperty('display', '', 'important');
            } else {
                row.style.setProperty('display', 'none', 'important');
            }
        });
    }

    // Event 1: Filter Lapangan Via Button Tabs
    filterButtons.forEach(button => {
        button.addEventListener("click", function () {
            filterButtons.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");
            currentFilter = this.getAttribute("data-filter");
            applyFilterAndSearch();
        });
    });

    // Event 2: Pencarian Nama Tim Via Input Bar
    searchInput.addEventListener("input", function () {
        currentSearchTerm = this.value.toLowerCase().trim();
        applyFilterAndSearch();
    });
});
</script>

<?php include 'includes/footer.php'; ?>