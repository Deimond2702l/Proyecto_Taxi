<?php 
// vistas/formulario_crear.php
// Incluye el inicio (el menú y la estructura principal)
require_once 'inicio.php'; 
?>

<div class="contenido-principal">
    <h2>✍️ Registrar Nuevo Taxi</h2>
    
    <form action="../controladores/Registro_Controlador.php?accion=crear" method="POST">
        
        <label for="placa">Placa:</label>
        <input type="text" id="placa" name="placa" required><br>

        <label for="propietario">Propietario:</label>
        <input type="text" id="propietario" name="propietario" required><br>

        <label for="conductor">Conductor:</label>
        <input type="text" id="conductor" name="conductor" required><br>

        <label for="soat">SOAT:</label>
        <input type="text" id="soat" name="soat" required><br>

        <label for="tecnomecanica">TECNOMECANICA:</label>
        <input type="text" id="tecnomecanica" name="tecnomecanica" required><br>
        <label for="estado">Estado:</label>
        <select id="estado" name="estado" required>
            <option value="Activo">Activo</option>
            <option value="Inactivo">Inactivo</option>
            <option value="Mantenimiento">Mantenimiento</option>
        </select><br><br>

        <button type="submit">Guardar Registro</button>
    </form>
</div>

<?php 
// Incluimos el cierre del HTML
require_once 'footer.php';
?>