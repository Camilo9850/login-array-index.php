
<?php
// Conexión a la base de datos
// Cambia "localhost" por el host de tu base de datos (normalmente es "localhost")
// Cambia "usuario" por tu usuario de MySQL
// Cambia "contraseña" por tu contraseña de MySQL
// Cambia "nombre_base" por el nombre de tu base de datos
$conexion = mysqli_connect("localhost", "usuario", "contraseña", "nombre_base");

// Verifica la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Recibe los datos del formulario
$usuario = $_POST["usuario"];
$clave = $_POST["clave"];
//$clave = $_POST["clave"];
//$clave_encriptada = password_hash($clave, PASSWORD_DEFAULT);


// Ejemplo: insertar datos en la base
$sql = "INSERT INTO usuarios (usuario, clave) VALUES ('$usuario', '$clave')";
//$sql = "INSERT INTO usuarios (usuario, clave) VALUES ('$usuario', '$clave_encriptada')";
if (mysqli_query($conexion, $sql)) {
    echo "Registro guardado correctamente";
} else {
    echo "Error: " . mysqli_error($conexion);
}

// Cierra la conexión
mysqli_close($conexion);
?>