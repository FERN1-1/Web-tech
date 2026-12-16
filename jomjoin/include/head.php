<?php
// Opens <html>, <head> and <body>. Set $pageTitle (and $useAdminCss) before including.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Home') ?> - JomJoin</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
    <?php if (!empty($useAdminCss)): ?>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
