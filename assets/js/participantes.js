$(document).ready(function() { // No hace falta async aquí

    const tblUser = $('#userTable').DataTable({ // Cambiado para que coincida con tu HTML
        ajax: {
            url: '?url=participantes&type=main', // Referencia explícita al controlador
            method: 'POST',
            data: {
                getParticipantes: true // Coincide con tu PHP
            },
            dataSrc: '' 
        },
        columns: [
            {data: 'id'},    
            {data: 'cedula'}, // Invertí el orden para que coincida con tus <th> del HTML
            {data: 'nombre'},
            {data: 'email'},
            {
                data: null, 
                render: (data) => {
                    const btnEditar = `<button value="${data.id}" type="button" class="btn btn-primary ms-2 mt-1 btn-modificar">Modificar</button>`;
                    const btnEliminar = `<button value="${data.id}" type="button" class="btn btn-danger ms-2 mt-1 btn-eliminar">Eliminar</button>`;
                    return `${btnEliminar} ${btnEditar}`;
                }
            }
        ],
        autoWidth: false,
        columnDefs: [
            { targets: [0, 1, 2, 3], className: 'tabla' },
            { orderable: false, className: 'acciones', targets: [4] }
        ],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
        }
    });

    // Evento Eliminar
    $(document).on('click', '.btn-eliminar', function() {
        const idParticipantes = this.value; // Nombre que espera tu PHP

        if (confirm('¿Está seguro de eliminar este usuario?')) {
            $.ajax({
                url: '?url=participantes&type=main', 
                method: 'POST',
                dataType: 'JSON',
                data: {
                    idParticipantes: idParticipantes, // Coincide con $_POST["idParticipantes"]
                    deleteParticipantes: true        // Coincide con $_POST["deleteParticipantes"]
                },
                success: function(response) {
                    alert("Operación realizada con éxito");
                    tblUser.ajax.reload();
                },
                error: function(err) {
                    console.error("Error al eliminar:", err);
                }
            });
        }
    });

    $(document).on('click', '.btn-modificar', function() {
        window.location.href = '?url=participantes&type=update&id=' + this.value;
    });
});