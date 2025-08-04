<h1>PANTALLA EDITAR</h1>
<a href="index.php?main=1"><button>Volver</button></a><br><br>

<form action="" method="post">
    <h2>Editar USUARIO</h2>
        <?php $currentUser = getUserInfo($_GET['edit']);?>
    <label for="">USUARIO</label><input type="text" name="NombreUsuario" id="" value="<?php echo $currentUser['USU']; ?>"><br><br>
    <label for="">CONTRASEÑA</label><input type="text" name="ContraUsuario" id="" value="<?php echo $currentUser['CONTRA'] ?>"><br><br>
    <input type="submit" value="MODIFICAR" name="MODIFICAR">
</form>

<?php
    if(isset($_POST['MODIFICAR']) && isset($_POST['NombreUsuario']) && isset($_POST['ContraUsuario']) && !empty($_POST['NombreUsuario']) && !empty($_POST['ContraUsuario'])) {
        $usuario = $_POST['NombreUsuario'];
        $contra = $_POST['ContraUsuario'];

        $conexion = conectar();

        if(ifExist($usuario)){
            $_SESSION['MESSAGE'] = "<h2> El usuario ya existe. </h2>";
        }else{
            $query = "UPDATE usuarios SET USU='$usuario', CONTRA='$contra' WHERE ID=" . $_GET['edit'];
            if(mysqli_query($conexion, $query)){
                $_SESSION['MESSAGE'] = "<h2> Usuario modificado con éxito! </h2>"; $_SESSION['RELOAD'] = true;
            } else {
                $_SESSION['MESSAGE'] = "<h2> ERROR AL MODIFICAR USUARIO </h2>"; $_SESSION['RELOAD'] = true;
            }
        }

    } else{
        $_SESSION['MESSAGE'] = "<h2> Por favor, completa todos los campos. </h2>"; $_SESSION['RELOAD'] = true;
    }

    function getUserInfo($id) { //funcion para obtener la informacion del usuario
        $conexion = conectar();
        $query = "SELECT * FROM usuarios WHERE ID='$id'";
        $resultado = mysqli_query($conexion, $query);
        
        if(mysqli_num_rows($resultado)) {
            return mysqli_fetch_assoc($resultado);
        } else {
            return null;
        }
    }

    function conectar(){ //funcion para conectar a la base de datos
        $server="127.0.0.1";
        $user="root";
        $pass="";
        $db="demospace";

        $conex =mysqli_connect($server,$user,$pass,$db);

        if($conex -> connect_errno){
            die("conexion fallida".$conex -> connect_errno);
        }else{
            return $conex;
        }
    }   

    function ifExist($user){ //funcion para verificar si el otro usuario ya tiene el mismo nombre 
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

