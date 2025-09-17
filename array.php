<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$miArray = array(); // crea un array vacio
$miArray[0] = " Holi alex"; // Guarda la posicion 0
//Primero pones 0 y 37.
$miArray[37] = " chau alex"; // Guarda la posicion 37 

$miArray[] = " Adios"; // Guarda la siguiente posicion disponible
// En este caso la posicion 38
$miArray[] = " Buenas Tardes"; // Guarda la siguiente posicion disponible
// En este caso la posicion 39
$miArray[1] = " Hello"; // Guarda la posicion 1   valor 0 despues 1

$miArray[] = " Buenas Noches"; // Guarda la siguiente posicion disponible
// En este caso la posicion 40


print_r($miArray); // muestra los datos del array
echo "<br>";

// Array tiene las posiciones 0, 1, 2, 37, 38, 39 y 40
?>

<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



$miArray[0] = array();
$miArray[0][0] = " Adios";
$miArray[0][1] = " Buenas Tardes";
$miArray[0][2] = " Hello";
$miArray[0][3] = " Buenas Noches";


print_r($miArray); // muestra los datos del array
echo "<br>";

// Array tiene las posiciones 0, 1, 2, 37, 38, 39 y 40
?>
<?php

$nombre = "David";
$apellido = "Sanchez";
echo "Hola $nombre $apellido"; // Hola David Sanchez
echo "<br>";
?>

<?php

$num1 = 5;
$num2 = 10;

$resultado = $num1 + $num2;
$resultado1 = $num1 - $num2;
$resultado2 = $num1 * $num2;
$resultado3 = $num1 / $num2;

echo $resultado; // 15
echo "<br>";
echo $resultado1; // -5
echo "<br>";
echo $resultado2; // 50
echo "<br>";
echo $resultado3; // 0.5
echo "<br>";

?>

<?php

// booleciono

$nVariante = true; // o false

if ($nVariante = true) {
    echo "Es verdadero";
} else {
    echo "Es falso";
}

$edad = 20;

if ($edad > 18) {
    echo "Eres mayor de edad";
    echo "<br>";
} else {
    echo "Eres menor de edad";
    echo "<br>";
}



?>

<?php

// booleciono



$usuario = "invitado"; // o "admin"

if ($usuario == "admin") {
    echo "Usted es administrador";
}


if ($usuario == "invitado") {
    echo "Bienvenido@ al sitio web";
}




$usuario = "invitado"; // o "admin"

if ($usuario == "admin") {
    echo "Usted es administrador";
} else {
    echo "Usted es un invitado";
}


$inventario = 100;

$cantidad = 50;

if ($inventario >= $cantidad) {
    echo "Hay Inventario suficiente";
} else {
    echo "No hay inventario suficiente";
}



?>

<?php

//CONTROL DE ACCESO O FLUJO

$usuario = "admin";
$clave = "1234";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $clave = $_POST["clave"];
}


if ($usuario == "admin" && $clave == "1234") {
    echo '<div class="alert alert-success" role="alert">Bienvenido al sistema</div>';
} else {
    echo '<div class="alert alert-danger" role="alert">Usuario o clave incorrecta</div>';
}


?>
<?php
$personas = [
    [
        "fecha" => "01/01/2008",
        "nombre" => "Alex",
        "edad" => 17,
        "peliculas" => "Titanic"
    ],
    [
        "fecha" => "20/05/2010",
        "nombre" => "David",
        "edad" => "13 años",
        "peliculas" => "El Rey León"
    ],
    [
        "fecha" => "15/08/1995",
        "nombre" => "No es magia es codigo",
        "edad" => "28 años",
        "peliculas" => "El Rey León"
    ],
    [
        "fecha" => "10/10/1990",
        "nombre" => "Dave Fan N° 1",
        "edad" => "32 años",
        "peliculas" => "Inception"
    ]
];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/stilos.css">
    <title>Ficha personal</title>
</head>

<body>

    <main class="container">
        <div class="row">
            <div class="col-12 text-center py-5">
                <h1>Arreglo si es mayor o menor de edad</h1>
            </div>
        </div>

        <?php foreach ($personas as $persona):
            if ($persona["edad"] >= 18) {
                echo "<p>" . $persona["nombre"] . " es mayor de edad.</p>";
            } else {
                echo "<p>" . $persona["nombre"] . " es menor de edad.</p>";
            }

        ?>

            <div class="row">
                <div class="col-12">
                    <table class="table table-hover border">
                        <tr>
                            <th>Fecha de Cumpleaños</th>
                            <td><?php echo $persona["fecha"]; ?></td>
                        </tr>
                        <tr>
                            <th>Nombre y Apellido</th>
                            <td><?php echo $persona["nombre"]; ?></td>
                        </tr>

                        <tr>
                            <th>Edad</th>
                            <td><?php echo $persona["edad"]; ?></td>
                        </tr>


                        <tr>
                            <th>Peliculas favoritas</th>
                            <td><?php echo $persona["peliculas"]; ?></td>
                        </tr>

                        </tr>

                    </table>

                </div>

            </div>
        <?php endforeach; ?>

    </main>


    <div class="row">
        <div class="col-12 text-center py-5">
            <h1>Login</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <form method="post" action="procesar.php" class="p-4 border rounded shadow bg-light">
                <div class="mb-3">
                    <label for="usuario" class="form-label">
                        <i class="fa fa-user"></i> Usuario:
                    </label>
                    <input type="text" name="usuario" id="usuario" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="clave" class="form-label">
                        <i class="fa fa-lock"></i> Clave:
                    </label>
                    <input type="password" name="clave" id="clave" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-sign-in-alt"></i> Ingresar
                </button>
            </form>

        </div>

    </div>


</body>

</html>