<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
    <?php 
    if(!isset($_SESSION)) { //seccion de inicio de sesion, se crea si no existe
        session_start();
    }

    if (isset($_SESSION['user']) && isset($_GET['edit'])) { //nevegacion de la pagina, se basa en la sesion y en la variable GET
        include("Screens/Edit.php");
    } else if (isset($_SESSION['user']) && isset($_GET['main'])) {
        include("Screens/Table.php");
    } else {
        include("Screens/CreateOrLogIn.php");
    }

    if(isset($_SESSION['MESSAGE'])) { //se usa sessiones para tener mensajes de error o de exito y se elimina despues de ser mostrados
        echo $_SESSION['MESSAGE'];
        unset($_SESSION['MESSAGE']);
    }
    ?> 
</body>
</html>