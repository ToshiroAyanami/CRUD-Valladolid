<?php
    function conectar(){ // funcion para conectar a la base de datos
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
?>