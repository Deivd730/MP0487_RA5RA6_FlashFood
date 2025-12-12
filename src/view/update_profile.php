<?php
session_start();

// Mostrar el mensaje de error si está presente
if (isset($_SESSION['error'])) {
    echo "<h1 style='color: red;'>{$_SESSION['error']}</h1>";
    unset($_SESSION['error']); // Eliminar el mensaje de error después de mostrarlo
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <script src="../assets/jQuery/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/jquery.validate.js"></script>
    <script src="../assets/js/additional-methods.js"></script>
    <script src="../assets/js/updateProfile-validation.js" defer></script>
    <script src="../assets/js/updateProfileAJAX.js" defer></script>
</head>

<body>
    <?php
    // Recuperar datos de la sesión para pre-rellenar el formulario
    $mail = isset($_SESSION['user']) ? $_SESSION['user'] : '';
    $password = isset($_SESSION['password']) ? $_SESSION['password'] : '';
    $fecha = isset($_SESSION['fecha_nacimiento']) ? $_SESSION['fecha_nacimiento'] : '';
    ?>
    <div class="container">
        <div class="center">
            <form id="updateProfileForm" action="../controller/UserController.php" method="POST">
                <h1>EDITAR PERFIL</h1>
                <!-- Corregido: ruta de assets y eliminado alt duplicado -->
                <img id="logo" src="../assets/img/findurmusic.png" alt="logo" width="210" height="200">
                
                <div class="center_text">
                    <!-- Campo Email -->
                    <div class="moverInput">
                        <label>Modificar Email:</label><br>
                        <input id="usuario" type="text" placeholder="Introduce el nuevo correo..." name="new_username"
                            value="<?php echo $mail;?>" required>
                    </div>

                    <!-- NUEVO CAMPO: Fecha de Nacimiento -->
                    <div class="moverInput">
                        <label>Modificar Fecha de Nacimiento:</label><br>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
                            value="<?php echo $fecha;?>" required>
                    </div>                    

                    <!-- Campo Contraseña -->
                    <div class="moverInput">
                        <label for="pass">Modificar contraseña:</label><br>
                        <input type="password" id="pass" name="new_password"
                            placeholder="Escribe la nueva contraseña..." value="<?php echo $password;?>"
                            required>
                    </div>

                    <!-- Botones -->
                    <input type="submit" value="Update" name="update">
                    <input type="button" value="Update Ajax" name="updateAjax" id="updateAjax">
                    <input type="reset" value="Clear form">

                    <div id="validationMessage"></div>
                    <a href="index.php">
                        <p id="volver">Volver a la página principal</p>
                    </a>

                </div>
            </form>
        </div>
    </div>

</body>
</html>