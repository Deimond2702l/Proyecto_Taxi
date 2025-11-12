
function confirmarEliminarSwal(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir la eliminación!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, ¡Eliminar!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Si el usuario confirma, redirige al enlace real de eliminación
            window.location.href = 'Registro_Controlador.php?accion=eliminar&id=' + id;
        }
    });
}

// Para la confirmación de Edición, es similar pero con un icono diferente
function confirmarActualizarSwal(id) {
    window.location.href = 'Registro_Controlador.php?accion=actualizar&id=' + id;
}
