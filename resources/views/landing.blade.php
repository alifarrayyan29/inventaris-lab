<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMLAB — Sistem Inventaris Laboratorium TIK</title>
    <meta name="description" content="Sistem manajemen inventaris aset laboratorium komputer berbasis web. Kelola aset, unit barang, dan laporan perbaikan secara terpadu.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --violet-950: #2e1065;
            --violet-900: #4c1d95;
            --violet-700: #6d28d9;
            --violet-600: #7c3aed;
            --violet-500: #8b5cf6;
            --violet-400: #a78bfa;
            --violet-300: #c4b5fd;
            --amber-400:  #fbbf24;
            --amber-300:  #fcd34d;
            --white:      #ffffff;
            --gray-50:    #f9fafb;
            --gray-100:   #f3f4f6;
            --gray-600:   #4b5563;
            --gray-700:   #374151;
            --gray-900:   #111827;
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', system-ui, sans-serif; background: var(--white); color: var(--gray-900); overflow-x: hidden; }

        /* ─── NAVBAR ─── */
        .nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            padding: 1rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(255,255,255,.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(124,58,237,.08);
            transition: box-shadow .3s;
        }
        .nav.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .nav-brand { display: flex; align-items: center; gap: .6rem; text-decoration: none; }
        .nav-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(124,58,237,.35);
        }
        .nav-name { font-size: 1.1rem; font-weight: 900; letter-spacing: -.03em; color: var(--violet-700); }
        .nav-links { display: flex; align-items: center; gap: 2rem; }
        .nav-links a { text-decoration: none; font-size: .875rem; font-weight: 500; color: var(--gray-600); transition: color .2s; }
        .nav-links a:hover { color: var(--violet-600); }
        .btn-login {
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
            color: #fff; text-decoration: none;
            padding: .55rem 1.25rem; border-radius: 10px;
            font-size: .875rem; font-weight: 700;
            box-shadow: 0 4px 14px rgba(91,33,182,.3);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(91,33,182,.4); }

        /* ─── HERO ─── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #2e1065 0%, #4c1d95 35%, #7c3aed 70%, #5b21b6 100%);
            position: relative; overflow: hidden;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center; padding: 7rem 2rem 5rem;
        }
        .hero-orb {
            position: absolute; border-radius: 50%; pointer-events: none;
            animation: float 8s ease-in-out infinite;
        }
        .hero-orb-1 { width: 600px; height: 600px; background: rgba(255,255,255,.04); top: -200px; right: -200px; animation-delay: 0s; }
        .hero-orb-2 { width: 400px; height: 400px; background: rgba(245,158,11,.08); bottom: -150px; left: -100px; animation-delay: -3s; }
        .hero-orb-3 { width: 200px; height: 200px; background: rgba(255,255,255,.06); top: 20%; left: 10%; animation-delay: -6s; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-24px); } }

        .hero-badge {
            display: inline-flex; align-items: center; gap: .45rem;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
            color: var(--amber-300); font-size: .75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .1em;
            padding: .4rem 1rem; border-radius: 999px; margin-bottom: 1.75rem;
        }
        .hero-badge-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--amber-400); animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: .4; } }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 900; letter-spacing: -.04em; line-height: 1.05;
            color: #fff; margin-bottom: 1.5rem;
            position: relative; z-index: 1;
        }
        .hero h1 span { color: var(--amber-300); }

        .hero p {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: rgba(255,255,255,.7); line-height: 1.75;
            max-width: 600px; margin: 0 auto 2.5rem;
            position: relative; z-index: 1;
        }

        .hero-cta { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; position: relative; z-index: 1; }
        .btn-hero-primary {
            background: var(--amber-400); color: #1c0a00;
            text-decoration: none; padding: .9rem 2rem; border-radius: 12px;
            font-size: 1rem; font-weight: 800;
            box-shadow: 0 8px 24px rgba(245,158,11,.4);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 14px 32px rgba(245,158,11,.5); }
        .btn-hero-ghost {
            background: rgba(255,255,255,.1); color: #fff;
            border: 1.5px solid rgba(255,255,255,.3);
            text-decoration: none; padding: .9rem 2rem; border-radius: 12px;
            font-size: 1rem; font-weight: 700;
            backdrop-filter: blur(8px);
            transition: background .2s, border-color .2s;
        }
        .btn-hero-ghost:hover { background: rgba(255,255,255,.18); border-color: rgba(255,255,255,.5); }

        .hero-stats {
            display: flex; gap: 3rem; justify-content: center; flex-wrap: wrap;
            margin-top: 4rem; padding-top: 3rem;
            border-top: 1px solid rgba(255,255,255,.12);
            position: relative; z-index: 1;
        }
        .hero-stat { text-align: center; }
        .hero-stat-num { font-size: 2rem; font-weight: 900; color: #fff; letter-spacing: -.03em; }
        .hero-stat-label { font-size: .8rem; color: rgba(255,255,255,.55); font-weight: 500; margin-top: .2rem; text-transform: uppercase; letter-spacing: .06em; }

        /* ─── FEATURES ─── */
        .features { padding: 6rem 2rem; background: var(--gray-50); }
        .section-label {
            text-align: center; color: var(--violet-600);
            font-size: .75rem; font-weight: 800; text-transform: uppercase; letter-spacing: .12em;
            margin-bottom: .75rem;
        }
        .section-title {
            text-align: center; font-size: clamp(1.75rem, 4vw, 2.75rem);
            font-weight: 900; letter-spacing: -.03em; color: var(--gray-900);
            margin-bottom: .75rem;
        }
        .section-sub { text-align: center; color: var(--gray-600); font-size: 1rem; line-height: 1.7; max-width: 560px; margin: 0 auto 4rem; }

        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; max-width: 1100px; margin: 0 auto; }
        .feature-card {
            background: #fff; border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(124,58,237,.08);
            box-shadow: 0 2px 16px rgba(0,0,0,.04);
            transition: transform .2s, box-shadow .2s;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 12px 32px rgba(124,58,237,.12); }
        .feature-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-bottom: 1.25rem;
        }
        .fi-violet { background: #ede9fe; }
        .fi-amber  { background: #fef3c7; }
        .fi-green  { background: #dcfce7; }
        .fi-blue   { background: #dbeafe; }
        .fi-red    { background: #fee2e2; }
        .fi-teal   { background: #ccfbf1; }
        .feature-card h3 { font-size: 1.05rem; font-weight: 800; color: var(--gray-900); margin-bottom: .5rem; }
        .feature-card p  { font-size: .875rem; color: var(--gray-600); line-height: 1.65; }

        /* ─── HOW IT WORKS ─── */
        .how { padding: 6rem 2rem; }
        .how-steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto; }
        .how-step { text-align: center; padding: 1.5rem; }
        .step-num {
            width: 52px; height: 52px; border-radius: 50%;
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
            color: #fff; font-size: 1.25rem; font-weight: 900;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 6px 16px rgba(91,33,182,.3);
        }
        .how-step h3 { font-size: .975rem; font-weight: 700; color: var(--gray-900); margin-bottom: .4rem; }
        .how-step p  { font-size: .8rem; color: var(--gray-600); line-height: 1.6; }

        /* ─── CTA SECTION ─── */
        .cta {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, #2e1065, #5b21b6, #7c3aed);
            text-align: center; position: relative; overflow: hidden;
        }
        .cta::before {
            content: ''; position: absolute;
            width: 500px; height: 500px; border-radius: 50%;
            background: rgba(255,255,255,.04);
            top: -200px; right: -150px; pointer-events: none;
        }
        .cta h2 { font-size: clamp(1.75rem, 4vw, 3rem); font-weight: 900; color: #fff; letter-spacing: -.03em; margin-bottom: 1rem; }
        .cta p  { color: rgba(255,255,255,.7); font-size: 1.05rem; line-height: 1.7; max-width: 500px; margin: 0 auto 2.5rem; }

        /* ─── FOOTER ─── */
        .footer {
            background: var(--gray-900); color: rgba(255,255,255,.5);
            padding: 2rem; text-align: center; font-size: .825rem;
        }
        .footer strong { color: #fff; }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hero-stats { gap: 1.5rem; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="nav" id="navbar">
    <a class="nav-brand" href="#">
        <div class="nav-icon">🖥️</div>
        <span class="nav-name">SIMLAB</span>
    </a>
    <div class="nav-links">
        <a href="#features">Fitur</a>
        <a href="#how">Cara Kerja</a>
        <a href="/admin/login" class="btn-login">Masuk ke Panel →</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-orb hero-orb-3"></div>

    <div class="hero-badge">
        <span class="hero-badge-dot"></span>
        Sistem Inventaris Lab TIK
    </div>

    <h1>Kelola Aset Lab<br><span>Lebih Cerdas & Efisien</span></h1>

    <p>Platform manajemen inventaris modern untuk laboratorium komputer. Lacak kondisi setiap unit aset, kelola perbaikan, dan buat laporan analitik secara real-time.</p>

    <div class="hero-cta">
        <a href="/admin/login" class="btn-hero-primary">🚀 Masuk ke Dashboard</a>
        <a href="#features" class="btn-hero-ghost">Lihat Fitur ↓</a>
    </div>

    <div class="hero-stats">
        <div class="hero-stat">
            <div class="hero-stat-num">100%</div>
            <div class="hero-stat-label">Berbasis Web</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-num">Real-time</div>
            <div class="hero-stat-label">Status Aset</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-num">Multi-lab</div>
            <div class="hero-stat-label">Hak Akses</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-num">Auto</div>
            <div class="hero-stat-label">Laporan Analitik</div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
    <p class="section-label">✦ Fitur Unggulan</p>
    <h2 class="section-title">Semua yang Anda Butuhkan</h2>
    <p class="section-sub">Dari pelacakan aset per unit hingga laporan biaya perbaikan tahunan — semuanya dalam satu platform.</p>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon fi-violet">🏷️</div>
            <h3>Inventaris Per Unit</h3>
            <p>Setiap aset memiliki kode unik dan riwayat lengkap. Tidak ada lagi kebingungan "unit mana yang rusak?"</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon fi-amber">🔧</div>
            <h3>Manajemen Perbaikan</h3>
            <p>Lacak status perbaikan dari "Menunggu Teknisi" hingga "Selesai" dengan pencatatan biaya otomatis.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon fi-green">📊</div>
            <h3>Laporan Analitik</h3>
            <p>Dashboard interaktif dengan chart tren bulanan, aset termahal, dan deteksi unit paling sering rusak.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon fi-blue">🗺️</div>
            <h3>Tracking Lokasi</h3>
            <p>Pantau perpindahan aset antar laboratorium dengan riwayat lengkap beserta tanggal dan alasan pemindahan.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon fi-red">🛡️</div>
            <h3>Akses Per Lab</h3>
            <p>Pengurus hanya dapat mengakses data laboratorium mereka sendiri. Super admin mengawasi semua lab.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon fi-teal">⬇️</div>
            <h3>Export Laporan</h3>
            <p>Unduh data laporan perbaikan dalam format CSV yang bisa langsung dibuka di Excel untuk arsip.</p>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="how" id="how">
    <p class="section-label">✦ Cara Kerja</p>
    <h2 class="section-title">Mudah Digunakan</h2>
    <p class="section-sub">Alur kerja yang intuitif — dari pencatatan aset hingga laporan hanya dalam beberapa langkah.</p>

    <div class="how-steps">
        <div class="how-step">
            <div class="step-num">1</div>
            <h3>Daftarkan Aset</h3>
            <p>Input master barang dan buat unit fisik dengan kode unik per perangkat.</p>
        </div>
        <div class="how-step">
            <div class="step-num">2</div>
            <h3>Tandai Kerusakan</h3>
            <p>Saat ada unit rusak, ubah kondisinya dan buat laporan perbaikan.</p>
        </div>
        <div class="how-step">
            <div class="step-num">3</div>
            <h3>Proses & Selesaikan</h3>
            <p>Teknisi mengerjakan, update status dan biaya. Kondisi unit otomatis normal kembali.</p>
        </div>
        <div class="how-step">
            <div class="step-num">4</div>
            <h3>Analisis & Laporan</h3>
            <p>Lihat chart tren, evaluasi aset berisiko, dan export laporan untuk kepala lab.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <h2>Mulai Kelola Lab Anda Sekarang</h2>
    <p>Login ke panel admin dan rasakan kemudahan manajemen inventaris yang sesungguhnya.</p>
    <a href="/admin/login" class="btn-hero-primary">Masuk ke Dashboard →</a>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>© {{ date('Y') }} <strong>SIMLAB</strong> — Sistem Inventaris Laboratorium TIK. Dibuat untuk efisiensi manajemen aset lab.</p>
</footer>

<script>
    const nav = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 20);
    });
</script>
</body>
</html>
