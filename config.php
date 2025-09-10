<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if(defined('ROOT')) {
}
else{
  define('ROOT', $_SERVER['DOCUMENT_ROOT']."/");
}

$dominio="divertenti";
$titulo_sistema="Sistema de ventas";
$dir_sistema="app/ventas";

//para validar sesion activa sesion.php
if (!defined('URL_SISTEMA')) {
  define('URL_SISTEMA', "https://".$_SERVER['HTTP_HOST']."/".$dir_sistema."/");
}

//rutas fisicas servidor /home/tienda/public_html/
$dir_inicio=$_SERVER['DOCUMENT_ROOT'].'/'.$dir_sistema;  //ej: /home/tienda/public_html//
$dir_erp   =$_SERVER['DOCUMENT_ROOT'].'/'.$dir_sistema;
$dir_pdo=$_SERVER['DOCUMENT_ROOT']."/".$dir_sistema."/include/";
$dir_include=$_SERVER['DOCUMENT_ROOT']."/".$dir_sistema."/include/";
$dir_clientes=ROOT.$dir_sistema."/clientes/";
$dir_usuarios=ROOT.$dir_sistema."/usuarios/";

//Url navegador 
$url_clientes="https://";
$url_img="https://www.".$dominio.".cl/".$dir_sistema."/images/";
$url_root="https://www.".$dominio.".cl/".$dir_sistema."/";
$url_sitio="https://".$_SERVER['HTTP_HOST']."/";


$titulo_correo_soporte="Soporte ".$dominio." <noresponder@".$dominio.".cl>";
$nombre_empresa=$dominio;


if(defined('WEB')) {
}
else{
  define('WEB', "https://".$_SERVER['HTTP_HOST']."/" .$dir_sistema."/" );
}


?>
