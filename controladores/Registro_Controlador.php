<?php
// controladores/RegistroControlador.php: Maneja las acciones de la tabla 'registro'

// 1. Incluir dependencias: Conexión y Modelo
require_once '../conexiones/conexion.php'; 
require_once '../modelos/Registro_Modelo.php';

// Crear una instancia del Modelo, pasándole la conexión
$modelo = new RegistroModelo($conn);

// 2. Identificar la acción solicitada (por defecto, listamos)
$accion = $_GET['accion'] ?? 'listar';

// --- Lógica del Controlador ---

// Acción: LISTAR (READ)
if ($accion == 'listar') {
    // La 'C' llama a la 'M'
    $datos_registros = $modelo->obtenerTodos(); 
    
    // La 'C' llama a la 'V'
    require_once '../vistas/listado_registros.php';
} 

// Acción: CREAR (CREATE)
else if ($accion == 'crear') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $placa = $_POST['placa'] ?? '';
        $propietario = $_POST['propietario'] ?? '';
        $conductor = $_POST['conductor'] ?? '';
        $soat = $_POST['soat'] ?? '';
        $tecnomecanica = $_POST['tecnomecanica'] ?? '';
        $estado = $_POST['estado'] ?? 'Activo';

        // Llama al método de inserción del Modelo
        $exito = $modelo->insertarRegistro($placa, $propietario, $conductor, $soat, $tecnomecanica, $estado);
        
        // ...
        // Redirige al listado con un mensaje
        if ($exito) {
            // REDIRECCIÓN CORREGIDA: Apunta al mismo controlador, acción listar
            header('Location: Registro_Controlador.php?accion=listar&mensaje=RegistroExitoso');
            exit();
        } else {
            // REDIRECCIÓN CORREGIDA: Apunta al mismo controlador, acción listar
            header('Location: Registro_Controlador.php?accion=listar&mensaje=ErrorDB');
            exit();
        }
    } else {
    // Muestra el formulario para crear
        require_once '../vistas/formulario_crear.php';
    }
}

// Acción: ACTUALIZAR (UPDATE)
else if ($accion == 'actualizar') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // --- PROCESAR ENVÍO DEL FORMULARIO (POST) ---
        
        // 1. Capturar datos del POST
        $id = $_POST['id_registro'] ?? null; // ID viene del campo oculto
        $placa = $_POST['placa'] ?? '';
        $propietario = $_POST['propietario'] ?? '';
        $conductor = $_POST['conductor'] ?? '';
        $soat = $_POST['soat'] ?? '';
        $tecnomecanica = $_POST['tecnomecanica'] ?? '';
        $estado = $_POST['estado'] ?? 'Activo';

        // 2. Llama al método de actualización del Modelo
        $exito = $modelo->actualizarRegistro($id, $placa, $propietario, $conductor, $soat, $tecnomecanica, $estado);
        
        // 3. Redirige al listado con un mensaje
        if ($exito) {
            header('Location: Registro_Controlador.php?accion=listar&mensaje=ActualizacionExito');
            exit();
        } else {
            header('Location: Registro_Controlador.php?accion=listar&mensaje=ErrorDB');
            exit();
        }
        
    } else {
        // --- MOSTRAR FORMULARIO DE EDICIÓN (GET) ---
        
        // 1. Verificar ID y obtener datos
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $id_a_editar = $_GET['id'];
            
            // Llama al Modelo para obtener el registro (usando obtenerPorId)
            $registro = $modelo->obtenerPorId($id_a_editar);
            
            if ($registro) {
                // 2. Muestra el formulario precargado
                require_once '../vistas/formulario_editar.php';
            } else {
                // Si el ID no existe en la DB
                header('Location: Registro_Controlador.php?accion=listar&mensaje=ErrorID');
                exit();
            }
        } else {
            // Si el ID falta en la URL
            header('Location: Registro_Controlador.php?accion=listar&mensaje=ErrorID');
            exit();
        }
    }
}

// Acción: ELIMINAR (DELETE)
else if ($accion == 'eliminar') {
    // 1. Verificar que se haya pasado un ID por la URL
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id_a_eliminar = $_GET['id'];
        
        // 2. Llama al método de eliminación del Modelo
        // Nota: Asumiendo que ya has actualizado modelos/Registro_Modelo.php con la función eliminarRegistro($id).
        $exito = $modelo->eliminarRegistro($id_a_eliminar);
        
        // 3. Redirige al listado con un mensaje de estado
        if ($exito) {
            // Redirige a la misma página del controlador, a la acción listar
            header('Location: Registro_Controlador.php?accion=listar&mensaje=EliminacionExito');
            exit();
        } else {
            header('Location: Registro_Controlador.php?accion=listar&mensaje=ErrorDB');
            exit();
        }
    } else {
        // Si no hay ID, redirigimos al listado con un error de ID
        header('Location: Registro_Controlador.php?accion=listar&mensaje=ErrorID');
        exit();
    }
}

// Acción: BUSCAR (SEARCH)
else if ($accion == 'buscar') {
    // 1. Obtener el término de búsqueda de la URL
    $termino_busqueda = $_GET['termino'] ?? '';

    if (!empty($termino_busqueda)) {
        // 2. Llama al método de búsqueda del Modelo
        // Nota: Asumiendo que ya añadiste buscarRegistros() al Modelo
        $datos_registros = $modelo->buscarRegistros($termino_busqueda);

        // 3. Incluye la vista de listado para mostrar los resultados
        require_once '../vistas/listado_registros.php';
    } else {
        // Si no se proporcionó un término, redirigir al listado normal
        header('Location: Registro_Controlador.php?accion=listar');
        exit();
    }
}

// ... (código existente hasta el final)

// 3. Cerrar la conexión (Buena práctica)
if ($conn) {
    $conn->close();
}
?>