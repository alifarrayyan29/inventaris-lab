<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>SIMLAB — Sistem Inventaris Laboratorium</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;color:#1f2937;overflow-x:hidden}
a{text-decoration:none}
img{max-width:100%}

/* COLORS */
:root{
  --p:#5b21b6;--p2:#7c3aed;--p3:#ede9fe;--p4:#f5f3ff;
  --yellow:#f59e0b;--yellow2:#fcd34d;
  --dark:#1f2937;--muted:#6b7280;--white:#fff;
}

/* NAV */
nav{background:var(--p);padding:1rem 5%;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
.logo{color:#fff;font-weight:800;font-size:1.3rem;display:flex;align-items:center;gap:.5rem}
.logo-box{background:rgba(255,255,255,.2);border-radius:8px;padding:.3rem .6rem;font-size:1rem}
.nav-links{display:flex;gap:1.75rem;list-style:none}
.nav-links a{color:rgba(255,255,255,.8);font-size:.875rem;font-weight:500;transition:.2s}
.nav-links a:hover{color:#fff}
.btn-yellow{background:var(--yellow);color:#1f2937;padding:.5rem 1.2rem;border-radius:8px;font-weight:700;font-size:.875rem;transition:.2s}
.btn-yellow:hover{background:var(--yellow2);transform:translateY(-1px)}
.btn-purple{background:var(--p2);color:#fff;padding:.6rem 1.4rem;border-radius:8px;font-weight:700;font-size:.9rem;transition:.2s;display:inline-block}
.btn-purple:hover{background:var(--p);transform:translateY(-2px);box-shadow:0 8px 20px rgba(91,33,182,.35)}
.btn-outline{border:2px solid var(--p2);color:var(--p2);padding:.55rem 1.3rem;border-radius:8px;font-weight:600;font-size:.9rem;transition:.2s;display:inline-block;margin-left:.75rem}
.btn-outline:hover{background:var(--p3)}

/* HERO */
.hero{background:linear-gradient(135deg,var(--p) 60%,var(--p2));padding:5rem 5% 3rem;display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center;min-height:88vh;position:relative;overflow:hidden}
.hero::after{content:'';position:absolute;right:-80px;bottom:-80px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,.05)}
.hero::before{content:'';position:absolute;right:200px;top:-40px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.05)}
.hero-text{position:relative;z-index:2}
.hero-eyebrow{color:var(--yellow2);font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:1rem}
.hero h1{color:#fff;font-size:clamp(2.2rem,4.5vw,3.5rem);font-weight:900;line-height:1.1;margin-bottom:1.25rem;letter-spacing:-.02em}
.hero p{color:rgba(255,255,255,.75);font-size:1rem;line-height:1.7;margin-bottom:2rem;max-width:440px}
.hero-btns{display:flex;gap:1rem;flex-wrap:wrap}
.btn-hero{background:var(--yellow);color:#1f2937;padding:.85rem 2rem;border-radius:10px;font-weight:800;font-size:1rem;transition:.3s;display:inline-flex;align-items:center;gap:.5rem}
.btn-hero:hover{background:var(--yellow2);transform:translateY(-3px);box-shadow:0 12px 30px rgba(245,158,11,.4)}
.btn-hero2{background:rgba(255,255,255,.15);color:#fff;padding:.85rem 1.75rem;border-radius:10px;font-weight:600;font-size:1rem;border:1px solid rgba(255,255,255,.3);transition:.2s;display:inline-flex;align-items:center;gap:.5rem}
.btn-hero2:hover{background:rgba(255,255,255,.25)}
.hero-visual{display:flex;justify-content:center;align-items:center;position:relative}
.hero-illus{width:100%;max-width:420px;background:rgba(255,255,255,.1);border-radius:24px;padding:2.5rem;display:flex;flex-direction:column;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.15);backdrop-filter:blur(10px)}
.hero-icon-big{font-size:5rem;margin-bottom:1rem;animation:float 3s ease-in-out infinite}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
.hero-illus h3{color:#fff;font-weight:700;font-size:1.1rem;text-align:center;margin-bottom:.5rem}
.hero-illus p{color:rgba(255,255,255,.6);font-size:.8rem;text-align:center}
.hero-badge-row{display:flex;gap:.75rem;margin-top:1.5rem;flex-wrap:wrap;justify-content:center}
.hero-badge{background:rgba(255,255,255,.15);color:#fff;padding:.35rem .85rem;border-radius:100px;font-size:.75rem;font-weight:600;border:1px solid rgba(255,255,255,.2)}

/* FEATURE STRIP */
.strip{background:var(--p3);padding:1.25rem 5%;display:flex;gap:3rem;justify-content:center;flex-wrap:wrap;border-top:1px solid #ddd6fe;border-bottom:1px solid #ddd6fe}
.strip-item{display:flex;align-items:center;gap:.6rem;color:var(--p);font-weight:600;font-size:.875rem}

/* SECTION 2 — split white */
.split{padding:5rem 5%;display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;max-width:1200px;margin:0 auto}
.split.reverse{direction:rtl}.split.reverse > *{direction:ltr}
.split-img{border-radius:20px;overflow:hidden;background:var(--p3);display:flex;align-items:center;justify-content:center;height:340px;position:relative}
.split-img-inner{font-size:6rem;position:relative}
.split-deco{position:absolute;width:200px;height:200px;border-radius:50%;background:linear-gradient(135deg,var(--p2),#a78bfa);opacity:.15;top:-30px;left:-30px}
.eyebrow{color:var(--p2);font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.75rem}
.split h2{font-size:clamp(1.8rem,3vw,2.4rem);font-weight:800;margin-bottom:1rem;letter-spacing:-.02em;line-height:1.2}
.split p{color:var(--muted);line-height:1.7;margin-bottom:1.5rem}
.link-purple{color:var(--p2);font-weight:600;font-size:.9rem;display:inline-flex;align-items:center;gap:.3rem;transition:.2s}
.link-purple:hover{gap:.6rem}

/* CARDS 3-COL */
.cards-section{padding:4rem 5%;background:#fff}
.section-head{text-align:center;margin-bottom:3rem}
.section-head .eyebrow{justify-content:center;display:block}
.section-head h2{font-size:clamp(1.8rem,3vw,2.4rem);font-weight:800;margin-bottom:.75rem}
.section-head p{color:var(--muted);max-width:500px;margin:0 auto;line-height:1.6}
.cards-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;max-width:1100px;margin:0 auto}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:2rem;transition:.3s;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.card:hover{transform:translateY(-6px);box-shadow:0 20px 40px rgba(91,33,182,.12);border-color:#ddd6fe}
.card-icon{width:48px;height:48px;border-radius:12px;background:var(--p3);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:1.25rem}
.card h3{font-size:1rem;font-weight:700;margin-bottom:.5rem;color:var(--dark)}
.card p{color:var(--muted);font-size:.875rem;line-height:1.6}

/* GALLERY SECTION */
.gallery-section{padding:4rem 5%;background:var(--p4)}
.gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;max-width:1100px;margin:2.5rem auto 0}
.gallery-card{border-radius:16px;overflow:hidden;background:var(--p3);height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative;transition:.3s;cursor:pointer;border:2px solid transparent}
.gallery-card:hover{transform:translateY(-4px);border-color:var(--p2);box-shadow:0 12px 30px rgba(91,33,182,.15)}
.gallery-card-icon{font-size:3.5rem;margin-bottom:.75rem}
.gallery-card h4{font-weight:700;color:var(--p);font-size:.95rem}
.gallery-card p{color:var(--muted);font-size:.8rem;text-align:center;padding:0 1rem;margin-top:.3rem}

/* PURPLE CTA SECTION */
.cta-section{background:linear-gradient(135deg,var(--p),var(--p2));padding:5rem 5%;text-align:center}
.cta-section .eyebrow{color:var(--yellow2);display:block;margin-bottom:.75rem}
.cta-section h2{color:#fff;font-size:clamp(1.8rem,3.5vw,2.8rem);font-weight:900;margin-bottom:1rem;letter-spacing:-.02em}
.cta-section>p{color:rgba(255,255,255,.7);margin-bottom:3rem;font-size:1rem}
.cta-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;max-width:900px;margin:0 auto}
.cta-card{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:16px;padding:2rem;text-align:center;transition:.3s;backdrop-filter:blur(10px)}
.cta-card:hover{background:rgba(255,255,255,.2);transform:translateY(-4px)}
.cta-card-icon{font-size:2.5rem;margin-bottom:1rem}
.cta-card h4{color:#fff;font-weight:700;margin-bottom:.4rem;font-size:1rem}
.cta-card p{color:rgba(255,255,255,.65);font-size:.8rem;line-height:1.5}

/* TEAM / USERS */
.team-section{padding:5rem 5%;background:#fff}
.team-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;max-width:900px;margin:2.5rem auto 0}
.team-card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:1.75rem;display:flex;gap:1rem;align-items:flex-start;transition:.3s}
.team-card:hover{box-shadow:0 12px 30px rgba(91,33,182,.1);border-color:#ddd6fe}
.avatar{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--p),var(--p2));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem;flex-shrink:0}
.team-info h4{font-weight:700;font-size:.95rem;margin-bottom:.2rem}
.team-info span{color:var(--p2);font-size:.75rem;font-weight:600;display:block;margin-bottom:.5rem}
.team-info p{color:var(--muted);font-size:.8rem;line-height:1.5}

/* FINAL CTA */
.final-cta{padding:5rem 5%;background:var(--p4);text-align:center}
.final-cta h2{font-size:clamp(1.8rem,3.5vw,2.5rem);font-weight:900;margin-bottom:1rem}
.final-cta p{color:var(--muted);margin-bottom:2rem;max-width:500px;margin-left:auto;margin-right:auto}

/* FOOTER */
footer{background:var(--p);color:rgba(255,255,255,.7);padding:2.5rem 5%;display:flex;justify-content:space-between;align-items:center;flex-wrap:gap;gap:1rem}
.footer-logo{color:#fff;font-weight:800;font-size:1.1rem}
.footer-links{display:flex;gap:1.5rem;list-style:none}
.footer-links a{color:rgba(255,255,255,.6);font-size:.85rem;transition:.2s}
.footer-links a:hover{color:#fff}
.footer-copy{font-size:.8rem}

/* RESPONSIVE */
@media(max-width:900px){
  .hero{grid-template-columns:1fr;text-align:center;padding-bottom:4rem}
  .hero-visual{display:none}
  .hero p{margin-left:auto;margin-right:auto}
  .hero-btns{justify-content:center}
  .split,.split.reverse{grid-template-columns:1fr;direction:ltr}
  .split.reverse .split-img{order:-1}
  .cards-grid,.cta-cards,.team-grid{grid-template-columns:1fr 1fr}
  .gallery-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:600px){
  nav .nav-links{display:none}
  .cards-grid,.cta-cards,.team-grid,.gallery-grid{grid-template-columns:1fr}
  .strip{gap:1.5rem}
  footer{flex-direction:column;text-align:center}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav id="nav">
  <div class="logo">
    <span class="logo-box">🖥️</span>
    SIMLAB
  </div>
  <ul class="nav-links">
    <li><a href="#fitur">Fitur</a></li>
    <li><a href="#cara-kerja">Cara Kerja</a></li>
    <li><a href="#modul">Modul</a></li>
    <li><a href="#tim">Hak Akses</a></li>
  </ul>
  <a href="/admin" class="btn-yellow">Masuk Panel →</a>
</nav>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-text">
    <p class="hero-eyebrow">✦ Sistem Inventaris Digital</p>
    <h1>Kelola Aset Lab<br>dengan Sistem<br>yang Terukur</h1>
    <p>Platform inventaris terpusat untuk seluruh laboratorium TIK. Pantau kondisi, lacak perbaikan, dan kendalikan seluruh aset dalam satu admin panel.</p>
    <div class="hero-btns">
      <a href="/admin" class="btn-hero">🚀 Buka Admin Panel</a>
      <a href="#fitur" class="btn-hero2">Lihat Fitur ↓</a>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-illus">
      <div class="hero-icon-big">🖥️</div>
      <h3>Inventaris Lab TIK</h3>
      <p>Semua aset terpantau real-time</p>
      <div class="hero-badge-row">
        <span class="hero-badge">📦 Aset Tetap</span>
        <span class="hero-badge">🔧 Perbaikan</span>
        <span class="hero-badge">📊 Laporan</span>
      </div>
    </div>
  </div>
</section>

<!-- STRIP -->
<div class="strip">
  <div class="strip-item">✓ Tracking Per Unit</div>
  <div class="strip-item">✓ Multi-Lab</div>
  <div class="strip-item">✓ Laporan Otomatis</div>
  <div class="strip-item">✓ Riwayat Lengkap</div>
  <div class="strip-item">✓ Multi-Role Akses</div>
</div>

<!-- SPLIT SECTION 1 -->
<section style="background:#fff;padding:1rem 0" id="cara-kerja">
  <div class="split">
    <div class="split-img">
      <div class="split-deco"></div>
      <div class="split-img-inner">📋</div>
    </div>
    <div>
      <span class="eyebrow">Cara Kerja</span>
      <h2>Daftarkan Barang &amp; Unit Fisiknya</h2>
      <p>Tambahkan template barang di Master Barang, lalu daftarkan setiap unit fisik dengan kode unik seperti <strong>AC-LAB1-001</strong> dan <strong>AC-LAB1-002</strong>. Kondisi dipantau per unit, bukan per stok.</p>
      <a href="/admin/barangs" class="link-purple">Buka Master Barang →</a>
    </div>
  </div>
  <div class="split reverse" style="max-width:1200px;margin:0 auto;padding:0 5% 5rem">
    <div class="split-img">
      <div class="split-img-inner">🔧</div>
    </div>
    <div>
      <span class="eyebrow">Manajemen Perbaikan</span>
      <h2>Laporan Rusak Langsung ke Teknisi</h2>
      <p>Saat unit dilaporkan rusak, kondisinya otomatis berubah ke "Sedang Diperbaiki" dan masuk antrian. Setelah selesai, kondisi unit kembali Normal secara otomatis.</p>
      <a href="/admin/perbaikans" class="link-purple">Buka Laporan Perbaikan →</a>
    </div>
  </div>
</section>

<!-- 3 CARDS -->
<section class="cards-section" id="fitur">
  <div class="section-head">
    <span class="eyebrow">Fitur Unggulan</span>
    <h2>Semua yang Dibutuhkan<br>Lab Komputer</h2>
    <p>Dirancang untuk efisiensi pengelolaan aset laboratorium yang akuntabel dan transparan.</p>
  </div>
  <div class="cards-grid">
    <div class="card">
      <div class="card-icon">📦</div>
      <h3>Master Barang</h3>
      <p>Katalog terpusat untuk semua jenis barang. Bedakan aset tetap (PC, AC) dari barang habis pakai (tinta, kabel).</p>
    </div>
    <div class="card">
      <div class="card-icon">🏷️</div>
      <h3>Unit Aset Individual</h3>
      <p>Setiap unit fisik punya identitas unik. AC-001 dan AC-002 dikelola terpisah — tahu pasti mana yang rusak.</p>
    </div>
    <div class="card">
      <div class="card-icon">🔄</div>
      <h3>Mutasi Antar Lab</h3>
      <p>Pindahkan aset antar laboratorium dengan log audit permanen. Akses pengurus ikut otomatis sesuai lokasi baru.</p>
    </div>
  </div>
</section>

<!-- GALLERY / MODUL -->
<section class="gallery-section" id="modul">
  <div class="section-head">
    <span class="eyebrow">Modul Sistem</span>
    <h2>Kelola Semua dari Satu Panel</h2>
    <p>Admin panel Filament yang intuitif dengan navigasi terstruktur per modul.</p>
  </div>
  <div class="gallery-grid">
    <div class="gallery-card">
      <div class="gallery-card-icon">📊</div>
      <h4>Laporan Maintenance</h4>
      <p>Top 10 aset termahal &amp; paling sering rusak per tahun</p>
    </div>
    <div class="gallery-card">
      <div class="gallery-card-icon">🔁</div>
      <h4>Riwayat Stok</h4>
      <p>Catat barang masuk/keluar untuk habis pakai secara otomatis</p>
    </div>
    <div class="gallery-card">
      <div class="gallery-card-icon">📋</div>
      <h4>Riwayat Mutasi</h4>
      <p>Audit log permanen setiap perpindahan unit antar laboratorium</p>
    </div>
  </div>
</section>

<!-- CTA SECTION PURPLE -->
<section class="cta-section">
  <span class="eyebrow">Kenapa SIMLAB?</span>
  <h2>Satu Sistem untuk<br>Semua Kebutuhan Lab</h2>
  <p>Dari pencatatan hingga laporan analitik, semua tersedia dalam satu platform.</p>
  <div class="cta-cards">
    <div class="cta-card">
      <div class="cta-card-icon">🎯</div>
      <h4>Akurat Per Unit</h4>
      <p>Tidak ada lagi kebingungan "stok 2 unit" — setiap unit terlacak secara individual.</p>
    </div>
    <div class="cta-card">
      <div class="cta-card-icon">⚡</div>
      <h4>Otomatis &amp; Cerdas</h4>
      <p>Kondisi unit berubah otomatis saat perbaikan dibuat atau diselesaikan.</p>
    </div>
    <div class="cta-card">
      <div class="cta-card-icon">🔒</div>
      <h4>Akses Terkontrol</h4>
      <p>Pengurus hanya akses labnya sendiri. Super Admin pantau semua laboratorium.</p>
    </div>
  </div>
</section>

<!-- HAK AKSES -->
<section class="team-section" id="tim">
  <div class="section-head">
    <span class="eyebrow">Hak Akses</span>
    <h2>Siapa yang Bisa Akses Apa?</h2>
    <p>Sistem role berbasis lokasi yang aman dan terisolasi per laboratorium.</p>
  </div>
  <div class="team-grid">
    <div class="team-card">
      <div class="avatar">SA</div>
      <div class="team-info">
        <h4>Super Admin</h4>
        <span>admin@lab.id</span>
        <p>Akses penuh ke semua lab, bisa pindahkan aset antar ruangan, lihat semua laporan.</p>
      </div>
    </div>
    <div class="team-card">
      <div class="avatar">L1</div>
      <div class="team-info">
        <h4>Pengurus Lab 1</h4>
        <span>lab1@lab.id</span>
        <p>Kelola barang, lapor kerusakan, dan catat stok — khusus di Lab Komputer 1 saja.</p>
      </div>
    </div>
    <div class="team-card">
      <div class="avatar">L2</div>
      <div class="team-info">
        <h4>Pengurus Lab 2</h4>
        <span>lab2@lab.id</span>
        <p>Kelola barang, lapor kerusakan, dan catat stok — khusus di Lab Komputer 2 saja.</p>
      </div>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="final-cta">
  <h2>Siap Mulai Inventarisasi? 🚀</h2>
  <p>Login ke admin panel dan mulai kelola aset laboratorium dengan sistem yang terstruktur.</p>
  <a href="/admin" class="btn-purple">Masuk ke Admin Panel</a>
  <a href="#fitur" class="btn-outline">Pelajari Fitur</a>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">🖥️ SIMLAB</div>
  <ul class="footer-links">
    <li><a href="#fitur">Fitur</a></li>
    <li><a href="#modul">Modul</a></li>
    <li><a href="/admin">Admin Panel</a></li>
  </ul>
  <p class="footer-copy">© 2026 SIMLAB · Sistem Inventaris Lab TIK</p>
</footer>

<script>
gsap.registerPlugin(ScrollTrigger);

// Hero
gsap.from('.hero-text > *', {opacity:0, y:40, duration:.7, stagger:.12, ease:'power3.out', delay:.1});
gsap.from('.hero-illus', {opacity:0, x:60, duration:.9, ease:'power3.out', delay:.3});

// Strip
gsap.from('.strip-item', {opacity:0, y:20, stagger:.08, duration:.5, ease:'power2.out',
  scrollTrigger:{trigger:'.strip', start:'top 85%'}});

// Scroll reveals
document.querySelectorAll('.card,.gallery-card,.cta-card,.team-card,.split').forEach((el, i) => {
  gsap.from(el, {
    scrollTrigger:{trigger:el, start:'top 88%'},
    opacity:0, y:40, duration:.65, delay:(i%3)*.1, ease:'power2.out'
  });
});

// Section headings
document.querySelectorAll('.section-head').forEach(el => {
  gsap.from(el, {
    scrollTrigger:{trigger:el, start:'top 88%'},
    opacity:0, y:30, duration:.6, ease:'power2.out'
  });
});
</script>
</body>
</html>
