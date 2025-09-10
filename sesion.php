<?php
session_status() === PHP_SESSION_ACTIVE ?: session_start();


function Validar_Usuario()
{
	// Leer ruta del sistema desde archivo en la raíz
	$ruta_txt = $_SERVER['DOCUMENT_ROOT'] . '/sistema.txt';

	if (!file_exists($ruta_txt)) {
		die("Error: No se encuentra 'sistema.txt' en la raíz.");
	}

	$dir_sistema = trim(file_get_contents($ruta_txt));
	$config_path = $_SERVER['DOCUMENT_ROOT'] . '/' . $dir_sistema . '/config.php';

	if (!file_exists($config_path)) {
		die("Error: No se encuentra config.php en '$config_path'");
	}

	include_once($config_path);

	global $url_root;

	$inicio = $url_root . "login.php";

	if (
		!isset($_SESSION['usuario_id']) ||
		empty($_SESSION['usuario_id']) ||
		intval($_SESSION['usuario_id']) === 0
	) {
		echo "<script type='text/javascript'>window.location='$inicio';</script>";
		exit;
	}
}

function Validar_Usuario2()
{
	if (file_exists("config.php")) {
		include("config.php");
	} elseif (file_exists("../config.php")) {
		include("../config.php");
	}
	global $url_root; // 👈 IMPORTANTE para usarla dentro de la función
	$inicio = $url_root . "login.php";
	if (
		!isset($_SESSION['usuario_id']) ||
		empty($_SESSION['usuario_id']) ||
		intval($_SESSION['usuario_id']) === 0
	) {
		// Redirección vía JavaScript
		echo "<script type='text/javascript'>window.location='$inicio';</script>";

		// Redirección de respaldo por header (por si JS está desactivado)
		//header("Location: $inicio");
		exit;
	}
}

function validar_sesion()
{
    // Incluir config solo si no está definida URL_SISTEMA
    if (!defined('URL_SISTEMA')) {
        // Leer la ruta del sistema desde archivo en la raíz
        $ruta_txt = $_SERVER['DOCUMENT_ROOT'] . '/sistema.txt';

        if (!file_exists($ruta_txt)) {
            die("Error: No se encuentra 'sistema.txt' en la raíz.");
        }

        $dir_sistema = trim(file_get_contents($ruta_txt));
        $config_path = $_SERVER['DOCUMENT_ROOT'] . '/' . $dir_sistema . '/config.php';

        if (!file_exists($config_path)) {
            die("Error: No se encuentra config.php en '$config_path'");
        }

        include_once($config_path); // Esto define URL_SISTEMA
    }

    // Validación de sesión
    if (
        !isset($_SESSION['usuario_id']) ||
        empty($_SESSION['usuario_id']) ||
        intval($_SESSION['usuario_id']) === 0
    ) {
        $login_url = URL_SISTEMA . "login.php";
        echo "<script>window.location.href='$login_url';</script>";
        exit;
    }
}

function inicio_todos_php()
{
	if (session_status() !== PHP_SESSION_ACTIVE) session_start();
	require("../config.php");
	include("../sesion.php");
	Validar_Usuario();
	//------------------------------------------------------------------------//
}
