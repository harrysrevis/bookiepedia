<?php

require_once './common/functions.php';

$page_title ??= 'Bookiepedia | Δημοτική Βιβλιοθήκη';
$page_description ??= 'Η ιστοσελίδα της Δημοτικής Βιβλιοθήκης Bookiepedia.';
$page_robots ??= 'index, follow';

?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= escape_html($page_title) ?></title>

    <meta name="description" content="<?= escape_html($page_description) ?>">
    <meta name="robots" content="<?= escape_html($page_robots) ?>">

    <?php if (!empty($canonical_url)): ?>
        <link rel="canonical" href="<?= escape_html($canonical_url) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:site_name" content="Bookiepedia">
    <meta property="og:title" content="<?= escape_html($page_title) ?>">
    <meta property="og:description" content="<?= escape_html($page_description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="el_GR">

    <?php if (!empty($canonical_url)): ?>
        <meta property="og:url" content="<?= escape_html($canonical_url) ?>">
    <?php endif; ?>

    <?php if (!empty($og_image)): ?>
        <meta property="og:image" content="<?= escape_html($og_image) ?>">
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" href="./assets/favicon.ico" sizes="any">
    <link rel="icon" href="./assets/favicon.svg" type="image/svg+xml">

    <?php if ($show_map ?? false): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>

    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
<div class="site-layout d-flex min-vh-100">
  <?php if (!($hide_sidebar ?? false)): ?>
      <?php require './common/sidebar.php'; ?>
  <?php endif; ?>
