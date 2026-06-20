<?php
include 'config/database.php';
include 'includes/header.php';

$id_booking = isset($_GET['id_booking']) ? intval($_GET['id_booking']) : 0;
$total_bayar = isset($_GET['total_bayar']) ? floatval($_GET['total_bayar']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_booking = $_POST['id_booking'];
    $tanggal_bayar = $_POST['tanggal_bayar'];
    $total_bayar = $_POST['total_bayar'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $status_bayar = "Lunas"; 
    
    // Fitur Canggih: Logika Unggah File Bukti Pembayaran jika ada
    $bukti_pembayaran = "";
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
        $target_dir = "uploads/bukti_bayar/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0775, true);
        }
        $file_extension = pathinfo($_FILES["bukti_transfer"]["name"], PATHINFO_EXTENSION);
        $new_filename = "BUKTI_" . $id_booking . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["bukti_transfer"]["tmp_name"], $target_file)) {
            $bukti_pembayaran = $target_file;
        }
    }
    
    // Simpan ke database (Sesuaikan kolom database Anda jika ingin menyimpan path $bukti_pembayaran)
    $stmt = $conn->prepare("INSERT INTO pembayaran (id_booking, tanggal_bayar, total_bayar, metode_pembayaran) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $id_booking, $tanggal_bayar, $total_bayar, $metode_pembayaran);
    
    if ($stmt->execute()) {
        echo "
        <div class='container my-5'>
            <div class='row justify-content-center'>
                <div class='col-md-6 text-center card card-sports-checkout p-5 border-0'>
                    <div class='success-sports-animation mb-4'>
                        <i class='bi bi-check-circle-fill text-volt-highlight' style='font-size: 4.5rem;'></i>
                    </div>
                    <h3 class='fw-extrabold text-white mb-2 text-uppercase tracking-tight'>TRANSAKSI BERHASIL</h3>
                    <p class='text-slate-400 mb-4 small'>Pembayaran Anda telah sukses dicatat sistem. Jadwal bertanding tim Anda telah dikunci dengan aman pada sistem kalender stadion.</p>
                    <a href='riwayat.php' class='btn btn-sports-prime py-3 px-4 text-uppercase fw-bold w-100'>
                        <i class='bi bi-receipt me-2'></i> Lihat Riwayat Pemesanan
                    </a>
                </div>
            </div>
        </div>";
        include 'includes/footer.php';
        exit;
    } else {
        echo "<div class='container mt-4'><div class='alert alert-sports-danger mb-4'><i class='bi bi-x-circle-fill me-2'></i>Gagal menyimpan data transaksi pembayaran.</div></div>";
    }
}
?>

<div class="container py-5 font-jakarta">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="text-center mb-5">
                <span class="d-block text-uppercase text-volt-highlight tracking-widest fw-bold mb-2 small font-monospace">Proses Checkout</span>
                <h2 class="fw-extrabold text-uppercase tracking-tight text-white mb-2">GERBANG PEMBAYARAN</h2>
                <p class="text-slate-400 small">Selesaikan langkah terakhir untuk mengamankan dan mengunci jadwal tanding tim Anda.</p>
            </div>

            <div class="card card-sports-checkout border-0 overflow-hidden rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="receipt-sports-box text-center mb-4 position-relative overflow-hidden">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-court-grid-pattern"></div>
                        <div class="position-relative z-content">
                            <span class="text-slate-500 text-uppercase tracking-wider small d-block mb-1 fw-bold">TOTAL TAGIHAN INVOICE</span>
                            <h2 class="invoice-amount fw-extrabold text-white mb-2">
                                Rp <?= number_format($total_bayar, 0, ',', '.'); ?>
                            </h2>
                            <span class="badge-sports-tag">
                                <i class="bi bi-hash me-1"></i>KODE BOOKING: <?= sprintf("%04d", $id_booking); ?>
                            </span>
                        </div>
                    </div>

                    <div class="sports-summary-invoice mb-4 p-3 rounded-3">
                        <div class="d-flex justify-content-between small py-1 text-slate-400">
                            <span>Biaya Pokok Lapangan</span>
                            <span class="text-white fw-bold">Rp <?= number_format($total_bayar, 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between small py-1 text-slate-400">
                            <span>Pajak & Biaya Layanan</span>
                            <span class="text-success fw-bold">Rp 0 (Bebas Biaya)</span>
                        </div>
                    </div>

                    <form action="" method="POST" enctype="multipart/form-data" id="checkoutForm">
                        <input type="hidden" name="id_booking" value="<?= $id_booking; ?>">
                        <input type="hidden" name="total_bayar" value="<?= $total_bayar; ?>">
                        
                        <div class="mb-4">
                            <label class="form-label-sports">TANGGAL TRANSAKSI</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-calendar3 text-slate-400"></i></span>
                                <input type="date" name="tanggal_bayar" class="form-control form-control-sports" value="<?= date('Y-m-d'); ?>" readonly required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label-sports">PILIH METODE PEMBAYARAN</label>
                            <div class="input-group-sports">
                                <span class="input-icon-sports-box"><i class="bi bi-wallet2 text-slate-400"></i></span>
                                <select name="metode_pembayaran" id="metodePembayaran" class="form-select form-control-sports" required>
                                    <option value="" disabled selected>-- Pilih Gerbang Pembayaran --</option>
                                    <option value="Transfer Bank">🏦 Transfer Bank (Verifikasi Manual)</option>
                                    <option value="E-Wallet">📱 E-Wallet (Dana / OVO / QRIS)</option>
                                    <option value="Cash">💵 Bayar Tunai di Loket Kasir</option>
                                </select>
                            </div>
                        </div>

                        <div id="uploadBuktiSection" class="mb-4 d-none">
                            <label class="form-label-sports">UNGHAH BUKTI TRANSFER / PEMBAYARAN</label>
                            <div class="sports-dropzone text-center p-4 rounded-3 position-relative">
                                <input type="file" name="bukti_transfer" id="fileBukti" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" accept="image/*">
                                <div id="dropzonePrompt">
                                    <i class="bi bi-cloud-arrow-up text-volt-highlight display-6 d-block mb-2"></i>
                                    <span class="text-white d-block small fw-bold">Klik atau seret foto bukti transfer ke sini</span>
                                    <span class="text-slate-500 extra-small">Format: JPG, PNG (Maks. 2MB)</span>
                                </div>
                                <div id="dropzonePreview" class="d-none">
                                    <i class="bi bi-file-earmark-image text-success fs-3 mb-1 d-block"></i>
                                    <span id="fileNameDisplay" class="text-volt-highlight small fw-bold d-block">Namafile.png</span>
                                    <span class="text-slate-400 extra-small cursor-pointer mt-1 d-inline-block text-decoration-underline" id="resetFile">Ganti File</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit" class="btn btn-sports-prime w-100 py-3 text-uppercase fw-bold btn-pay">
                                <i class="bi bi-shield-check me-2"></i> Konfirmasi Pembayaran Selesai
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-extrabold { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.5px; }
    .text-slate-400 { color: #8e9cae; }
    .text-slate-500 { color: #64748b; }
    .text-volt-highlight { color: #d4ff00; }
    .extra-small { font-size: 0.75rem; }
    .cursor-pointer { cursor: pointer; }

    /* Struktur Utama Kartu Checkout */
    .card-sports-checkout {
        background: #0e1324 !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
    }

    /* Kotak Resi Struk Lapangan */
    .receipt-sports-box {
        background: #060913;
        border: 1px dashed rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 24px;
    }
    .invoice-amount {
        font-size: 2.2rem;
        letter-spacing: -1px;
    }
    .badge-sports-tag {
        background: rgba(212, 255, 0, 0.1);
        border: 1px solid rgba(212, 255, 0, 0.2);
        color: #d4ff00;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 4px;
    }
    .bg-court-grid-pattern {
        background-image: linear-gradient(rgba(255, 255, 255, 0.01) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.01) 1px, transparent 1px);
        background-size: 15px 15px;
        opacity: 0.4;
    }

    /* Ringkasan Invoice */
    .sports-summary-invoice {
        background: rgba(255, 255, 255, 0.01);
        border: 1px solid rgba(255, 255, 255, 0.03);
    }

    /* Label & Grup Input */
    .form-label-sports {
        display: block;
        color: #64748b;
        font-weight: 700;
        font-size: 11px;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    }
    .input-group-sports {
        display: flex;
        align-items: center;
        background: #060913;
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.25s ease;
    }
    .input-group-sports:focus-within {
        border-color: #d4ff00;
        box-shadow: 0 0 12px rgba(212, 255, 0, 0.1);
    }
    .input-icon-sports-box {
        width: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.01);
        border-right: 1px solid rgba(255, 255, 255, 0.04);
    }
    .form-control-sports {
        background: transparent !important;
        border: none !important;
        color: #ffffff !important;
        padding: 11px 14px;
        font-size: 0.88rem;
        width: 100%;
    }
    .form-control-sports:focus { box-shadow: none !important; outline: none !important; }
    select.form-control-sports option { background: #060913; color: #ffffff; }

    /* Fitur Unggah Dropzone */
    .sports-dropzone {
        background: rgba(6, 9, 19, 0.6);
        border: 2px dashed rgba(212, 255, 0, 0.2);
        transition: border-color 0.2s ease;
    }
    .sports-dropzone:hover {
        border-color: #d4ff00;
    }

    /* Tombol Aksi */
    .btn-sports-prime {
        background: #d4ff00;
        color: #060913 !important;
        font-weight: 700;
        font-size: 0.85rem;
        border: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-sports-prime:hover {
        background: #bfeb00;
        transform: translateY(-1px);
    }

    .alert-sports-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: #ef4444;
        padding: 16px;
        border-radius: 8px;
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const metodePembayaran = document.getElementById("metodePembayaran");
    const uploadBuktiSection = document.getElementById("uploadBuktiSection");
    const fileBukti = document.getElementById("fileBukti");
    const dropzonePrompt = document.getElementById("dropzonePrompt");
    const dropzonePreview = document.getElementById("dropzonePreview");
    const fileNameDisplay = document.getElementById("fileNameDisplay");
    const resetFile = document.getElementById("resetFile");

    // Efek Canggih 1: Memunculkan form upload file jika memilih transfer/e-wallet
    metodePembayaran.addEventListener("change", function () {
        if (this.value === "Transfer Bank" || this.value === "E-Wallet") {
            uploadBuktiSection.classList.remove("d-none");
            fileBukti.setAttribute("required", "required");
        } else {
            uploadBuktiSection.classList.add("d-none");
            fileBukti.removeAttribute("required");
        }
    });

    // Efek Canggih 2: Interaksi UI Preview Nama File saat diunggah
    fileBukti.addEventListener("change", function () {
        if (this.files && this.files[0]) {
            fileNameDisplay.innerText = this.files[0].name;
            dropzonePrompt.classList.add("d-none");
            dropzonePreview.classList.remove("d-none");
        }
    });

    // Reset pilihan gambar bukti transfer
    resetFile.addEventListener("click", function (e) {
        e.preventDefault();
        fileBukti.value = "";
        dropzonePrompt.classList.remove("d-none");
        dropzonePreview.classList.add("d-none");
    });
});
</script>

<?php include 'includes/footer.php'; ?>