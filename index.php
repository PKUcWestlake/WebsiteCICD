<?php
$pageTitle = 'LombaKita — Ruang Prestasi dan Inovasi';
$events = [
    ['number' => '01', 'category' => 'KOMPETISI TEKNOLOGI', 'title' => 'Innovation Challenge', 'description' => 'Wujudkan ide kreatif menjadi solusi digital yang berdampak.', 'date' => 'Pendaftaran segera dibuka', 'tag' => 'INOVASI'],
    ['number' => '02', 'category' => 'KOMPETISI AKADEMIK', 'title' => 'Academic Competition', 'description' => 'Uji kemampuan, perluas wawasan, dan raih pengalaman baru.', 'date' => 'Terbuka untuk peserta', 'tag' => 'AKADEMIK'],
    ['number' => '03', 'category' => 'KOMPETISI KREATIF', 'title' => 'Creative Showcase', 'description' => 'Tempat untuk menampilkan karya dan kreativitas terbaikmu.', 'date' => 'Pantau informasi terbaru', 'tag' => 'KREATIVITAS'],
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Portal informasi lomba, kompetisi, dan pengembangan prestasi. Dibangun sebagai aplikasi contoh untuk simulasi deployment CI/CD.">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    :root { --navy:#101b35; --blue:#4f6cff; --mint:#c9f7df; --paper:#f6f7fb; --ink:#17213b; --muted:#68728a; --line:#e5e8f1; --white:#fff; }
    * { box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body { margin:0; background:var(--paper); color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
    a { color:inherit; text-decoration:none; }
    .wrap { width:min(1160px, calc(100% - 44px)); margin-inline:auto; }
    .topline { height:5px; background:linear-gradient(90deg,var(--blue) 0 62%,#8ce8c0 62% 100%); }
    header { position:sticky; top:0; z-index:10; background:rgba(255,255,255,.92); backdrop-filter:blur(14px); border-bottom:1px solid rgba(229,232,241,.85); }
    .nav { min-height:78px; display:flex; align-items:center; justify-content:space-between; gap:24px; }
    .brand { display:flex; align-items:center; gap:11px; font-weight:850; letter-spacing:-.05em; font-size:21px; }
    .brandmark { display:grid; place-items:center; width:39px; height:39px; border-radius:13px; color:white; background:var(--blue); box-shadow:0 7px 18px #4f6cff40; font-size:17px; }
    .brand small { display:block; font-size:9px; letter-spacing:.16em; color:var(--muted); margin-top:2px; font-weight:750; }
    .navlinks { display:flex; align-items:center; gap:30px; color:#535d75; font-size:13px; font-weight:700; }
    .navlinks a:hover { color:var(--blue); }
    .nav-cta,.btn { display:inline-flex; justify-content:center; align-items:center; gap:9px; border-radius:12px; padding:13px 18px; background:var(--blue); color:white; font-size:13px; font-weight:800; border:1px solid var(--blue); transition:transform .2s,box-shadow .2s; }
    .nav-cta:hover,.btn:hover { transform:translateY(-2px); box-shadow:0 10px 22px #4f6cff35; }
    .menu-toggle { display:none; background:white; border:1px solid var(--line); border-radius:11px; width:43px; height:43px; font-size:22px; color:var(--ink); cursor:pointer; }
    .hero { overflow:hidden; position:relative; padding:78px 0 72px; background:var(--navy); color:white; }
    .hero:before { content:""; position:absolute; width:530px; height:530px; border-radius:50%; border:1px solid #ffffff16; right:-100px; top:-210px; box-shadow:0 0 0 50px #ffffff05,0 0 0 100px #ffffff04; }
    .hero:after { content:""; position:absolute; width:300px; height:300px; background:#4f6cff30; filter:blur(70px); right:15%; bottom:-190px; border-radius:50%; }
    .hero-grid { position:relative; z-index:1; display:grid; grid-template-columns:1.08fr .92fr; align-items:center; gap:54px; }
    .eyebrow { display:inline-flex; align-items:center; gap:9px; padding:8px 12px; border:1px solid #ffffff27; border-radius:999px; color:#d5dcff; font-size:10px; letter-spacing:.15em; font-weight:800; }
    .dot { width:7px; height:7px; border-radius:50%; background:#8ce8c0; box-shadow:0 0 0 4px #8ce8c020; }
    h1 { font-size:clamp(42px,5.4vw,70px); line-height:1.04; letter-spacing:-.065em; margin:24px 0 20px; max-width:660px; }
    h1 span { color:var(--mint); }
    .hero-copy { max-width:510px; color:#c0c8dc; font-size:16px; line-height:1.8; margin:0 0 30px; }
    .hero-actions { display:flex; flex-wrap:wrap; gap:12px; }
    .btn-light { background:var(--mint); color:#10243a; border-color:var(--mint); }
    .btn-outline { background:transparent; color:white; border-color:#ffffff45; }
    .hero-note { display:flex; gap:13px; align-items:center; margin-top:30px; color:#aeb8d0; font-size:11px; }
    .avatar-stack { display:flex; padding-left:4px; }
    .avatar { width:28px; height:28px; margin-left:-5px; display:grid; place-items:center; border:2px solid var(--navy); border-radius:50%; background:#e2e8ff; color:#283b79; font-size:10px; font-weight:900; }
    .hero-art { position:relative; min-height:360px; display:grid; place-items:center; }
    .art-card { width:min(100%,390px); padding:23px; border:1px solid #ffffff26; background:linear-gradient(145deg,#ffffff18,#ffffff08); border-radius:27px; transform:rotate(2deg); box-shadow:0 28px 80px #0000002b; }
    .art-top { display:flex; justify-content:space-between; align-items:center; color:#d6ddf1; font-size:10px; letter-spacing:.12em; font-weight:800; }
    .live { background:#8ce8c020; color:var(--mint); border-radius:30px; padding:7px 10px; letter-spacing:.04em; }
    .art-graphic { position:relative; height:190px; margin:20px 0; border-radius:18px; overflow:hidden; background:linear-gradient(135deg,#536dff,#7e87ff 48%,#a4f0d2); }
    .art-graphic:before,.art-graphic:after { content:""; position:absolute; border:1px solid #ffffff65; border-radius:50%; width:200px; height:200px; top:30px; left:50%; transform:translateX(-50%); }
    .art-graphic:after { width:140px; height:140px; top:60px; }
    .trophy { position:absolute; z-index:1; inset:0; display:grid; place-items:center; font-size:94px; filter:drop-shadow(0 12px 10px #1b266b40); }
    .art-bottom { display:flex; align-items:center; justify-content:space-between; gap:14px; }
    .art-bottom strong { display:block; font-size:16px; letter-spacing:-.03em; }
    .art-bottom small { color:#bdc7e0; display:block; margin-top:5px; font-size:11px; }
    .round-arrow { display:grid; place-items:center; width:40px; height:40px; border-radius:50%; background:var(--mint); color:var(--navy); font-size:20px; }
    .float-chip { position:absolute; right:-5px; bottom:24px; background:white; color:var(--ink); padding:14px 16px; border-radius:15px; box-shadow:0 15px 35px #0003; font-size:11px; font-weight:800; transform:rotate(-3deg); }
    .float-chip span { display:block; color:var(--muted); font-weight:600; font-size:10px; margin-top:4px; }
    .stats { position:relative; z-index:2; margin-top:-1px; background:white; border-bottom:1px solid var(--line); }
    .stats-grid { display:grid; grid-template-columns:repeat(3,1fr); padding:25px 0; }
    .stat { padding:4px 28px; border-right:1px solid var(--line); }
    .stat:first-child { padding-left:0; }
    .stat:last-child { border:0; }
    .stat strong { font-size:24px; letter-spacing:-.05em; }
    .stat span { display:block; margin-top:5px; font-size:11px; color:var(--muted); }
    section.content { padding:84px 0; }
    .section-head { display:flex; justify-content:space-between; align-items:end; gap:24px; margin-bottom:30px; }
    .kicker { color:var(--blue); font-size:10px; font-weight:900; letter-spacing:.18em; }
    h2 { margin:11px 0 0; font-size:clamp(29px,3.5vw,43px); letter-spacing:-.06em; line-height:1.12; }
    .section-sub { max-width:390px; color:var(--muted); font-size:13px; line-height:1.8; margin:0; }
    .event-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:17px; }
    .event-card { position:relative; overflow:hidden; padding:25px; border:1px solid var(--line); border-radius:20px; background:white; min-height:270px; transition:transform .2s,border-color .2s,box-shadow .2s; }
    .event-card:hover { transform:translateY(-5px); border-color:#c8d0ff; box-shadow:0 18px 40px #25376a0b; }
    .card-number { display:flex; justify-content:space-between; align-items:center; margin-bottom:34px; }
    .number { font-size:12px; font-weight:900; color:#9aa3b7; }
    .tag { padding:7px 9px; background:#f0f2ff; color:var(--blue); border-radius:6px; font-size:9px; letter-spacing:.09em; font-weight:900; }
    .event-card h3 { margin:0 0 11px; font-size:21px; letter-spacing:-.045em; }
    .event-card p { color:var(--muted); font-size:12px; line-height:1.8; margin:0 0 24px; }
    .card-foot { display:flex; justify-content:space-between; align-items:center; padding-top:15px; border-top:1px solid var(--line); color:#7d879c; font-size:10px; }
    .card-foot a { color:var(--blue); font-weight:900; font-size:17px; }
    .process { background:#eef1ff; }
    .process-grid { display:grid; grid-template-columns:.8fr 1.2fr; gap:60px; align-items:center; }
    .process-copy p { color:var(--muted); font-size:13px; line-height:1.9; max-width:400px; }
    .steps { display:grid; gap:12px; }
    .step { display:flex; align-items:center; gap:17px; padding:18px; background:#ffffffc9; border:1px solid #dfe4fa; border-radius:15px; }
    .step-icon { flex:0 0 42px; width:42px; height:42px; display:grid; place-items:center; border-radius:12px; background:white; font-size:18px; }
    .step strong { display:block; font-size:13px; }
    .step span { display:block; color:var(--muted); font-size:11px; margin-top:5px; }
    .step-index { margin-left:auto; color:#a0a9c0; font-size:11px; font-weight:900; }
    .cta { padding:0 0 80px; }
    .cta-panel { display:flex; align-items:center; justify-content:space-between; gap:28px; padding:40px; background:var(--navy); color:white; border-radius:23px; overflow:hidden; position:relative; }
    .cta-panel:after { content:""; position:absolute; width:250px; height:250px; border:1px solid #ffffff18; border-radius:50%; right:22%; top:-160px; box-shadow:0 0 0 35px #ffffff05,0 0 0 70px #ffffff05; }
    .cta-panel h2 { position:relative; z-index:1; font-size:clamp(25px,3vw,36px); max-width:550px; margin:0; }
    .cta-panel .btn { position:relative; z-index:1; white-space:nowrap; }
    footer { padding:28px 0; border-top:1px solid var(--line); background:white; }
    .footer-inner { display:flex; align-items:center; justify-content:space-between; gap:20px; color:var(--muted); font-size:11px; }
    .footer-links { display:flex; gap:20px; }
    .footer-links a:hover { color:var(--blue); }
    @media(max-width:850px) { .hero-grid { grid-template-columns:1fr; gap:25px; } .hero { padding-top:60px; } .hero-art { min-height:330px; } .event-grid { grid-template-columns:1fr 1fr; } .event-card:last-child { grid-column:span 2; min-height:220px; } .process-grid { grid-template-columns:1fr; gap:28px; } .section-head { align-items:start; flex-direction:column; } }
    @media(max-width:620px) { .wrap { width:min(100% - 32px,1160px); } .nav { min-height:68px; } .menu-toggle { display:block; } .nav-cta { display:none; } .navlinks { display:none; position:absolute; top:68px; left:0; right:0; padding:18px 22px 22px; background:white; border-bottom:1px solid var(--line); flex-direction:column; align-items:stretch; gap:0; box-shadow:0 16px 24px #101b3510; } .navlinks.open { display:flex; } .navlinks a { padding:13px 0; border-bottom:1px solid #f0f1f6; } .hero { padding:50px 0 44px; } h1 { font-size:clamp(40px,12vw,57px); } .hero-copy { font-size:14px; } .hero-art { min-height:300px; } .art-card { padding:16px; } .art-graphic { height:160px; } .float-chip { right:-3px; bottom:10px; } .stats-grid { padding:20px 0; } .stat { padding:3px 12px; } .stat strong { font-size:21px; } .stat span { font-size:10px; line-height:1.5; } section.content { padding:62px 0; } .event-grid { grid-template-columns:1fr; } .event-card:last-child { grid-column:auto; min-height:270px; } .cta { padding-bottom:55px; } .cta-panel { padding:28px 23px; flex-direction:column; align-items:flex-start; } .footer-inner { align-items:flex-start; flex-direction:column; } .footer-links { flex-wrap:wrap; gap:14px; } }
    @media(prefers-reduced-motion:reduce) { html { scroll-behavior:auto; } *,*::before,*::after { transition:none !important; } }
  </style>
</head>
<body>
  <div class="topline"></div>
  <header>
    <div class="wrap nav">
      <a class="brand" href="#beranda" aria-label="LombaKita beranda"><span class="brandmark">LK</span><span>LombaKita<small>RUANG PRESTASI</small></span></a>
      <nav class="navlinks" id="navlinks" aria-label="Navigasi utama">
        <a href="#beranda">Beranda</a><a href="#kompetisi">Kompetisi</a><a href="#alur">Cara Mengikuti</a><a href="#tentang">Tentang</a>
      </nav>
      <a class="nav-cta" href="#kompetisi">Jelajahi Lomba <span>↗</span></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navlinks">☰</button>
    </div>
  </header>
  <main>
    <section class="hero" id="beranda">
      <div class="wrap hero-grid">
        <div>
          <div class="eyebrow"><span class="dot"></span> TEMPAT IDE BERTEMU PRESTASI</div>
          <h1>Mulai dari ide.<br>Melangkah menuju <span>juara.</span></h1>
          <p class="hero-copy">Temukan kompetisi, tantang kemampuanmu, dan tunjukkan karya terbaikmu. Satu langkah kecil hari ini bisa menjadi pencapaian besar esok hari.</p>
          <div class="hero-actions"><a class="btn btn-light" href="#kompetisi">Temukan Kompetisi <span>↗</span></a><a class="btn btn-outline" href="#alur">Pelajari Alurnya <span>↓</span></a></div>
          <div class="hero-note"><div class="avatar-stack"><span class="avatar">I</span><span class="avatar">K</span><span class="avatar">A</span></div><span>Asah kemampuanmu. Bangun pengalaman. Raih prestasi.</span></div>
        </div>
        <div class="hero-art" aria-label="Ilustrasi penghargaan kompetisi">
          <div class="art-card"><div class="art-top"><span>LOMBAKITA / OPPORTUNITY</span><span class="live">● OPEN CALL</span></div><div class="art-graphic"><div class="trophy">🏆</div></div><div class="art-bottom"><div><strong>Kesempatan berikutnya dimulai di sini.</strong><small>Temukan ruang untuk berkembang.</small></div><span class="round-arrow">↗</span></div></div>
          <div class="float-chip">✦ Your next big thing<span>Start with one submission</span></div>
        </div>
      </div>
    </section>
    <div class="stats"><div class="wrap stats-grid"><div class="stat"><strong>01 <span style="display:inline;color:var(--blue)">/</span> Explore</strong><span>Temukan peluang yang sesuai</span></div><div class="stat"><strong>02 <span style="display:inline;color:var(--blue)">/</span> Create</strong><span>Siapkan karya terbaikmu</span></div><div class="stat"><strong>03 <span style="display:inline;color:var(--blue)">/</span> Achieve</strong><span>Ambil langkah menuju prestasi</span></div></div></div>
    <section class="content" id="kompetisi"><div class="wrap">
      <div class="section-head"><div><div class="kicker">PILIH PELUANGMU</div><h2>Setiap talenta punya<br>panggungnya sendiri.</h2></div><p class="section-sub">Jelajahi kategori kompetisi dan temukan tantangan yang cocok untuk minat serta kemampuanmu.</p></div>
      <div class="event-grid">
        <?php foreach ($events as $event): ?>
        <article class="event-card"><div class="card-number"><span class="number">/ <?= htmlspecialchars($event['number'], ENT_QUOTES, 'UTF-8') ?></span><span class="tag"><?= htmlspecialchars($event['tag'], ENT_QUOTES, 'UTF-8') ?></span></div><div class="kicker"><?= htmlspecialchars($event['category'], ENT_QUOTES, 'UTF-8') ?></div><h3><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8') ?></p><div class="card-foot"><span><?= htmlspecialchars($event['date'], ENT_QUOTES, 'UTF-8') ?></span><a href="#alur" aria-label="Pelajari alur <?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?>">↗</a></div></article>
        <?php endforeach; ?>
      </div>
    </div></section>
    <section class="content process" id="alur"><div class="wrap process-grid"><div class="process-copy"><div class="kicker">MULAI DENGAN MUDAH</div><h2>Empat langkah.<br>Satu pengalaman baru.</h2><p>Alur sederhana untuk membantumu memulai perjalanan kompetisi. Detail pendaftaran dan ketentuan dapat disesuaikan dengan lomba yang akan diselenggarakan.</p><a class="btn" href="#kompetisi">Lihat Kategori <span>↗</span></a></div><div class="steps"><div class="step"><div class="step-icon">⌕</div><div><strong>01. Temukan lomba</strong><span>Pilih kategori yang sesuai minatmu.</span></div><span class="step-index">STEP 01</span></div><div class="step"><div class="step-icon">✎</div><div><strong>02. Pelajari ketentuan</strong><span>Periksa persyaratan dan jadwal lomba.</span></div><span class="step-index">STEP 02</span></div><div class="step"><div class="step-icon">↗</div><div><strong>03. Daftar dan kirim karya</strong><span>Siapkan dokumen atau karya terbaikmu.</span></div><span class="step-index">STEP 03</span></div><div class="step"><div class="step-icon">✦</div><div><strong>04. Tunjukkan potensimu</strong><span>Ikuti proses seleksi dan raih pengalaman.</span></div><span class="step-index">STEP 04</span></div></div></div></section>
    <section class="content" id="tentang"><div class="wrap"><div class="section-head"><div><div class="kicker">TENTANG LOMBakita</div><h2>Lebih dari sekadar<br>sebuah kompetisi.</h2></div><p class="section-sub">LombaKita adalah contoh portal informasi kompetisi yang dirancang sebagai aplikasi demonstrasi untuk simulasi CI/CD. Konten, kategori, dan alur dapat dikembangkan sesuai kebutuhan penelitian.</p></div><div class="cta"><div class="cta-panel"><h2>Ide bagus layak mendapat kesempatan untuk bersinar.</h2><a class="btn btn-light" href="#kompetisi">Mulai Jelajahi <span>↗</span></a></div></div></div></section>
  </main>
  <footer><div class="wrap footer-inner"><div>© <?= date('Y') ?> LombaKita. Website contoh untuk simulasi deployment CI/CD.</div><div class="footer-links"><a href="#beranda">Beranda</a><a href="#kompetisi">Kompetisi</a><a href="#alur">Panduan</a></div></div></footer>
  <script>
    (function () {
      const toggle = document.getElementById('menuToggle');
      const links = document.getElementById('navlinks');
      toggle.addEventListener('click', function () {
        const isOpen = links.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        toggle.textContent = isOpen ? '×' : '☰';
      });
      links.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          links.classList.remove('open');
          toggle.setAttribute('aria-expanded', 'false');
          toggle.setAttribute('aria-label', 'Buka menu navigasi');
          toggle.textContent = '☰';
        });
      });
    })();
  </script>
</body>
</html>
