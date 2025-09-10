<?php
header ("Expires: Fri, 14 Mar 1980 20:53:00 GMT"); //la pagina expira en fecha pasada 
header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); //ultima actualizacion ahora cuando la cargamos 
header ("Cache-Control: no-cache, must-revalidate"); //no guardar en CACHE 
header ("Pragma: no-cache"); //PARANOIA, NO GUARDAR EN CACHE 

if (in_array(@$_SERVER['REMOTE_ADDR'], 
    array('127.0.0.1', '::1', 'YOUR_IP'))) { 
    apcu_clear_cache(); 
    echo "<script>alert('success!')</script>"; 
}
else { 
    die('No valid IP'); 
} 
  
?>