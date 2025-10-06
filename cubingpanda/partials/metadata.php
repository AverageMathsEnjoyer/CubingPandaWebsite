<?php
// Set defaults if not already set
if (!isset($page_title)) { $page_title = "CubingPanda | Home"; }
if (!isset($page_description)) { $page_description = "CubingPanda is a friendly Discord server and website for Rubik's Cube fans and speedcubers. Join tutorials, events, and meet other cubers!"; }
if (!isset($page_url)) { $page_url = "https://cubingpanda.com"; }
if (!isset($page_image)) { $page_image = $page_url . "/assets/preview-image.png"; }
$theme_color = "#45a64e"; // Same across all pages
?>

<!-- Basic Metadata -->
<title><?= htmlspecialchars($page_title) ?></title>
<meta name="description" content="<?= htmlspecialchars($page_description) ?>">

<!-- (Optional) Keywords -->
<meta name="keywords" content="Rubik's Cube, speedcubing, Discord cubing server, learn cubing, CFOP, puzzle cubes, cube timers">

<!-- Open Graph -->
<meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
<meta property="og:image" content="<?= htmlspecialchars($page_image) ?>">
<meta property="og:url" content="<?= htmlspecialchars($page_url) ?>">
<meta property="og:type" content="website">

<!-- Canonical -->
<link rel="canonical" href="<?= htmlspecialchars($page_url) ?>">

<!-- Theme Color -->
<meta name="theme-color" content="<?= $theme_color ?>">
