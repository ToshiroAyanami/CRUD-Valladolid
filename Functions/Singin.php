<?php include "conex.php";

    function SingIn($usuario, $contra){ //funcion para crear usuario
        $conexion = conectar();
        if(ifExist($usuario)){ $_SESSION['MESSAGE'] = "<h2> El usuario ya existe. </h2>"; 
        }else{
            $query = "INSERT INTO usuarios (USU, CONTRA) values ('$usuario', '$contra')";
            $resultado = mysqli_query($conexion, $query);
            if($resultado){
                $_SESSION['MESSAGE'] = "<h2> Usuario " . $usuario . " creado con exito! </h2>"; ;
            } else { echo "ERROR AL CREAR";}
        }
    }


    function ifExist($user){ //funcion para verificar si el usuario ya existe
        $conexion = conectar();
        $query = "SELECT * FROM usuarios WHERE USU='$user'";
        $resultado = mysqli_query($conexion, $query);

        if(mysqli_num_rows($resultado)){
            return true;
        } else {
            return false;
        }
    }
    ?>