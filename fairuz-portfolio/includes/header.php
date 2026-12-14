<?php
$pageTitle = $pageTitle ?? 'Portofolio';
$fullTitle = $pageTitle === 'Portofolio' ? $config['name'] . ' — Portofolio' : $pageTitle . ' — ' . $config['name'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portofolio pribadi <?= e($config['name']) ?> — pelajar Rekayasa Perangkat Lunak.">
    <meta name="theme-color" content="#0b1020">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
    <title><?= e($fullTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="site-noise" aria-hidden="true"></div>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="#home" aria-label="Kembali ke beranda">
            <span class="brand-mark">MF</span>
            <span class="brand-name">fairuz<span>.</span></span>
        </a>
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="mainNav">
            <span></span><span></span>
        </button>
        <nav class="main-nav" id="mainNav" aria-label="Navigasi utama">
            <a href="#about">Tentang</a>
            <a href="#skills">Keahlian</a>
            <a href="#projects">Proyek</a>
            <a href="#education">Pendidikan</a>
            <a class="nav-contact" href="#contact">Hubungi saya <span>↗</span></a>
        </nav>
    </div>
</header>
<main>
