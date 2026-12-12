<?php
$pageTitle = $pageTitle ?? 'WebsiteCICD';
$currentPage = basename($_SERVER['PHP_SELF']);
$navItems = [
 ['file'=>'index.php','label'=>'Beranda'],
 ['file'=>'kompetisi.php','label'=>'Kompetisi'],
 ['file'=>'agenda.php','label'=>'Agenda'],
 ['file'=>'galeri.php','label'=>'Galeri'],
 ['file'=>'artikel.php','label'=>'Artikel'],
 ['file'=>'tentang.php','label'=>'Tentang'],
 ['file'=>'kontak.php','label'=>'Kontak'],
];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="WebsiteCICD - portal kompetisi dan inovasi untuk demonstrasi CI/CD.">
<title><?= htmlspecialchars($pageTitle) ?> | WebsiteCICD</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="topline"></div>
<header class="site-header"><div class="container nav-wrap">
<a class="brand" href="index.php"><span class="brand-mark">WC</span><span>WebsiteCICD<small>RUANG PRESTASI & INOVASI</small></span></a>
<button class="menu-toggle" id="menuToggle" aria-label="Buka navigasi">☰</button>
<nav class="nav-links" id="navLinks">
<?php foreach($navItems as $item): ?>
<a class="<?= $currentPage === $item['file'] ? 'active' : '' ?>" href="<?= $item['file'] ?>"><?= $item['label'] ?></a>
<?php endforeach; ?>
</nav>
<a class="button button-small nav-action" href="kontak.php">Hubungi Kami ↗</a>
</div></header>
<main>
