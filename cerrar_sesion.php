<?
session_status() === PHP_SESSION_ACTIVE ?: session_start();
include "config.php";

 $rutai=$url_root."login.php";

 //Borramos  registros tablas temporales
 require($dir_include."pdo.php");
 if (isset($_SESSION['usuario_id']))
 {
	$id_usuario=intval($_SESSION['usuario_id'] );
	$sql="DELETE FROM ppto_temp_encabezado WHERE id_usuario=".$id_usuario;
	$step=$pdo->prepare($sql);
	$step->execute();
   
	$sql="DELETE FROM ppto_temp_detalle WHERE id_usuario=".$id_usuario;
	$step=$pdo->prepare($sql);
	$step->execute();
   
	$sql="DELETE FROM ppto_temp_detalle WHERE id_usuario=".$id_usuario;
	$step=$pdo->prepare($sql);
	$step->execute();
 }
 
 //fin borrado registro tablas temporales

$_SESSION["token"]="";
//$_SESSION["usuario_id"]=0;  no activar sino se inicializa con cada click del sitio
$_SESSION["usuario_nombre"]=0;

	
session_unset();
//session_destroy();


 echo "<script type='text/javascript'>
         	window.location='$rutai';
			</script>"; 
 ?>
 