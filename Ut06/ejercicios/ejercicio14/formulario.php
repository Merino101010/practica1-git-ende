<?php
require __DIR__ .  '/../conexion.php';

function comprobarCorreo(string $correo): bool
{
    require __DIR__ .  '/../conexion.php';

    $sql = "SELECT id FROM usuarios where email = :email";
    $resultadoValores = $conexion->prepare($sql);
    $resultadoValores->execute(["email" => $correo]);
    $filas = $resultadoValores->rowCount();
    try {
        if ($filas > 0) {
            echo "<p>Ya hay un correo registrado</p>";
            return false;
        } else {
            return true;
        }
    } catch (Exception $e) {
        $e->getMessage();
        echo "<p>{$e->getMessage()}</p>";
        return false;
    }
    return false;
}

const PASSWDREGEX = '/^.{8,}$/';
function insertarUsuario(string $nombre,  string $email, string $contraseña): void
{
    require __DIR__ .  '/../conexion.php';


    // TODO utilizar para comprobar el password_verify() para contraseñas hasheadas;

    $sql = "INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :contra)";
    $resultadoValores = $conexion->prepare($sql);
    $esCorrecta = preg_match(PASSWDREGEX, $contraseña);
    $contraseña = password_hash($contraseña, PASSWORD_DEFAULT);

    if ($esCorrecta) {
        $resultadoValores->execute([":nombre" => $nombre, "email" => $email, "contra" => $contraseña]);
        $filas = $resultadoValores->rowCount();

        if ($filas > 0) {
            echo "<p>Registrado</p>";
        } else {
            echo "<p>No registrado</p>";
        }
    } else {
        echo "<p>No registrado</p>";
    }
}




if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["nombre"]) && isset($_POST["password"]) && isset($_POST["password2"])) {
        $nombre = $_POST["nombre"];
        $email =  $_POST["email"];
        $pass2 = $_POST["password2"];
        $pass1 = $_POST["password"];


        if ($pass1 === $pass2) {


            if (!comprobarCorreo($email)) {
                exit();
            } else {
                insertarUsuario($nombre, $email, $pass2);
            }
        } else {
            echo "<p>Las contraseñas son distintas</p>";
        }
    }
}

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
</head>

<body>
    <form action="formulario.php" method="post" novalidate>
        <h1>Registrar usuario</h1>
        <label for="nombre"> nombre </label>
        <input type="text" id="nombre" name="nombre" required />
        <br />
        <label for="email"> email </label>
        <!--function=-->
        <input type="email" id="email" name="email" required />
        <br />
        <label for="password"> password </label>
        <input type="password" id="password" name="password" required />
        <br>
        <label for="password2"> password2 </label>
        <input type="password" id="password2" name="password2" required />
        <br />

        <br />

        <button type="submit">ENVIAR</button>
    </form>
</body>

</html>