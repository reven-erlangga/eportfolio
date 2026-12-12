<?php
/** @var array $settings */
$site = $settings['site-settings'] ?? [];
$nav = [
  '/' => lang('Site.home'),
  '/projects' => lang('Site.projects'),
  '/about' => lang('Site.about'),
  '/blog' => lang('Site.blog'),
  '/contact' => lang('Site.contact'),
];
$path = parse_url(current_url(), PHP_URL_PATH) ?? '/';
$active = function($href) use ($path) { return rtrim($path, '/') === rtrim($href, '/') ? ' active' : ''; };
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? $site['siteName'] ?? 'Portfolio') ?> — <?= esc($site['siteName'] ?? '') ?></title>
<meta name="description" content="<?= esc($site['tagline'] ?? '') ?>">
<link rel="stylesheet" href="<?= base_url('public/site/style.css') ?>">
<script src="<?= base_url('public/site/site.js') ?>" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container bar">
    <a class="wordmark" href="/"><?= esc($site['siteName'] ?? '') ?></a>
    <nav class="nav-desktop">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= esc($href) ?>" class="<?= $active($href) ? 'active' : '' ?>"><?= esc($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="head-right">
      <button class="icon-btn" data-theme-toggle aria-label="Toggle theme">◐</button>
    </div>
    <div class="burger">
      <button class="icon-btn" data-theme-toggle aria-label="Toggle theme">◐</button>
      <button class="icon-btn" data-menu-toggle aria-label="Toggle menu">☰</button>
    </div>
  </div>
  <nav class="mobile-nav container" id="mobile-nav">
    <?php foreach ($nav as $href => $label): ?>
      <a class="mlink<?= $active($href) ?>" href="<?= esc($href) ?>"><?= esc($label) ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<main class="page-enter"><?= $this->renderSection('content') ?></main>
<footer class="site-footer">
  <div class="container bar">
    <p style="margin:0">© 2026 <?= esc($site['siteName'] ?? '') ?> — <?= esc(lang('Site.rights')) ?></p>
    <div class="links">
      <?php foreach (($site['socials'] ?? []) as $s): ?>
        <a href="<?= esc($s['url']) ?>" target="_blank" rel="noopener"><?= esc($s['platform']) ?></a>
      <?php endforeach; ?>
      <?php if (!empty($site['email'])): ?>
        <a href="mailto:<?= esc($site['email']) ?>"><?= esc($site['email']) ?></a>
      <?php endif; ?>
    </div>
  </div>
  <div class="tiny"><div class="container"><?= esc(lang('Site.built_with')) ?></div>
</footer>
</body>
</html>
