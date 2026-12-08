<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($documentTitle) ?> · Lower General Luna</title>
<link rel="stylesheet" href="assets/css/document.css">
<?php if (!empty($landscape)): ?><style>@page {size:A4 landscape}</style><?php endif; ?>
</head>
<body>
<nav class="document-tools"><a href="<?= e($returnUrl) ?>">← Back to records</a>
<button type="button" onclick="window.print()">Print / Save PDF</button></nav>
<main class="paper">
<header class="letterhead">
<img src="assets/img/lower-general-luna-logo.png" alt="Barangay seal" width="68" height="68">
<div><small>Republic of the Philippines · City of Baguio</small><strong>Barangay Lower General Luna</strong></div>
</header>
<h1><?= e($documentTitle) ?></h1>
<p class="byline">Prepared by <?= e($currentUser['full_name']) ?> · <?= e(date('F j, Y, g:i A')) ?></p>
