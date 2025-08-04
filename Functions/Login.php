<?php include "conex.php";

    function login($usuario, $contra){ //funcion para iniciar sesion
        $conexion = conectar();
        $query = "SELECT * FROM usuarios WHERE USU='$usuario' AND CONTRA='$contra'";
        $resultado = mysqli_query($conexion, $query);

        if(mysqli_num_rows($resultado)){
            $row = mysqli_fetch_assoc($resultado);

            $_SESSION['user'] = $row['USU'];
            $_SESSION['MESSAGE'] = "<h2> Bienvenido, " . $row['USU'] . "! </h2>"; 
            
            header("Location: index.php?main=1");
            
            mysqli_free_result($resultado);
        } else { $_SESSION['MESSAGE'] = "<h2> ERROR AL INICIAR SESION </h2>"; $_SESSION['RELOAD'] = true;}
    }
?>