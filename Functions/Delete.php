<?php $currentUser = $_GET['id']; include "conex.php";  //codigo que elimina un usuario y te redirecciona a la pantalla principal
    session_start();

    $conexion = conectar();
    $query = "DELETE FROM usuarios WHERE ID = '$currentUser'";
    if(mysqli_query($conexion, $query)){
        $_SESSION['MESSAGE'] = "<h2> Usuario eliminado con éxito! </h2>";
    } else {
        $_SESSION['MESSAGE'] = "<h2> ERROR AL ELIMINAR USUARIO </h2>";
    }
header("Location: ../index.php?main=1");
?>