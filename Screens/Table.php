<H1>PANTALLA TABLA</H1> <form action="" method="post"><input type="submit" value="CERRAR SESION" name="CerrarSesion"></form><br><br>
<?php
if(isset($_SESSION['user'])) { echo "<h2> Bienvenido ".$_SESSION['user']." </h2>";} else { //verificar si el usuario esta logueado
    session_destroy();
}
?>


<table border="1">
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>editar</th>
        <th>borrar usuario</th>
    </tr>
    <?php
    include "Functions/conex.php"; //codigo que muestra la tabla de usuarios
    $conexion = conectar();
    $query = "SELECT * FROM usuarios";
    $resultado = mysqli_query($conexion, $query);

    while($row = mysqli_fetch_assoc($resultado)) {
        if($row['USU'] == $_SESSION['user']) {
            echo "<tr>";
            echo "<td>" . $row['ID'] . "</td>";
            echo "<td>" . $row['USU'] . "</td>";
            echo '<td> <a href="index.php?edit='.$row["ID"].'"> Editar</a> </td>';
            echo "</tr>";
        } else {
            echo "<tr>";
            echo "<td>" . $row['ID'] . "</td>";
            echo "<td>" . $row['USU'] . "</td>";
            echo '<td> <a href="index.php?edit='.$row["ID"].'"> Editar</a> </td>';
            echo '<td> <a href="Functions/Delete.php?id='.$row["ID"].'"> BORRAR</a> </td>';
            echo "</tr>";
        }
    }

    mysqli_free_result($resultado);
    mysqli_close($conexion);
    ?>

    <?php if(isset($_POST['CerrarSesion'])) { unset($_SESSION['user']); header("Location: ../index.php"); /* BOTON QUE CIERRA SESSION ACTUAL */  }?>