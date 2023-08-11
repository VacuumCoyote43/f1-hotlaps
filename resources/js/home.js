$(document).ready(function () {
    $('.mostrarParticipantes').click(function () {
        let competicion_id = $(this).attr('data-id');
        $('.loading-overlay').fadeIn();
        $.ajax({
            url: '/competiciones/' + competicion_id + '/participantes',
            type: 'GET',
            success: function (data) {
                $('#listado').html(data.html);
                $('#participantes-mostrar').modal('show');
                $('.loading-overlay').fadeOut();
            },
            error: function (data) {
                console.log(data);
                $('.loading-overlay').fadeOut();
            }
        });
    });
});
