<?php 
include 'config/database.php';
include 'includes/header.php';

// Ambil ID Lapangan dari URL, jika tidak ada set default atau arahkan kembali
$id_lapangan = isset($_GET['id_lapangan']) ? intval($_GET['id_lapangan']) : 1;

// Query untuk mengambil data detail lapangan yang dipilih
$stmt = $conn->prepare("SELECT * FROM lapangan WHERE id_lapangan = ?");
$stmt->bind_param("i", $id_lapangan);
$stmt->execute();
$result = $stmt->get_result();
$lapangan = $result->fetch_assoc();

// Jika data lapangan tidak ditemukan di database
if (!$lapangan) {
    echo "<div class='container my-5 text-center text-white'><h3 class='text-danger'>Arena Tidak Ditemukan!</h3><a href='index.php' class='btn btn-sports-prime mt-3'>Kembali ke Beranda</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container py-4 font-jakarta">
    <div class="mb-4">
        <a href="index.php" class="text-slate-400 text-decoration-none small text-uppercase tracking-wider hover-volt fw-bold">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
        </a>
    </div>

    <div class="row g-4">
        <!-- Sisi Kiri: Ringkasan Detail Lapangan -->
        <div class="col-lg-5">
            <div class="card card-sports-summary h-100 overflow-hidden border-0 position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-court-grid-pattern"></div>
                
                <?php 
                $jenis_clean = strtolower($lapangan['jenis_lapangan']);
                $is_turf = (strpos($jenis_clean, 'sintetis') !== false || strpos($jenis_clean, 'turf') !== false);
                $img_url = $is_turf 
                    ? "https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=800&q=80"
                    : "https://images.unsplash.com/photo-1575361204480-aadea25597fc?auto=format&fit=crop&w=800&q=80";
                ?>
                <div class="summary-media-frame position-relative">
                    <img src="<?= $img_url; ?>" alt="Selected Pitch" class="img-fluid w-100 h-100 object-fit-cover">
                    <div class="media-gradient-shroud position-absolute bottom-0 start-0 w-100 h-100"></div>
                    <div class="position-absolute bottom-0 start-0 p-4 z-content">
                        <span class="badge-sports-tag mb-2 text-uppercase d-inline-block">Arena Terpilih</span>
                        <h3 class="text-white fw-extrabold mb-0 text-uppercase tracking-tight"><?= htmlspecialchars($lapangan['nama_lapangan']); ?></h3>
                    </div>
                </div>

                <div class="card-body p-4 position-relative z-content bg-matte-dark">
                    <h6 class="text-slate-500 text-uppercase tracking-widest mb-3 small fw-bold">Spesifikasi Infrastruktur</h6>
                    
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-white border-opacity-5">
                        <span class="text-slate-400 small">Jenis Permukaan</span>
                        <span class="text-white small fw-bold"><i class="bi bi-layers text-white-50 me-1"></i> <?= htmlspecialchars($lapangan['jenis_lapangan']); ?></span>
                    </div>
                    
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-white border-opacity-5">
                        <span class="text-slate-400 small">Harga Sewa / Jam</span>
                        <span class="text-white small fw-bold">Rp <?= number_format($lapangan['harga_sewa'], 0, ',', '.'); ?></span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-2 mb-4">
                        <span class="text-slate-400 small">Status Lapangan</span>
                        <span class="text-success small fw-bold text-uppercase tracking-wider"><span class="status-dot-online"></span> <?= htmlspecialchars($lapangan['status_lapangan']); ?></span>
                    </div>

                    <!-- Kotak Kalkulator Estimasi Biaya Bertanding -->
                    <div class="pricing-estimate-box p-3 rounded-3 border border-white border-opacity-5">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-slate-500 d-block text-uppercase tracking-wider fw-bold" style="font-size: 10px;">Estimasi Total Sewa</span>
                                <h4 class="text-volt-highlight fw-extrabold mb-0 mt-1" id="display-total-bayar">Rp 0</h4>
                            </div>
                            <div class="calc-sports-icon">
                                <i class="bi bi-calculator text-volt-highlight fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Form Reservasi Jadwal -->
        <div class="col-lg-7">
            <div class="card card-sports-form border-0 p-4 p-md-5 rounded-4">
                <div class="mb-4">
                    <h2 class="text-white fw-extrabold text-uppercase mb-2 tracking-tight">RESERVASI <span class="text-volt-highlight">JADWAL MATCH</span></h2>
                    <p class="text-slate-400 small">Isi parameter formulir di bawah ini untuk mengunci jadwal bertanding tim Anda secara instan.</p>
                </div>

                <form action="proses_booking.php" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="id_lapangan" id="id_lapangan" value="<?= $lapangan['id_lapangan']; ?>">
                    <input type="hidden" id="harga_sewa_per_jam" value="<?= $lapangan['harga_sewa']; ?>">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-sports" for="id_pelanggan">PILIH MEMBER / PELANGGAN</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-person-badge text-slate-400"></i></span>
                                <select class="form-select form-control-sports" name="id_pelanggan" id="id_pelanggan" required>
                                    <option value="" disabled selected>Pilih nama tim / pelanggan...</option>
                                    <?php 
                                    // Mengambil opsi pelanggan dari database
                                    $pelanggan_res = $conn->query("SELECT id_pelanggan, nama_pelanggan FROM pelanggan");
                                    while($row_p = $pelanggan_res->fetch_assoc()):
                                    ?>
                                        <option value="<?= $row_p['id_pelanggan']; ?>"><?= htmlspecialchars($row_p['nama_pelanggan']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label-sports" for="tanggal_booking">TANGGAL PERTANDINGAN</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-calendar3 text-slate-400"></i></span>
                                <input type="date" class="form-control form-control-sports" name="tanggal_booking" id="tanggal_booking" min="<?= date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label-sports" for="jam_mulai">JAM KICK-OFF</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-clock text-slate-400"></i></span>
                                <input type="time" class="form-control form-control-sports" name="jam_mulai" id="jam_mulai" required>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label-sports" for="durasi">DURASI BERMAIN (JAM)</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-hourglass-split text-volt-highlight"></i></span>
                                <input type="number" class="form-control form-control-sports" name="durasi" id="durasi" placeholder="Contoh: 2" min="1" max="12" required>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label-sports" for="metode_pembayaran">METODE PEMBAYARAN</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-credit-card text-volt-highlight"></i></span>
                                <select class="form-select form-control-sports" name="metode_pembayaran" id="metode_pembayaran" required>
                                    <option value="" disabled selected>Pilih metode pembayaran...</option>
                                    <option value="Transfer Bank">Transfer Bank (BCA / Mandiri)</option>
                                    <option value="E-Wallet">Digital E-Wallet (Dana / QRIS)</option>
                                    <option value="Cash">Tunai / Loket Kasir</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 pt-3">
                            <button type="submit" name="submit_booking" class="btn btn-sports-prime w-100 py-3 text-uppercase fw-bold">
                                Kunci Jadwal Pertandingan <i class="bi bi-shield-lock ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     STYLING SYSTEM (CLEAN PREMIUM SPORTS AGENCY)
     ========================================== -->
<style>
    /* Tipografi & Dasar Tata Letak */
    .fw-extrabold { font-weight: 800; }
    .text-slate-400 { color: #8e9cae; }
    .text-slate-500 { color: #64748b; }
    .z-content { z-index: 5; }
    .text-volt-highlight { color: #d4ff00; }
    
    .hover-volt { transition: color 0.2s ease; }
    .hover-volt:hover { color: #d4ff00 !important; }

    /* Sisi Kiri: Ringkasan Kartu */
    .card-sports-summary {
        background: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
        border-radius: 16px !important;
    }
    .summary-media-frame { height: 190px; }
    .media-gradient-shroud {
        background: linear-gradient(180deg, rgba(14, 19, 36, 0) 30%, #0e1324 100%);
    }
    .bg-court-grid-pattern {
        background-image: linear-gradient(rgba(255, 255, 255, 0.01) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.01) 1px, transparent 1px);
        background-size: 20px 20px;
    }
    .bg-matte-dark { background: #0e1324; }
    
    /* Tag & Aksentuasi */
    .badge-sports-tag {
        background: rgba(212, 255, 0, 0.1);
        border: 1px solid rgba(212, 255, 0, 0.2);
        color: #d4ff00;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 4px 8px;
        border-radius: 4px;
    }
    .status-dot-online {
        width: 6px; height: 6px; background: #00ff87; border-radius: 50%; display: inline-block;
        box-shadow: 0 0 8px #00ff87; margin-right: 6px; vertical-align: middle;
    }

    /* Box Kalkulator Estimasi Biaya */
    .pricing-estimate-box {
        background: rgba(6, 9, 19, 0.4);
    }
    .calc-sports-icon {
        width: 38px; height: 38px; background: rgba(212, 255, 0, 0.05);
        border: 1px solid rgba(212, 255, 0, 0.15); border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
    }

    /* Sisi Kanan: Kontrol Form */
    .card-sports-form {
        background: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
    }
    .form-label-sports {
        font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 0.5px; margin-bottom: 8px; display: block;
    }
    .input-group-sports {
        display: flex; background: #060913; border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 8px; overflow: hidden; transition: all 0.25s ease;
    }
    .input-group-sports:focus-within {
        border-color: #d4ff00; box-shadow: 0 0 12px rgba(212, 255, 0, 0.1);
    }
    .input-icon-sports-box {
        width: 44px; display: flex; align-items: center; justify-content: center;
        background: rgba(255, 255, 255, 0.01); border-right: 1px solid rgba(255, 255, 255, 0.04);
    }
    .form-control-sports {
        background: transparent !important; border: none !important; color: #ffffff !important;
        padding: 11px 14px; font-size: 0.88rem; width: 100%;
    }
    .form-control-sports:focus { box-shadow: none !important; outline: none !important; }
    select.form-control-sports option { background: #060913; color: #ffffff; }

    /* Tombol Submit Utama */
    .btn-sports-prime {
        background: #d4ff00;
        color: #060913 !important; font-weight: 700; font-size: 0.85rem;
        border: none; border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-sports-prime:hover {
        background: #bfeb00;
        transform: translateY(-1px);
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const durasiInput = document.getElementById("durasi");
    const hargaPerJam = parseFloat(document.getElementById("harga_sewa_per_jam").value) || 0;
    const displayTotal = document.getElementById("display-total-bayar");

    function hitungTotal() {
        const durasi = parseInt(durasiInput.value) || 0;
        const total = durasi * hargaPerJam;
        
        // Format Rupiah Indonesia asli
        const formatted = new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            minimumFractionDigits: 0
        }).format(total);

        displayTotal.innerText = formatted.replace("IDR", "Rp");
    }

    // Hitung seketika saat durasi diinput oleh pengguna
    durasiInput.addEventListener("input", hitungTotal);
});
</script>

<?php include 'includes/footer.php'; ?>