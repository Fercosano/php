<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> </title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header>
    <nav class="main-nav">
        <div class="nav-container">
            <h1><a href="index.php"> Mi sitio Web</a></h1>
            <ul class="nav-menu">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="pages/about.php">Acerca de</a></li>
                <li><a href="pages/contacto.php">Contacto</a></li>
            </ul>
        </div>
    </nav>
</header>
<main class="container">