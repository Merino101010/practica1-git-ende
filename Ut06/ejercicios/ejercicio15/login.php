<?php
require __DIR__ .  '/../conexion.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST["correo"];
    $contra = $_POST["contra"];
    $sqlContra = "SELECT contra FROM usuarios where email = :correo";
    //password_verify($correoHasheado y contradesql)
}



?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form action="login.php" novalidate>
        <label for="correo">Correo</label>
        <input name="correo" id="correo">
        <br>
        <label for="contra">Contra</label>
        <input name="contra" id="contra">
        <br>
        <button type="submit"></button>
    </form>



</body>

</html>