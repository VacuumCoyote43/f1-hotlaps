let piloto_selected = null;

$(document).ready(function () {
    $('#add_time').click(function () {
        $('#modal_registro').modal('show');
        $('#tiempo').attr('disabled',false);
        $('#offtrack').attr('disabled',false);
        if(piloto_selected != null){
            $('#user_id').val(piloto_selected);
        }
    });

    $('.btn-tab').click(function () {
        let tab = $(this).data('content');
        let circuito = $(this).data('circuito');
        let tanda = $(this).data('tanda');
        let es_libre = $(this).data('es_libre');
        let competicion_id = $(this).data('competicion');

        cargarLeaderBoard(circuito,tanda,es_libre,competicion_id);
    });

    $('#user_id').change(function () {
        piloto_selected = $(this).val();
    });

    $('#save_registro').click(function () {
        let data = $('#form-registro').serializeArray();
        let circuito = $(this).data('circuito');
        let competicion_id = $('#comp_id').val();
        console.log(data);
        $.ajax({
            url: '/circuitos/'+circuito+'/'+competicion_id+'/registro',
            type: 'POST',
            data: data,
            success: function (response) {
                toastr.success('Registro añadido correctamente');
                $('#modal_registro').modal('hide');
                cargarLeaderBoard(circuito,response.tanda,response.es_libre == 1 ? true : false, competicion_id);
                $('#form-registro')[0].reset();
            },
            error: function (response) {
                toastr.error(response.responseJSON.error);
            }
        });
    });

    $('#end_sesion').click(function () {
        let circuito = $(this).data('circuito');
        let tanda = $(this).data('tanda');
        let es_libre = $(this).data('es_libre');
        let competicion_id = $(this).data('competicion');
        $.ajax({
            url: '/circuitos/end_sesion/'+circuito+'/'+competicion_id,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {tanda:tanda,es_libre:es_libre},
            success: function (response) {
                toastr.success('Sesion finalizada correctamente');
                $('#modal_registro').modal('hide');
                window.location.reload();
            },
            error: function (response) {
                toastr.error(response.responseJSON.error);
            }
        });

    });

    $('#save_sesion').click(function () {
        let circuito = $(this).data('circuito');
        let competicion_id = $(this).data('competicion');
        $.ajax({
            url: '/circuitos/save_sesion/'+circuito+'/'+competicion_id,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {},
            success: function (response) {
                toastr.success('Sesion guardada correctamente');
                $('#modal_registro').modal('hide');

                window.location.href = '/competiciones/show/'+response.competicion_id;
            },
            error: function (response) {
                toastr.error(response.responseJSON.error);
            }

        });
    });

    $('#dnf').click(function () {
        $('#tiempo').attr('disabled',$(this).is(':checked'));
        $('#offtrack').attr('disabled',$(this).is(':checked'));
    });

    $('#tiempo').change(function () {

        if($(this).val() != ''){

           //formatee el tiempo
            let tiempo = $(this).val();
            if(tiempo.includes('OT ')){
                tiempo = tiempo.replace('OT ', '');
                $('#offtrack').prop('checked',true);
            }
            let tiempo_array = tiempo.split(':');
            let minutos = tiempo_array[0];
            let segundos = tiempo_array[1].split('.');
            let milisegundos = segundos[1];
            segundos = segundos[0];

            if(segundos.length == 1){
                segundos = '0'+segundos;
            }
            if(milisegundos.length == 1){
                milisegundos = '0'+milisegundos;
            }

            $(this).val(minutos+':'+segundos+':'+milisegundos);
        }
    });

});


function cargarLeaderBoard(circuito,tanda,es_libre,competicion_id){
    $.ajax({
        url: '/circuitos/leaderboard/'+circuito+'/'+competicion_id+'/'+tanda+'/'+es_libre,
        type: 'GET',
        success: function (response) {
            if(response.fastter_lap != null){
                $('#fastter_lap_sesion_name').html(response.fastter_lap.user.name);
                $('#fastter_lap_sesion_time').html(response.fastter_lap.tiempo);
                $('#fastter_lap_sesion').removeClass('d-none');
            }
            $('#leaderboard').html(response.html);
        },
        error: function (response) {
            console.log(response);
        }
    });
}
