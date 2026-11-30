<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; color: #222; }
    header { background: #2b4c7e; color: #fff; padding: 12px 20px; }
    header h1 { margin: 0; font-size: 20px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #eef2f7; padding: 16px; }
    nav a { display: block; margin-bottom: 10px; color: #2b4c7e; text-decoration: none; }
    main { flex: 1; padding: 20px; }
    footer { background: #eef2f7; padding: 10px 20px; text-align: center; }
    table { border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; vertical-align: top; }
    .flash { background: #e6f4ea; border: 1px solid #9ccc9c; padding: 8px 12px; margin-bottom: 12px; }
    .inline { display: inline; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php
if (!empty($_SESSION["flash"])) {
    echo '<div class="flash">' . e($_SESSION["flash"]) . '</div>';
    unset($_SESSION["flash"]);
}
?>
