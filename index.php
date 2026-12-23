<?php $pageTitle = 'Beranda';
require 'includes/data.php';
require 'includes/header.php'; ?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow"><i></i> TEMPAT IDE BERTEMU PRESTASI TEKNIK INFORMATIKA</div>
            <h1>Mulai dari ide.<br>Melangkah menuju <em>juara.</em></h1>
            <p>Temukan kompetisi, tantang kemampuanmu, dan tunjukkan karya terbaikmu. Satu langkah kecil hari ini bisa menjadi pencapaian besar esok hari.</p>
            <div class="hero-actions"><a class="button button-mint" href="kompetisi.php">Temukan Kompetisi ↗</a><a class="button button-ghost" href="tentang.php">Kenali WebsiteCICD</a></div>
            <div class="hero-note"><span class="avatar-stack"><b>A</b><b>B</b><b>C</b></span><span>Asah kemampuanmu. Bangun pengalaman. Raih prestasi.</span></div>
        </div>
        <div class="hero-visual">
            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>
            <div class="trophy-card">
                <div class="card-top"><span>WEBSITE CICD / OPPORTUNITY</span><b>● OPEN CALL</b></div>
                <div class="trophy-art">🏆</div>
                <h3>Kesempatan berikutnya dimulai di sini.</h3>
                <p>Temukan ruang untuk berkembang.</p>
                <div class="card-progress"><span></span></div><small>YOUR NEXT ACHIEVEMENT</small>
            </div>
            <div class="floating-note">✦ Your next big thing <small>Start with one submission</small></div>
        </div>
    </div>
</section>
<section class="stats-strip">
    <div class="container stats-grid">
        <div><strong>06</strong><span>Kategori kompetisi</span></div>
        <div><strong>04</strong><span>Langkah menuju prestasi</span></div>
        <div><strong>100%</strong><span>Semangat berinovasi</span></div>
        <div><strong>∞</strong><span>Peluang untuk berkembang</span></div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div><span class="kicker">PILIH PELUANGMU</span>
                <h2>Temukan panggung<br>untuk potensimu.</h2>
            </div>
            <p>Jelajahi kompetisi pilihan dan temukan tantangan yang sesuai dengan minat serta kemampuanmu.</p>
        </div>
        <div class="card-grid"><?php foreach (array_slice($competitions, 0, 3) as $c): ?><article class="competition-card">
                    <div class="card-meta"><span>/ <?= $c['no'] ?></span><span class="pill"><?= $c['tag'] ?></span></div>
                    <div class="card-icon"><?= $c['icon'] ?></div><span class="kicker"><?= $c['category'] ?></span>
                    <h3><?= $c['title'] ?></h3>
                    <p><?= $c['desc'] ?></p><a class="text-link" href="detail-kompetisi.php?id=<?= $c['no'] ?>">Lihat detail ↗</a>
                </article><?php endforeach; ?></div>
        <div class="center-action"><a class="button button-outline" href="kompetisi.php">Lihat Semua Kompetisi ↗</a></div>
    </div>
</section>
<section class="section soft-section">
    <div class="container process-grid">
        <div><span class="kicker">MULAI DENGAN MUDAH</span>
            <h2>Empat langkah.<br>Satu pengalaman baru.</h2>
            <p class="muted">Alur sederhana untuk memulai perjalanan kompetisi dan mengembangkan kemampuanmu.</p><a class="button" href="panduan.php">Baca Panduan ↗</a>
        </div>
        <div class="steps"><?php $steps = [['⌕', 'Temukan kompetisi', 'Pilih kategori yang sesuai minatmu.'], ['✎', 'Pelajari ketentuan', 'Periksa persyaratan dan jadwal lomba.'], ['↗', 'Daftar dan kirim karya', 'Siapkan dokumen atau karya terbaikmu.'], ['✦', 'Tunjukkan potensimu', 'Ikuti proses seleksi dan raih pengalaman.']];
                            foreach ($steps as $i => $s): ?><div class="step"><span class="step-icon"><?= $s[0] ?></span>
                    <div><b>0<?= $i + 1 ?>. <?= $s[1] ?></b><small><?= $s[2] ?></small></div><span class="step-count">STEP 0<?= $i + 1 ?></span>
                </div><?php endforeach; ?></div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div><span class="kicker">WAWASAN TERBARU</span>
                <h2>Ide baik tumbuh<br>dari pengetahuan.</h2>
            </div><a class="text-link" href="artikel.php">Semua artikel ↗</a>
        </div>
        <div class="article-grid"><?php foreach ($articles as $a): ?><article class="article-card">
                    <div class="article-cover"><span>✦</span></div>
                    <div class="article-body"><span class="kicker"><?= $a['category'] ?></span>
                        <h3><?= $a['title'] ?></h3>
                        <p><?= $a['desc'] ?></p><small><?= $a['date'] ?> · <?= $a['read'] ?></small>
                    </div>
                </article><?php endforeach; ?></div>
    </div>
</section>
<section class="container cta-wrap">
    <div class="cta-panel">
        <div><span class="kicker light-kicker">SAATNYA MULAI</span>
            <h2>Setiap ide hebat layak mendapat kesempatan.</h2>
            <p>Jelajahi peluang dan mulai langkah pertamamu hari ini.</p>
        </div><a class="button button-mint" href="kompetisi.php">Jelajahi Sekarang ↗</a>
    </div>
</section>
<?php require 'includes/footer.php'; ?>