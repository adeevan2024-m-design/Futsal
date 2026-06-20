<?php
// Pastikan file koneksi database Anda sudah benar jalurnya
include 'config/database.php';

if (isset($_POST['submit_booking'])) {
    // 1. Ambil & Amankan Data Input Form
    $id_pelanggan       = intval($_POST['id_pelanggan']);
    $id_lapangan        = intval($_POST['id_lapangan']);
    $tanggal_booking    = $_POST['tanggal_booking'];
    $jam_mulai          = $_POST['jam_mulai'];
    $durasi             = intval($_POST['durasi']);
    $metode_pembayaran  = $_POST['metode_pembayaran'];
    $tanggal_bayar      = date('Y-m-d'); // Tanggal bayar otomatis hari ini

    // 2. Validasi Dasar Input
    if (empty($id_pelanggan) || empty($id_lapangan) || empty($tanggal_booking) || empty($jam_mulai) || empty($durasi) || empty($metode_pembayaran)) {
        echo "<script>alert('Gagal: Semua data form wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // 3. Ambil Harga Sewa Lapangan dari Database untuk Kalkulasi
    $query_lapangan = $conn->prepare("SELECT harga_sewa FROM lapangan WHERE id_lapangan = ?");
    $query_lapangan->bind_param("i", $id_lapangan);
    $query_lapangan->execute();
    $res_lapangan = $query_lapangan->get_result();
    $data_lapangan = $res_lapangan->fetch_assoc();

    if (!$data_lapangan) {
        echo "<script>alert('Gagal: Data arena tidak valid!'); window.history.back();</script>";
        exit;
    }

    $harga_sewa = $data_lapangan['harga_sewa'];

    // 4. Kalkulasi Otomatis Sesuai Struktur Tabel db_futsal Anda
    // Hitung total bayar = durasi jam * harga sewa lapangan
    $total_bayar = $durasi * $harga_sewa;

    // Hitung jam_selesai otomatis berdasarkan jam_mulai + durasi (jam)
    $jam_mulai_timestamp = strtotime($jam_mulai);
    $jam_selesai_timestamp = $jam_mulai_timestamp + ($durasi * 3600);
    $jam_selesai = date('H:i:s', $jam_selesai_timestamp);


    // 5. ENGINE TRANSACTION: Memasukkan Data ke Dua Tabel Secara Aman (Atomic)
    $conn->begin_transaction();

    try {
        // [A] Insert ke Tabel `booking`
        // Sesuai field: id_booking(AI), id_pelanggan, id_lapangan, tanggal_booking, jam_mulai, jam_selesai
        $stmt_booking = $conn->prepare("INSERT INTO booking (id_pelanggan, id_lapangan, tanggal_booking, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?, ?)");
        $stmt_booking->bind_param("iisss", $id_pelanggan, $id_lapangan, $tanggal_booking, $jam_mulai, $jam_selesai);
        $stmt_booking->execute();
        
        // Ambil ID booking yang baru saja tercipta untuk dihubungkan ke tabel pembayaran
        $id_booking_terbaru = $conn->insert_id;

        // [B] Insert ke Tabel `pembayaran`
        // Sesuai field: id_pembayaran(AI), id_booking, tanggal_bayar, total_bayar, metode_pembayaran
        $status_bayar = "Lunas"; // Anda bisa mengubah status default awal di sini
        $stmt_pembayaran = $conn->prepare("INSERT INTO pembayaran (id_booking, tanggal_bayar, total_bayar, metode_pembayaran) VALUES (?, ?, ?, ?)");
        $stmt_pembayaran->bind_param("isds", $id_booking_terbaru, $tanggal_bayar, $total_bayar, $metode_pembayaran);
        $stmt_pembayaran->execute();

        // [C] Update Status Lapangan Menjadi 'Digunakan' (Opsional)
        $stmt_update_lapangan = $conn->prepare("UPDATE lapangan SET status_lapangan = 'Digunakan' WHERE id_lapangan = ?");
        $stmt_update_lapangan->bind_param("i", $id_lapangan);
        $stmt_update_lapangan->execute();

        // Jika semua query sukses tanpa error, komit perubahan ke database
        $conn->commit();

        // Redirect langsung ke halaman riwayat / match schedule yang Anda miliki (riwayat.php)
        echo "<script>
                alert('MATCH LOCKED! Jadwal tanding tim Anda berhasil didaftarkan.');
                window.location.href = 'riwayat.php';
              </script>";
        exit;

    } catch (Exception $e) {
        // Jika ada satu saja query yang gagal, batalkan seluruh data yang sempat masuk agar tidak merusak relasi database
        $conn->rollback();
        echo "<script>alert('Gagal memproses booking: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        exit;
    }

} else {
    // Jika file diakses langsung tanpa submit form, kembalikan ke dashboard index
    header("Location: index.php");
    exit;
}
?><?php
// Pastikan file koneksi database Anda sudah benar jalurnya
include 'config/database.php';

if (isset($_POST['submit_booking'])) {
    // 1. Ambil & Amankan Data Input Form
    $id_pelanggan       = intval($_POST['id_pelanggan']);
    $id_lapangan        = intval($_POST['id_lapangan']);
    $tanggal_booking    = $_POST['tanggal_booking'];
    $jam_mulai          = $_POST['jam_mulai'];
    $durasi             = intval($_POST['durasi']);
    $metode_pembayaran  = $_POST['metode_pembayaran'];
    $tanggal_bayar      = date('Y-m-d'); 

    // 2. Validasi Dasar Input
    if (empty($id_pelanggan) || empty($id_lapangan) || empty($tanggal_booking) || empty($jam_mulai) || empty($durasi) || empty($metode_pembayaran)) {
        echo "<script>alert('Gagal: Semua data form wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // 3. Ambil Harga Sewa Lapangan dari Database untuk Kalkulasi
    $query_lapangan = $conn->prepare("SELECT harga_sewa FROM lapangan WHERE id_lapangan = ?");
    $query_lapangan->bind_param("i", $id_lapangan);
    $query_lapangan->execute();
    $res_lapangan = $query_lapangan->get_result();
    $data_lapangan = $res_lapangan->fetch_assoc();

    if (!$data_lapangan) {
        echo "<script>alert('Gagal: Data arena tidak valid!'); window.history.back();</script>";
        exit;
    }

    $harga_sewa = $data_lapangan['harga_sewa']; //

    // 4. Kalkulasi Otomatis Sesuai Struktur Tabel db_futsal Anda
    $total_bayar = $durasi * $harga_sewa; //

    // Hitung jam_selesai otomatis berdasarkan jam_mulai + durasi (jam)
    $jam_mulai_timestamp = strtotime($jam_mulai);
    $jam_selesai_timestamp = $jam_mulai_timestamp + ($durasi * 3600);
    $jam_selesai = date('H:i:s', $jam_selesai_timestamp);

    // 5. ENGINE TRANSACTION: Memasukkan Data ke Dua Tabel Secara Aman (Atomic)
    $conn->begin_transaction();

    try {
        // [A] Insert ke Tabel `booking`
        $stmt_booking = $conn->prepare("INSERT INTO booking (id_pelanggan, id_lapangan, tanggal_booking, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?, ?)");
        $stmt_booking->bind_param("iisss", $id_pelanggan, $id_lapangan, $tanggal_booking, $jam_mulai, $jam_selesai);
        $stmt_booking->execute();
        
        $id_booking_terbaru = $conn->insert_id;

        // [B] Insert ke Tabel `pembayaran`
        $status_bayar = "Lunas"; 
        $stmt_pembayaran = $conn->prepare("INSERT INTO pembayaran (id_booking, tanggal_bayar, total_bayar, metode_pembayaran) VALUES (?, ?, ?, ?)");
        $stmt_pembayaran->bind_param("isds", $id_booking_terbaru, $tanggal_bayar, $total_bayar, $metode_pembayaran);
        $stmt_pembayaran->execute();

        // [C] Update Status Lapangan Menjadi 'Digunakan'
        $stmt_update_lapangan = $conn->prepare("UPDATE lapangan SET status_lapangan = 'Digunakan' WHERE id_lapangan = ?");
        $stmt_update_lapangan->bind_param("i", $id_lapangan);
        $stmt_update_lapangan->execute();

        // Jika semua query sukses, komit perubahan ke database
        $conn->commit();

        // --- TAMPILAN INTERAKTIF LOADER CYBER-SPORT BERGAYA PREMIUM PITCHMASTER ---
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Securing Your Arena Slot...</title>
            <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
            
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    background: #060913;
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    overflow: hidden;
                }
                /* Grid Background Effect */
                .cyber-grid {
                    position: absolute; width: 100%; height: 100%;
                    background-image: linear-gradient(rgba(255, 255, 255, 0.01) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.01) 1px, transparent 1px);
                    background-size: 30px 30px;
                    z-index: 1;
                }
                .loader-container {
                    position: relative; z-index: 2; text-align: center; padding: 40px;
                    background: rgba(15, 21, 38, 0.7); border: 1px solid rgba(0, 240, 255, 0.1);
                    border-radius: 30px; backdrop-filter: blur(20px); max-width: 450px; width: 90%;
                    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5), 0 0 40px rgba(204, 255, 0, 0.03);
                }
                /* High-tech Circular Loader */
                .cyber-spinner {
                    position: relative; width: 100px; height: 100px; margin: 0 auto 30px;
                }
                .circle-outer {
                    width: 100%; height: 100%; border-radius: 50%;
                    border: 4px solid transparent; border-top-color: #ccff00;
                    animation: spin 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
                }
                .circle-inner {
                    position: absolute; top: 10px; left: 10px; width: 80px; height: 80px; border-radius: 50%;
                    border: 3px solid transparent; border-bottom-color: #00f0ff;
                    animation: spin-reverse 0.8s linear infinite;
                }
                .success-icon {
                    position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0);
                    font-size: 2.2rem; color: #00ff87; transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                }
                /* Status Typography */
                h2 {
                    font-family: 'Orbitron', sans-serif; font-weight: 900; text-transform: uppercase;
                    color: #fff; letter-spacing: 2px; margin-bottom: 10px; font-size: 1.4rem;
                }
                p { color: #64748b; font-size: 0.9rem; margin-bottom: 25px; line-height: 1.5; }
                /* Custom Matrix Terminal Output Bar */
                .status-terminal {
                    background: #060913; border: 1px solid rgba(255, 255, 255, 0.05);
                    padding: 12px; border-radius: 12px; font-family: monospace;
                    font-size: 11px; color: #ccff00; text-align: left; height: 40px;
                    display: flex; align-items: center; justify-content: center; gap: 8px;
                }
                /* Animations Engine */
                @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
                @keyframes spin-reverse { 0% { transform: rotate(360deg); } 100% { transform: rotate(0deg); } }
            </style>
        </head>
        <body>
            <div class="cyber-grid"></div>

            <div class="loader-container">
                <div class="cyber-spinner">
                    <div class="circle-outer" id="out-ring"></div>
                    <div class="circle-inner" id="in-ring"></div>
                    <div class="success-icon" id="check-icon"><i class="bi bi-shield-check"></i></div>
                </div>
                
                <h2 id="headline">Processing Data</h2>
                <p id="sub-msg">Menghubungkan ke secure server Vans Futsal Gateway...</p>
                
                <div class="status-terminal">
                    <i class="bi bi-cpu-fill" id="term-icon"></i> <span id="log-text">INITIALIZING ROSTER INJECTOR...</span>
                </div>
            </div>

            <script>
                const logs = [
                    "ALLOCATING MATCH TIMEFRAME...",
                    "CALCULATING TOTAL INVESTMENT RATE...",
                    "LOCKING PITCH INSTANT RESERVATION...",
                    "TRANSACTION VERIFIED! MATCH SECURED!"
                ];

                let currentStep = 0;
                const logText = document.getElementById('log-text');
                const headline = document.getElementById('headline');
                const subMsg = document.getElementById('sub-msg');
                const termIcon = document.getElementById('term-icon');
                const checkIcon = document.getElementById('check-icon');
                const outRing = document.getElementById('out-ring');
                const inRing = document.getElementById('in-ring');

                // Interval simulasi console log game sport premium
                const interval = setInterval(() => {
                    if(currentStep < logs.length) {
                        logText.innerText = logs[currentStep];
                        currentStep++;
                    } else {
                        clearInterval(interval);
                        // Trigger Transformasi Sukses Animasi Ring
                        outRing.style.borderColor = '#00ff87';
                        inRing.style.borderColor = '#00ff87';
                        outRing.style.animationPlayState = 'paused';
                        inRing.style.animationPlayState = 'paused';
                        
                        // Show Checkmark Icon
                        checkIcon.style.transform = 'translate(-50%, -50%) scale(1)';
                        
                        // Rubah Status Teks
                        headline.innerText = "MATCH LOCKED!";
                        headline.style.color = "#00ff87";
                        subMsg.innerText = "Jadwal tanding Anda sukses terdaftar. Menuju halaman riwayat...";
                        logText.innerText = "REDIRECTING TO RIWAYAT.PHP...";
                        logText.style.color = "#00f0ff";
                        termIcon.className = "bi bi-check-circle-fill";
                        termIcon.style.color = "#00f0ff";

                        // Alihkan halaman setelah animasi selesai total (1.5 detik)
                        setTimeout(() => {
                            window.location.href = 'riwayat.php';
                        }, 1500);
                    }
                }, 750);
            </script>
        </body>
        </html>
        <?php
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Gagal memproses booking: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}
?>