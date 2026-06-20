</div> 
<!-- FOOTER -->
<footer class="pitchmaster-footer mt-5">
    <div class="container">
        <!-- Main Footer Content -->
        <div class="row g-4 justify-content-between py-5">
            <!-- Brand Profile -->
            <div class="col-lg-4 col-md-12">
                <div class="footer-brand-wrapper mb-3">
                    <h4 class="fw-black text-white m-0 d-flex align-items-center tracking-tight">
                        <span class="brand-icon-dot me-2"></span>PITCHMASTER
                    </h4>
                </div>
                <p class="brand-description mb-4">
                    Penyedia arena futsal berstandar internasional dengan fasilitas premium, sistem reservasi instan, dan manajemen pencahayaan stadion terbaik untuk performa maksimal.
                </p>
                <div class="social-links-group">
                    <a href="#" class="social-link-item" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link-item" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-link-item" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="col-lg-2 col-md-4 col-6">
                <h6 class="footer-section-title">Navigasi</h6>
                <ul class="list-unstyled footer-nav-list">
                    <li><a href="index.php">Jelajahi Arena</a></li>
                    <li><a href="booking.php">Booking Online</a></li>
                    <li><a href="riwayat.php">Status Transaksi</a></li>
                    <li><a href="#">Fasilitas & Layanan</a></li>
                </ul>
            </div>

            <!-- Operational & Support -->
            <div class="col-lg-4 col-md-6 col-12">
                <h6 class="footer-section-title">Lokasi & Jam Operasional</h6>
                <div class="info-contact-card">
                    <div class="info-item d-flex align-items-start mb-3">
                        <div class="info-icon-wrapper me-3">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="info-text">
                            <span class="d-block text-white-50 small text-uppercase tracking-wider font-monospace mb-1">Main Hub</span>
                            <p class="m-0 text-white fw-medium small">Jl. Stadion Premium No. 88, Kompleks Olahraga, Jakarta</p>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start">
                        <div class="info-icon-wrapper me-3">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="info-text">
                            <span class="d-block text-white-50 small text-uppercase tracking-wider font-monospace mb-1">Jam Operasional</span>
                            <p class="m-0 text-white fw-medium small">Setiap Hari: 06.00 — 00.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="footer-credits row border-top border-dark-subtle py-4 align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-muted-custom font-monospace">&copy; 2026 PitchMaster Arena. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <p class="mb-0 text-muted-custom fw-semibold text-uppercase tracking-wider small">Crafted for Elite Athletes</p>
            </div>
        </div>
    </div>
</footer>

<style>
    /* 
       DESIGN SYSTEM FOR PITCHMASTER FOOTER
       Menghilangkan bias AI, menggunakan standar agensi profesional.
    */
    :root {
        --footer-bg: #090d16;
        --accent-color: #00ff87;
        --text-muted: #7e8b9b;
        --border-color: rgba(255, 255, 255, 0.04);
        --transition-smooth: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .pitchmaster-footer {
        background-color: var(--footer-bg);
        border-top: 1px solid var(--border-color);
        color: var(--text-muted);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    /* Brand Typography */
    .fw-black {
        font-weight: 900;
    }
    .tracking-tight {
        letter-spacing: -0.5px;
    }
    .brand-icon-dot {
        width: 8px;
        height: 8px;
        background-color: var(--accent-color);
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 12px var(--accent-color);
    }
    .brand-description {
        font-size: 0.875rem;
        line-height: 1.7;
        color: #8f9cae;
    }

    /* Section Titles */
    .footer-section-title {
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        text-uppercase: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 1.5rem;
        position: relative;
    }

    /* Navigation Menu */
    .footer-nav-list li {
        margin-bottom: 0.75rem;
    }
    .footer-nav-list a {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 400;
        transition: var(--transition-smooth);
        display: inline-block;
    }
    .footer-nav-list a:hover {
        color: #ffffff;
        transform: translateX(3px);
    }

    /* Social Media Buttons (Modern Utility Styling) */
    .social-links-group {
        display: flex;
        gap: 0.5rem;
    }
    .social-link-item {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.06);
        color: #ffffff;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: var(--transition-smooth);
    }
    .social-link-item:hover {
        background: #ffffff;
        color: var(--footer-bg);
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* Contact & Operational Info Grid */
    .info-contact-card {
        background: rgba(255, 255, 255, 0.01);
        border: 1px solid var(--border-color);
        padding: 1.25rem;
        border-radius: 12px;
    }
    .info-icon-wrapper {
        color: var(--accent-color);
        font-size: 1.1rem;
        line-height: 1;
    }
    .font-monospace {
        font-family: var(--bs-font-monospace);
        font-size: 0.65rem !important;
        letter-spacing: 2px !important;
    }

    /* Footer Bottom Credits */
    .footer-credits {
        border-top-color: var(--border-color) !important;
    }
    .text-muted-custom {
        color: #515d6c;
        font-size: 0.8rem;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>