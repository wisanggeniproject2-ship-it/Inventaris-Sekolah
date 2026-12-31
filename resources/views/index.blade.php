
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Sekolah - Beranda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            height: 65px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
        }

        .brand img {
            width: 36px;
            height: 36px;
            object-fit: contain;
            background: white;
            padding: 3px;
            border-radius: 9px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-menu a {
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-menu a:hover {
            opacity: .75;
        }

        .login-btn {
            background: white;
            color: #2563eb !important;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600 !important;
        }

        /* HERO */
        .container {
            max-width: 1120px;
            width: 84%;
            margin: auto;
        }

        .hero {
            min-height: 440px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            padding: 65px 0;
        }

        .hero-content {
            flex: 1;
        }

        .hero-content h1 {
            font-size: 38px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -1.3px;
            margin-bottom: 18px;
        }

        .hero-content h1 span {
            color: #2563eb;
        }

        .hero-content p {
            font-size: 14px;
            line-height: 1.8;
            color: #64748b;
            max-width: 540px;
            margin-bottom: 22px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 19px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border: 1px solid #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-outline {
            background: white;
            color: #2563eb;
            border: 1px solid #2563eb;
        }

        .btn-outline:hover {
            background: #eff6ff;
        }

        .hero-note {
            font-size: 11px !important;
            margin-top: 20px;
            color: #94a3b8 !important;
        }

        /* DASHBOARD ILLUSTRATION */
        .hero-visual {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .dashboard {
            width: 100%;
            max-width: 390px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(37, 99, 235, .06);
        }

        .dashboard-inner {
            background: white;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,.04);
        }

        .dashboard-header {
            height: 43px;
            background: #2563eb;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 15px;
        }

        .dot {
            width: 10px;
            height: 10px;
            background: #bfdbfe;
            border-radius: 50%;
        }

        .dashboard-body {
            padding: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .stat {
            background: #eff6ff;
            padding: 13px 9px;
            border-radius: 8px;
        }

        .stat strong {
            display: block;
            font-size: 21px;
            margin-bottom: 5px;
            color: #2563eb;
        }

        .stat:nth-child(2) strong {
            color: #16a34a;
        }

        .stat small {
            color: #64748b;
            font-size: 9px;
        }

        .stat.qr strong {
            color: #1e293b;
            font-size: 17px;
        }

        .progress-list {
            margin-top: 20px;
        }

        .progress {
            height: 10px;
            background: #eff6ff;
            border-radius: 20px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .progress span {
            display: block;
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .progress:nth-child(2) span {
            background: #93c5fd;
        }

        .progress:nth-child(3) span {
            background: #bfdbfe;
        }

        /* SECTION */
        section {
            padding: 35px 0;
        }

        .section-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 22px;
            letter-spacing: -.5px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .feature-card {
            background: white;
            padding: 23px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(37,99,235,.07);
            border-color: #bfdbfe;
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 12px;
            line-height: 1.7;
            color: #64748b;
        }

        /* FLOW */
        .flow-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .flow-card {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 20px;
            border-radius: 12px;
        }

        .flow-number {
            width: 30px;
            height: 30px;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .flow-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .flow-card p {
            font-size: 11px;
            line-height: 1.7;
            color: #64748b;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px 15px;
            color: #94a3b8;
            font-size: 11px;
            border-top: 1px solid #e2e8f0;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .container {
                width: 90%;
            }

            .hero {
                gap: 30px;
            }

            .hero-content h1 {
                font-size: 30px;
            }

            .flow-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 0 5%;
                height: 60px;
            }

            .brand {
                font-size: 12px;
                gap: 7px;
            }

            .brand img {
                width: 30px;
                height: 30px;
            }

            .nav-menu {
                gap: 12px;
            }

            .nav-menu a {
                font-size: 10px;
            }

            .nav-menu a:nth-child(2),
            .nav-menu a:nth-child(3) {
                display: none;
            }

            .login-btn {
                padding: 9px 13px;
            }

            .hero {
                flex-direction: column;
                align-items: stretch;
                padding: 55px 0 35px;
                gap: 35px;
            }

            .hero-content h1 {
                font-size: 30px;
            }

            .hero-content p {
                font-size: 13px;
            }

            .dashboard {
                padding: 20px;
            }

            .section-title {
                font-size: 21px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .flow-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .flow-card {
                padding: 15px;
            }
        }

        @media (max-width: 380px) {
            .flow-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('images/logo sklh.jpeg') }}" alt="Logo Sekolah">
            <span>Inventaris Sekolah</span>
        </a>

        <nav class="nav-menu">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="#fitur">Fitur</a>
            <a href="#alur">Alur</a>
            <a href="{{ url('/login') }}" class="login-btn">Login</a>
        </nav>

    </header>

    <main>

        <!-- HERO SECTION -->
        <div class="container">

            <section class="hero">

                <div class="hero-content">

                    <h1>
                        Sistem Informasi
                        <span>Inventaris Sekolah</span>
                    </h1>

                    <p>
                        Kelola inventaris sekolah dengan lebih mudah:
                        data barang, peminjaman, pengembalian, perawatan,
                        dan laporan dalam satu tempat.
                    </p>

                    <div class="hero-buttons">

                        <a href="{{ url('/login') }}" class="btn btn-primary">
                            Masuk untuk Meminjam
                        </a>

                        <a href="#fitur" class="btn btn-outline">
                            Lihat Fitur
                        </a>

                    </div>

                    <p class="hero-note">
                        248 aset tercatat · 201 tersedia untuk dipinjam · SMA Negeri 1
                    </p>

                </div>

                <!-- ILUSTRASI DASHBOARD -->
                <div class="hero-visual">

                    <div class="dashboard">

                        <div class="dashboard-inner">

                            <div class="dashboard-header">
                                <span class="dot"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </div>

                            <div class="dashboard-body">

                                <div class="stats">

                                    <div class="stat">
                                        <strong>248</strong>
                                        <small>Total aset</small>
                                    </div>

                                    <div class="stat">
                                        <strong>201</strong>
                                        <small>Tersedia</small>
                                    </div>

                                    <div class="stat qr">
                                        <strong>QR</strong>
                                        <small>Kode unik</small>
                                    </div>

                                </div>

                                <div class="progress-list">

                                    <div class="progress">
                                        <span style="width: 65%"></span>
                                    </div>

                                    <div class="progress">
                                        <span style="width: 42%"></span>
                                    </div>

                                    <div class="progress">
                                        <span style="width: 27%"></span>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <!-- FITUR -->
            <section id="fitur">

                <h2 class="section-title">
                    Yang bisa dilakukan
                </h2>

                <div class="feature-grid">

                    <div class="feature-card">

                        <div class="feature-icon">▣</div>

                        <h3>Data Barang</h3>

                        <p>
                            Setiap aset punya kode inventaris dan QR Code
                            unik, lengkap dengan kategori, ruangan, kondisi,
                            status, dan foto.
                        </p>

                    </div>

                    <div class="feature-card">

                        <div class="feature-icon">⇄</div>

                        <h3>Peminjaman</h3>

                        <p>
                            Ajukan dari katalog, diperiksa staf, disetujui
                            Waka Sarpras, lalu form dicetak.
                        </p>

                    </div>

                    <div class="feature-card">

                        <div class="feature-icon">▤</div>

                        <h3>Laporan</h3>

                        <p>
                            Riwayat peminjaman, data aset, dan perawatan
                            dapat dicetak atau diunduh ke Excel.
                        </p>

                    </div>

                </div>

            </section>

            <!-- ALUR PEMINJAMAN -->
            <section id="alur">

                <h2 class="section-title">
                    Alur peminjaman
                </h2>

                <div class="flow-grid">

                    <div class="flow-card">

                        <div class="flow-number">1</div>

                        <h3>Ajukan</h3>

                        <p>
                            Pilih barang, tanggal, dan jam di katalog.
                        </p>

                    </div>

                    <div class="flow-card">

                        <div class="flow-number">2</div>

                        <h3>Periksa</h3>

                        <p>
                            Staf Sarpras memeriksa pengajuan.
                        </p>

                    </div>

                    <div class="flow-card">

                        <div class="flow-number">3</div>

                        <h3>Setujui & tanda tangan</h3>

                        <p>
                            Waka Sarpras menyetujui, diketahui
                            Kepala Sekolah.
                        </p>

                    </div>

                    <div class="flow-card">

                        <div class="flow-number">4</div>

                        <h3>Pinjam & kembalikan</h3>

                        <p>
                            Barang diserahkan, dikembalikan,
                            dan diperiksa.
                        </p>

                    </div>

                </div>

            </section>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Inventaris Sekolah. Semua hak dilindungi.
    </footer>

</body>
</html>
