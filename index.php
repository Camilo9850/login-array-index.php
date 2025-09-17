<!DOCTYPE html>
<html lang="es">

<?php
$personas = [
    [
        "fecha" => "25/02/1993",
        "nombre" => "Dave Fan N° 1",
        "edad" => "32 años",
        "peliculas" => "Tierra de osos"
    ],
    [
        "fecha" => "1/10/2008",
        "nombre" => "Genesis prime",
        "edad" => "17 años",
        "peliculas" => "Tictanic"
    ],
    [
        "fecha" => "15/08/1995",
        "nombre" => "No es magia es codigo",
        "edad" => "28 años",
        "peliculas" => "El Rey León"
    ],
      [
        "fecha" => "15/08/1995",
        "nombre" => "NNFOX",
        "edad" => "28 años",
        "peliculas" => "El Rey León"
    ]

];

?>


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
                <h1>Ficha Personal Dave</h1>
            </div>
        </div>


        <section class="mb-4">
            <a href="array.php" class="btn btn-primary"><i class="fa fa-home"></i> Ir a Array</a>
        </section>

        <?php foreach ($personas as $persona): ?>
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
</body>

</html>