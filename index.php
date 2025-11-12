<?php
// index.php (en la carpeta PROYECTO_TAXI/)

/**
 * Función: Punto de entrada principal de la aplicación.
 * Redirige al controlador central para manejar la solicitud de 'listar' registros.
 */
 
// 1. Usamos la función header() para redirigir la petición del navegador.
// La URL apunta al controlador principal y le pasa el parámetro 'accion=listar'.
// De esta forma, el controlador sabe qué lógica debe ejecutar primero.
header('Location: controladores/Registro_Controlador.php?accion=listar');

// 2. Usamos exit() o die() después de header() para asegurarnos de que no se envíe
// ningún otro código o HTML antes de que se complete la redirección.
exit();
?>