<?php 
// vistas/inicio.php: Estructura HTML base (Vista principal)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEMA DE INFORMACION TAXIS LA MANCHA AMARILLA</title>
    
    <link rel="stylesheet" href="../assets/css/estilos.css">
    
    <link rel="stylesheet" href="../assets/fonts/fuente.css"> 
    
</head>
<body>
    <header class="menu-taxi">
        <div class="logo">TAXI</div>
        <nav>
            <a href="Registro_Controlador.php?accion=crear"><img src="../assets/img/crear.png" alt="Crear" class="icono-menu"> CREAR TAXI (C)</a>
            <a href="Registro_Controlador.php?accion=listar"><img src="../assets/img/listar.png" alt="Listar" class="icono-menu"> LISTAR TAXI (R)</a>
        </nav>
    </header>
    


    <main>
        <div class="contenido-principal">