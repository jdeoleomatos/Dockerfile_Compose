<?php
$host = 'db';          // nombre del servicio en docker-compose
$user = 'appuser';
$pass = 'apppassword';
$dbname = 'appdb';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT 'Hola mundo desde PHP + MySQL + Docker!' AS mensaje");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola Mundo</title>
</head>
<body>
    <h1><?php echo $row['mensaje']; ?></h1>
    <p>Conexión a la base de datos MySQL exitosa 🎉</p>
</body>
</html>
<?php
$conn->close();
?>
