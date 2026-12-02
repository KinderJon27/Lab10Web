<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Aplikasi Modular PHP</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: #222; background: #f4f6f8; }
        header { background: #1f3a5f; color: #fff; padding: 14px 24px; }
        header h1 { margin: 0; font-size: 1.3rem; }
        .layout { display: flex; flex-wrap: wrap; gap: 20px; max-width: 1100px; margin: 20px auto; padding: 0 16px; }
        nav.sidebar { flex: 0 0 220px; background: #fff; border-radius: 6px; padding: 14px 16px; align-self: flex-start; }
        nav.sidebar h3 { margin: 14px 0 6px; font-size: 0.8rem; text-transform: uppercase; color: #667; }
        nav.sidebar h3:first-child { margin-top: 0; }
        nav.sidebar a { display: block; padding: 5px 8px; color: #1f3a5f; text-decoration: none; border-radius: 4px; }
        nav.sidebar a:hover, nav.sidebar a.aktif { background: #e6edf6; font-weight: bold; }
        main { flex: 1 1 480px; background: #fff; border-radius: 6px; padding: 18px 22px; min-width: 0; }
        main h2 { margin-top: 0; }
        table { border-collapse: collapse; }
        table.data { width: 100%; }
        table.data th, table.data td { border: 1px solid #d5dbe3; padding: 7px 9px; text-align: left; vertical-align: top; }
        table.data th { background: #eef2f7; }
        td { padding: 4px 8px 4px 0; vertical-align: top; }
        input[type=text], input[type=date], select, textarea { padding: 6px; border: 1px solid #b9c2cf; border-radius: 4px; min-width: 260px; max-width: 100%; }
        .scroll { overflow-x: auto; }
        .btn, button { display: inline-block; padding: 6px 12px; background: #1f3a5f; color: #fff; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; font-size: 0.95rem; }
        button.danger { background: #b00020; }
        td.aksi form { display: inline; margin: 0; }
        td.aksi a { margin-right: 8px; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; }
        .alert-success { background: #e3f6e8; color: #14532d; }
        .alert-error { background: #fde8ea; color: #7f1020; }
        footer { text-align: center; color: #667; padding: 16px; }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP</h1>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION["flash"])): ?>
    <div class="alert alert-<?= e($_SESSION["flash"]["type"]) ?>"><?= e($_SESSION["flash"]["message"]) ?></div>
    <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
