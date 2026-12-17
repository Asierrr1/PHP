
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$lenguajes = [
    "PHP" => [
        "year" => 1995,
        "descripcion" => "Desarrollo web en el servidor",
        "imagen" => "https://www.php.net/images/logos/new-php-logo.svg", // URL o ruta de imagen
        "web" => "https://www.php.net"
    ],
    "Java" => [
        "year" => 1995,
        "descripcion" => "Aplicaciones multiplataforma",
        "imagen" => "https://www.java.com/favicon.ico",
        "web" => "https://www.java.com"
    ],
    "Python" => [
        "year" => 1991,
        "descripcion" => "Inteligencia artificial y automatización",
        "imagen" => "https://www.python.org/static/favicon.ico",
        "web" => "https://www.python.org"
    ],
    "JavaScript" => [
        "year" => 1995,
        "descripcion" => "Aplicaciones web interactivas",
        "imagen" => "https://developer.mozilla.org/favicon-48x48.png",
        "web" => "https://developer.mozilla.org/es/docs/Web/JavaScript"
    ],
    "C" => [
        "year" => 1972,
        "descripcion" => "Programación de sistemas",
        "imagen" => "https://www.open-std.org/favicon.ico",
        "web" => "https://www.open-std.org/jtc1/sc22/wg14/"
    ],
    "Kotlin" => [
        "year" => 2011,
        "descripcion" => "Aplicaciones Android y multiplataforma",
        "imagen" => "https://kotlinlang.org/assets/images/favicon.ico",
        "web" => "https://kotlinlang.org"
    ]
];

<<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo de lenguajes</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h1>Catálogo de lenguajes de programación</h1>
    <p>Tenemos 6 lenguajes en nuestro catálogo.</p>
    <hr>
    <div class="row g-3">
        <div class="col-4">
            <div class="card h-100">
                <img src="/img/php.svg" 
                     alt="PHP"
                     class="card-img-top w-25 mx-auto mt-3">
                <div class="card-body text-center d-flex flex-column">
                    <h3 class="card-title">$lenguaje</h3>
                    <p class="card-text text-secondary">
                        Año de aparición: $datos "year"
                    </p>
                    <p class="card-text">
                        $datos "descripción"
                    </p>
                  <a href="https://www.php.net"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-primary mt-auto">
                        Página oficial
                    </a>
                </div>
            </div>
</body>
</html>

HTML;


?>


