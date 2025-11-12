<?php 
// vistas/formulario_editar.php: Vista para editar un registro existente

// Incluimos el esqueleto superior (menú y estructura principal)
require_once 'inicio.php'; 

// La variable $registro contiene los datos del registro a editar, pasada por el Controlador.
?>





<div class="contenido-principal">
    <h2>✍️ Editar Taxi Registrado</h2>

    <form id="formEdicion" action="Registro_Controlador.php?accion=actualizar" method="POST" onsubmit="return confirmarEnvio();">
            <input type="hidden" name="id_registro" value="<?php echo $registro['Id_registro']; ?>">

        <label for="placa">Placa:</label>
        <input type="text" id="placa" name="placa" value="<?php echo htmlspecialchars($registro['Placa']); ?>" required>

        <label for="propietario">Propietario:</label>
        <input type="text" id="propietario" name="propietario" value="<?php echo htmlspecialchars($registro['Propietario']); ?>" required>

        <label for="conductor">Conductor:</label>
        <input type="text" id="conductor" name="conductor" value="<?php echo htmlspecialchars($registro['Conductor']); ?>" required>
        
        <label for="soat">SOAT:</label>
        <input type="text" id="soat" name="soat" value="<?php echo htmlspecialchars($registro['SOAT']); ?>" required>
        
        <label for="tecnomecanica">TECNOMECANICA:</label>
        <input type="text" id="tecnomecanica" name="tecnomecanica" value="<?php echo htmlspecialchars($registro['TECNOMECANICA']); ?>" required>

        <label for="estado">Estado:</label>
        <select id="estado" name="estado" required>
            <option value="Activo" <?php echo ($registro['ESTADO'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
            <option value="Inactivo" <?php echo ($registro['ESTADO'] == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
            <option value="Mantenimiento" <?php echo ($registro['ESTADO'] == 'Mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
        </select>
        
        <br>
        <button type="submit">Guardar Cambios</button>
    </form>
</div>


<script>
    function confirmarEnvio() {
        // Evita el envío inmediato del formulario
        event.preventDefault(); 
        
        Swal.fire({
            title: '¿Confirmar Cambios?',
            text: "¿Estás seguro de que deseas guardar las modificaciones realizadas?",
            icon: 'question', // Puedes usar 'info', 'warning', 'question', etc.
            showCancelButton: true,
            confirmButtonColor: '#28a745', // Verde de éxito/guardar
            cancelButtonColor: '#6c757d', // Gris de cancelar
            confirmButtonText: 'Sí, Guardar!',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, enviamos el formulario programáticamente
                document.getElementById('formEdicion').submit();
            }
        });
        
        // El 'return false' es importante para evitar el envío normal del formulario.
        return false;
    }
</script>

<?php 
// Incluimos el cierre del HTML
require_once 'footer.php';
?>