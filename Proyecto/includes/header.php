<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $nombre_sitio; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 40px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        nav {
            background: #333;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            padding: 5px 10px;
        }
        nav a:hover {
            background: #555;
            border-radius: 3px;
        }
    </style>
</head>
<body>
<nav>
    <a href="index.php">Inicio</a>
    <a href="pages/acerca.php">Acerca de</a>
    <a href="pages/contacto.php">Contacto</a>
</nav>