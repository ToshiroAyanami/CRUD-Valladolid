<H1>PANTALLA LOGIN</H1> <br>
<form action="" method="post">
    <h2>LOGIN / CREAR USUARIO</h2>
    <label for="">USUARIO</label><input type="text" name="NombreUsuario" id=""><br><br>
    <label for="">CONTRASEÑA</label><input type="password" name="ContraUsuario" id=""><br><br>
    <input type="submit" value="Crear Usuario" name="CrearUsuario">
    <input type="submit" value="Iniciar Sesion" name="IniciarSesion">
</form>

<?php
    if(isset($_POST['NombreUsuario']) && isset($_POST['ContraUsuario']) && !empty($_POST['NombreUsuario']) && !empty($_POST['ContraUsuario'])) { //verificar si no estan vacios 
        $usuario = $_POST['NombreUsuario'];
        $contra = $_POST['ContraUsuario'];

        if(isset($_POST['CrearUsuario'])) { //verificar si se presiono el boton de crear usuario
            include "functions/singin.php";
            SingIn($usuario, $contra);
        } else if (isset($_POST['IniciarSesion'])) { //verificar si se presiono el boton de iniciar sesion
            include "functions/login.php";
            login($usuario, $contra);
        }
    }else { $_SESSION['MESSAGE'] = "<h2> Por favor, completa todos los campos. </h2>"; $_SESSION['RELOAD'] = true; } //mensaje de error si los campos estan vacios
?>