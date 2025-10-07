<?php

include 'config.php';

include 'includes/header.php';
?>

    <div class="container">
        <h1>¡Bienvenido a <?php echo $nombre_sitio; ?>!</h1>

        <?php

        $nombre = "Juan Pérez";
        $edad = 22;
        $ciudad = "Madrid";

        echo "<p><strong>Nombre:</strong> $nombre</p>";
        echo "<p><strong>Edad:</strong> $edad años</p>";
        echo "<p><strong>Ciudad:</strong> $ciudad</p>";
        echo "<p><strong>Fecha:</strong> " . date('d/m/Y') . "</p>";
        ?>

        <p>Esta página usa estructura modular con includes.</p>
    </div>

<?php

include 'includes/footer.php';
?>