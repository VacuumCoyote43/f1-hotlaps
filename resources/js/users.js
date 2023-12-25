$(document).ready(function() {
    $('#foto').change(function() {
        //obtener el val de la ocpion seleccionada
        let foto = $(this).val();
        console.log(foto);
        $('#profile_prev').attr('src', foto);
    });

    $('#changepasswordModal').click(function() {
        //mostrar un modal con los campos para cambiar la contraseña
        $('#modalchangepassword').modal('show');
        //obtener el id del usuario
        let id = $(this).data('id');
        //asignar el id al campo oculto del formulario
        $('#id').val(id);
    });

    $('#changepassword').click(function() {
        //obtener los datos del formulario
        let datos = {
            new_password: $('#enterNewPassword').val(),
        }
        $('.loading-overlay').fadeIn();
        //token
        let token = $('meta[name="csrf-token"]').attr('content');
        //agregar el token a los datos
        datos._token = token;
        //enviar los datos al servidor
        $.ajax({
            url: '/change-password',
            type: 'POST',
            data: datos,
            success: function(response) {
                //ocultar el modal
                $('#modalchangepassword').modal('hide');
                //mostrar un mensaje de exito
                toastr.success('Contraseña actualizada correctamente', 'Exito!');
                $('#enterNewPassword').val('');
                $('.loading-overlay').fadeOut();
            },
            error: function(error) {
                console.log(error);
                //mostrar un mensaje de error
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Algo salió mal!'
                });
                $('.loading-overlay').fadeOut();
            },
            finally: function() {
                $('.loading-overlay').fadeOut();
            }
        });
    }
    );

    $('#save').click(function() {
        let datos = $('.form-user').serializeArray();
        datos.push({ name: 'piloto_id', value:$('#foto').find(":selected").data("id") });

        let url ='';

        if(typeof $('#password').val() == 'undefined'){
            url = '/user/update';
        }else{
            url = '/user/store';
        }
        $('.loading-overlay').fadeIn();
        $.ajax({
            url: url,
            type: 'POST',
            data: datos,
            success: function(response) {
                //mostrar un mensaje de exito
                toastr.success(response.mensaje, 'Exito!');
                //recargar la tabla
                $('.loading-overlay').fadeOut();

                window.location.href = '/user/listado';
            },
            error: function(error) {
                console.log(error);
                //mostrar un mensaje de error
                toastr.error(error.responseJSON, 'Error!');
                $('.loading-overlay').fadeOut();
            },
            finally: function() {
                $('.loading-overlay').fadeOut();
            }
        });
    });

    $('#heading-search').on('click', function() {
        // Toggle del contenido colapsable con slideToggle
        $('#collapse-content').slideToggle();
    });
});
