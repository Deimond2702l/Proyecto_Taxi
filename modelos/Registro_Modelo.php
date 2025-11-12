<?php
// modelos/RegistroModelo.php

class RegistroModelo {
    private $conn;

    // El constructor recibe la conexión de la base de datos
    public function __construct($db_conn) {
        $this->conn = $db_conn;
    }

    // Función (C)reate: Inserta un nuevo registro
    public function insertarRegistro($placa, $propietario, $conductor, $soat, $tecnomecanica, $estado) {
        // **Usando Sentencias Preparadas (Mejor seguridad)**
        $sql = "INSERT INTO registro (Placa, Propietario, Conductor, SOAT, TECNOMECANICA, ESTADO) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        // "ssssss" indica que todos los parámetros son strings
        $stmt->bind_param("ssssss", $placa, $propietario, $conductor, $soat, $tecnomecanica, $estado);
        
        // Retorna true o false
        return $stmt->execute();
    }

    // Función (R)ead: Obtiene todos los registros
    public function obtenerTodos() {
        $sql = "SELECT * FROM registro ORDER BY Id_registro DESC";
        $resultado = $this->conn->query($sql);
        return $resultado; // Retorna el objeto mysqli_result
    }
    
    /**
     * Función (U)pdate - Paso 1: Obtiene un registro por su ID para precargar el formulario de edición.
     */
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM registro WHERE Id_registro = ?";
        $stmt = $this->conn->prepare($sql);
        
        // "i" indica que el parámetro es un entero (ID)
        $stmt->bind_param("i", $id); 
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        // Retorna un array asociativo con la única fila encontrada
        return $resultado->fetch_assoc();
    }
    
    /**
     * Función (U)pdate - Paso 2: Ejecuta la actualización en la base de datos.
     */
    public function actualizarRegistro($id, $placa, $propietario, $conductor, $soat, $tecnomecanica, $estado) {
        $sql = "UPDATE registro SET Placa = ?, Propietario = ?, Conductor = ?, SOAT = ?, TECNOMECANICA = ?, ESTADO = ? WHERE Id_registro = ?";
        $stmt = $this->conn->prepare($sql);
        // "ssssssi" indica 6 strings y 1 integer (el ID)
        $stmt->bind_param("ssssssi", $placa, $propietario, $conductor, $soat, $tecnomecanica, $estado, $id);
        
        return $stmt->execute();
    }

    /**
     * Función (D)elete: Elimina un registro de la base de datos por su ID.
     */
    public function eliminarRegistro($id) {
        $sql = "DELETE FROM registro WHERE Id_registro = ?";
        $stmt = $this->conn->prepare($sql);
        
        // "i" indica que el parámetro es un entero (ID)
        $stmt->bind_param("i", $id); 
        
        return $stmt->execute();
    }

    /**
     * Función (S)earch: Busca registros por Placa, Propietario o Conductor.
     */
    public function buscarRegistros($termino) {
        // Usamos LIKE para buscar coincidencias. '%' son comodines.
        $sql = "SELECT * FROM registro WHERE Placa LIKE ? OR Propietario LIKE ? OR Conductor LIKE ?";
        $stmt = $this->conn->prepare($sql);
        
        // El término debe envolverse en % para buscar coincidencias en cualquier parte de la cadena
        $param_like = '%' . $termino . '%';
        
        // "sss" indica tres parámetros de tipo string
        $stmt->bind_param("sss", $param_like, $param_like, $param_like);
        $stmt->execute();
        
        return $stmt->get_result(); // Retorna el objeto mysqli_result
    }
}
?>