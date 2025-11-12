<?php 
// vistas/listado_registros.php: Vista para mostrar todos los taxis (R del CRUD)

// 1. Incluimos el ESQUELETO superior (Abre <html>, <head>, <body>, <main>, <div.contenido-principal>)
require_once 'inicio.php'; 

// NOTA: La variable $datos_registros fue creada y poblada por el controlador.
?>


    <div class="banner-principal">
        <div class="titulo-banner">
            SISTEMA DE INFORMACION<br>
            TAXIS LA MANCHA AMARILLA
        </div>
    </div>
    
<div class="formulario-busqueda">
    <form action="Registro_Controlador.php" method="GET">
        <input type="hidden" name="accion" value="buscar">
        
        <label for="termino">Buscar por Placa/Propietario/Conductor:</label>
        <input type="text" id="termino" name="termino" placeholder="Ingrese término de búsqueda" required>
        
        <button type="submit">Buscar</button>
        <a href="Registro_Controlador.php?accion=listar" class="boton-limpiar">Limpiar Búsqueda</a>
    </form>
</div>




    <h2>📋 Listado de Taxis Registrados</h2>
    
   <?php if (isset($_GET['mensaje'])): ?>
        <?php if ($_GET['mensaje'] == 'RegistroExitoso'): ?>
            <p class="mensaje-exito">✅ ¡Registro guardado con éxito!</p>
        <?php elseif ($_GET['mensaje'] == 'ActualizacionExito'): ?>
            <p class="mensaje-exito">📝 ¡Registro actualizado correctamente!</p>
        <?php elseif ($_GET['mensaje'] == 'EliminacionExito'): ?>
            <p class="mensaje-exito">🗑️ ¡Registro eliminado correctamente!</p>
        <?php elseif ($_GET['mensaje'] == 'ErrorDB'): ?>
            <p class="mensaje-error">❌ Hubo un error al realizar la operación en la base de datos.</p>
        <?php elseif ($_GET['mensaje'] == 'ErrorID'): ?>
            <p class="mensaje-error">⚠️ Error: No se especificó un ID válido para la operación.</p>
        <?php endif; ?>
    <?php endif; ?>
    <?php 
    // 1. Verificamos si la variable de datos existe y si contiene filas
    if (isset($datos_registros) && $datos_registros->num_rows > 0) {
        // Si hay resultados, mostramos la tabla
        echo "<table>";
        echo "<thead><tr><th>Placa</th><th>Propietario</th><th>Conductor</th><th>SOAT</th><th>TECNOMECANICA</th><th>ESTADO</th><th>Acciones</th></tr></thead>";
        echo "<tbody>";

        // 2. Recorremos los resultados
        while($fila = $datos_registros->fetch_assoc()) {
            
            // Lógica para determinar la imagen y clase CSS del ESTADO
            $estado_texto = $fila["ESTADO"];
            $estado_img_file = '';
            $estado_class = ''; // Usaremos esta clase para dar color con CSS
            
            if ($estado_texto == 'Activo') {
                $estado_img_file = 'activo.png';
                $estado_class = 'estado-activo'; 
            } elseif ($estado_texto == 'Inactivo') {
                $estado_img_file = 'inactivo.png';
                $estado_class = 'estado-inactivo'; 
            } else {
                $estado_img_file = 'mantenimiento.png';
                $estado_class = 'estado-mantenimiento'; 
            }

            echo "<tr>";
            echo "<td>" . $fila["Placa"] . "</td>";
            echo "<td>" . $fila["Propietario"] . "</td>";
            echo "<td>" . $fila["Conductor"] . "</td>";
            echo "<td>" . $fila["SOAT"] . "</td>";
            echo "<td>" . $fila["TECNOMECANICA"] . "</td>";
            // Reemplaza las líneas 69-75 con este bloque:
            echo "<td class='" . $estado_class . "'>";
            // Simplemente imprime el texto del estado. La clase CSS ($estado_class) se encarga del color.
            echo $estado_texto; 
            echo "</td>";
            echo $estado_texto;
            echo "</td>";
            echo "<td>
                    <a href='#' onclick='confirmarActualizarSwal(" . $fila['Id_registro'] . ")'>Editar</a> | 
                    <a href='#' onclick='confirmarEliminarSwal(" . $fila['Id_registro'] . ")'>Eliminar</a>
                </td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        // Si la consulta no trae datos
        echo "<p>No hay taxis registrados todavía. Utiliza el menú 'CREAR TAXI' para añadir uno.</p>";
    }
    ?>

<?php 


// 3. Incluimos el cierre del HTML
require_once 'footer.php';
?>