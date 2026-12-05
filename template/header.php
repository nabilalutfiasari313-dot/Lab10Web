<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        header, footer { background: #f2f2f2; padding: 12px 20px; }
        .layout { display: flex; min-height: 300px; }
        nav { width: 220px; background: #fafafa; border-right: 1px solid #ddd; padding: 15px; }
        nav a { display: block; margin-bottom: 8px; text-decoration: none; }
        main { flex: 1; padding: 20px; }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP</h1>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>