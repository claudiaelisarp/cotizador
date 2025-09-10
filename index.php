<?php
if (isset($_SESSION)) {
    session_destroy();
    session_unset();
}
/*
if (session_status() === PHP_SESSION_ACTIVE)
{   session_destroy();
    session_unset();
}*/

session_start(['cookie_lifetime' => 86400,]);
$_SESSION["error"]='';  //mensajes de error
//variables del usuario
$_SESSION['userAgent']="";
$_SESSION['ip']="";
$_SESSION["usuario_id"]=0;
$_SESSION['rut_empresa'] ="";
header("Location: login.php");
?>