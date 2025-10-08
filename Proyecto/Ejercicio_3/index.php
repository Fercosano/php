<?php

require_once 'config/config.php';


$page_title = "Inicio";


include 'includes/header.php';
?>

    <section class="hero">
        <h2>Bienvenido a <?php echo $site_title; ?></h2>
        <p>Este es un ejemplo de sitio web modular usando PHP.</p>
    </section>

    <section class="content">
        <div class="card">
            <h3>Características</h3>
            <p>Sitio web completamente modular con PHP includes.</p>
        </div>

        <div class="card">
            <h3>Tecnologías</h3>
            <p>PHP, HTML5, CSS3</p>
        </div>

        <div class="card">
            <h3>Fecha Actual</h3>
            <p>Hoy es <?php echo date('d/m/Y'); ?></p>
        </div>
    </section>

<?php

include 'includes/footer.php';
?>