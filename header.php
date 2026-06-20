<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vans Futsal | Premier Sport Center & Arena Booking</title>
    
    <!-- Core UI Kits -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* ------------------------------------------------------------------
           DESIGN SYSTEM & DESIGN TOKENS (PREMIUM SPORT EDIT)
        ------------------------------------------------------------------ */
        :root {
            --bg-base: #070a13;
            --bg-surface: #0e1324;
            --brand-volt: #d4ff00;       /* Warna Volt yang dikalibrasi agar nyaman di mata */
            --brand-dark: #05070d;
            --border-muted: rgba(255, 255, 255, 0.05);
            --border-active: rgba(212, 255, 0, 0.2);
            --text-main: #f8fafc;
            --text-secondary: #94a3b8;
            --font-primary: 'Plus Jakarta Sans', sans-serif;
            --transition-smooth: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body { 
            background-color: var(--bg-base); 
            color: var(--text-main);
            font-family: var(--font-primary);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ------------------------------------------------------------------
           NAVIGATION BAR (MODERN ARCHITECTURE STYLE)
        ------------------------------------------------------------------ */
        .navbar-vans {
            background: rgba(7, 10, 19, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-muted);
            padding: 20px 0;
            transition: var(--transition-smooth);
        }

        /* Logo Brand Style: Tegas, Profesional, Menghindari Font Sci-Fi Murah */
        .navbar-brand-vans {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-main) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-logo-mark {
            width: 28px;
            height: 28px;
            border: 2px solid var(--brand-volt);
            border-radius: 6px;
            position: relative;
            display: inline-block;
        }

        .brand-logo-mark::before {
            content: '';
            position: absolute;
            width: 50%;
            height: 100%;
            border-right: 2px solid var(--brand-volt);
            top: 0;
            left: 0;
        }

        .brand-logo-mark::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 50%;
            border-bottom: 2px solid var(--brand-volt);
            top: 0;
            left: 0;
        }

        .navbar-brand-vans .brand-accent {
            color: var(--brand-volt);
            font-weight: 400;
        }

        /* Nav Links */
        .nav-link-vans {
            color: var(--text-secondary) !important;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 18px !important;
            border-radius: 8px;
            transition: var(--transition-smooth);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link-vans:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.03);
        }

        .nav-link-vans.active {
            color: var(--brand-volt) !important;
            background: rgba(212, 255, 0, 0.05);
            border: 1px solid var(--border-active);
        }

        /* ------------------------------------------------------------------
           BUTTONS & INPUT COMPONENT DESIGNS
        ------------------------------------------------------------------ */
        .btn-vans-action {
            background-color: var(--brand-volt);
            color: var(--brand-dark) !important;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 1px solid var(--brand-volt);
            padding: 12px 24px;
            border-radius: 8px;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(212, 255, 0, 0.15);
        }

        .btn-vans-action:hover {
            background-color: transparent;
            color: var(--brand-volt) !important;
            box-shadow: 0 4px 30px rgba(212, 255, 0, 0.25);
            transform: translateY(-1px);
        }

        /* Premium Form Control Utility */
        .form-control-premium {
            background: var(--bg-surface) !important;
            border: 1px solid var(--border-muted) !important;
            color: var(--text-main) !important;
            border-radius: 8px !important;
            padding: 14px 16px !important;
            font-size: 0.9rem;
            transition: var(--transition-smooth) !important;
        }

        .form-control-premium::placeholder {
            color: #475569;
        }

        .form-control-premium:focus {
            border-color: var(--brand-volt) !important;
            box-shadow: 0 0 0 3px rgba(212, 255, 0, 0.08) !important;
        }

        /* Hamburger Menu Icon Override */
        .custom-nav-toggler {
            padding: 4px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: transparent;
            border: none;
        }
        
        .custom-nav-toggler span {
            display: block;
            width: 22px;
            height: 2px;
            background-color: var(--text-main);
            transition: var(--transition-smooth);
        }
        
        .custom-nav-toggler:hover span {
            background-color: var(--brand-volt);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-vans sticky-top">
    <div class="container">
        <a class="navbar-brand navbar-brand-vans" href="index.php">
            <span class="brand-logo-mark"></span>
            <span>Vans<span class="brand-accent">Futsal</span></span>
        </a>
        
        <button class="custom-nav-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#vansMainNavigation" aria-controls="vansMainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <div class="collapse navbar-collapse" id="vansMainNavigation">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link nav-link-vans" href="index.php">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li
                <li class="nav-item">
                    <a class="nav-link nav-link-vans" href="booking.php">
                        <i class="bi bi-shield-shaded"></i> Explore Arenas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-vans" href="riwayat.php">
                        <i class="bi bi-receipt"></i> My Transactions
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-3 mt-lg-0">
                    <a href="booking.php" class="btn btn-vans-action">
                        Book Now <i class="bi bi-arrow-right-short fs-5"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT CONTAINER -->
<div class="container my-5 pt-2">