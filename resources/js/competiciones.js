let activeTab = 'practice-1';

$(document).ready(function () {

    $('.ver-resultados').click(function () {
        let circuito = $(this).data('circuito');
        let competicion = $(this).data('competicion');

        $.ajax({
            url: '/competiciones/resultados/'+ circuito + '/' + competicion,
            type: 'GET',
            success: function (response) {

                $('#modal_resultados .modal-body').html();
                $('#modal_resultados .modal-body').html(response);
                generarComportamientoTabs();
                $('#modal_resultados').modal('show');
            },
            error: function (response) {
                console.log(response);
            }
        });
    });

    $('#participantes').change(function () {
        let participantes = $(this).val();
        generarListadoPuntos(participantes);
    });

    $('.participante-input').change(function () {
        let index = $(this).data('index');
        let value = $(this).val();

        let continuar = true;
        while(continuar){
            index++;
            let input = $('#participante-'+index);
            if(input.length > 0){
                input.val(value);
            }else{
                continuar = false;
            }
        }
    });

    $('#save').click(function () {
        let data = $('#form-competicion').serializeArray();
        let url = '';
        //si comp_id no tiene valor es que es una competicion nueva
        if($('#comp_id').val() == ''){
            url = '/competiciones/store';
        }else{
            url = '/competiciones/update';
        }
        $('.loading-overlay').fadeIn();
        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            success: function (response) {
                toastr.success('Competicion actualizada correctamente');
                if($('#comp_id').val() == ''){
                    window.location.href = '/competiciones/'+response.competicion_id+'/edit';
                }
                $('.loading-overlay').fadeOut();
            },
            error: function (response) {
                console.log(response);
                toastr.error(response.responseJSON.error);
                $('.loading-overlay').fadeOut();
            }
        });

    });

    $('#add_circuito').click(function () {
        $('#modal_circuito').modal('show');
    });

    $('#form-circuito').submit(function (e) {
        e.preventDefault();
        let data = new FormData(this);
        console.log(data);

        $('.loading-overlay').fadeIn();

        $.ajax({
            url: '/circuitos/store',
            type: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: function (response) {
                toastr.success('Circuito añadido correctamente');
                $('#modal_circuito').modal('hide');
                $('#form-circuito')[0].reset();
                $('.loading-overlay').fadeOut();
            },
            error: function (response) {
                console.log(response);
                $('.loading-overlay').fadeOut();
            }
        });

    });

    $('#heading-search').on('click', function() {
        // Toggle del contenido colapsable con slideToggle
        $('#collapse-content').slideToggle();
    });

    $('#search').click(function () {
        $('.loading-overlay').fadeIn();
        let tipo = $(this).data('tipo');

        $.ajax({
            url: '/competiciones?tipo='+tipo,
            type: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
            data: {
                'nombre': $('#nombre').val(),
                'user.name': $('#user.name').val(),
            },
            success: function(response){
                $('.loading-overlay').fadeOut();
            },
            finally: function(){
                $('.loading-overlay').fadeOut();
            }
        });
    });

    $('#add_circuito_exitente').click(function () {
        $('.select-circuitos').removeClass('d-none');
    });

    $('.btn_add_circuito').click(function () {
        let circuito = $('#circuitos_select').val();
        let competicion = $('#id_competicion').val();
        $('.loading-overlay').fadeIn();
        $.ajax({
            url: '/competiciones/add_circuito',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data:{
                'circuito': circuito,
                'competicion': competicion
            },
            success: function(response){
                toastr.success('Circuito añadido correctamente');
                $('.select-circuitos').addClass('d-none');
                window.location.reload();
            },
            error: function(response){
                console.log(response);
                $('.loading-overlay').fadeOut();
            }
        });
    });

    $('.btn_add_piloto').click(function () {
        let piloto = $('#pilotos_select').val();
        let competicion = $('#id_competicion').val();
        $('.loading-overlay').fadeIn();
        $.ajax({
            url: '/competiciones/add_piloto',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data:{
                'piloto': piloto,
                'competicion': competicion
            },
            success: function(response){
                toastr.success('Piloto añadido correctamente');
                $('.select-pilotos').addClass('d-none');
                window.location.reload();
            },
            error: function(response){
                console.log(response);
                toastr.error(response.responseJSON.error);
                $('.loading-overlay').fadeOut();
            }
        });
    });

    $('.btn-delete-piloto').click(function () {
        let user = $(this).data('user');
        let competicion = $(this).data('competicion');

        Swal.fire({
            title: '¿Estas seguro?',
            text: "No podras revertir esta acción",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar'
            }).then((result) => {
            if (result.isConfirmed) {
                $('#loading-overlay').fadeIn();
                $.ajax({
                    url: '/competiciones/delete_user/'+competicion+'/'+user,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response){
                        //add timer to toast then reload
                        toastr.success('Piloto eliminado correctamente');
                        window.location.reload();
                    },
                    error: function(response){
                        console.log(response);
                        $('.loading-overlay').fadeOut();
                    }
                });
            }
        });
    });

    $('#add_piloto').click(function () {
        $('.select-pilotos').removeClass('d-none');
    });

    if($('#mssg').length){
        toastr.success($('#mssg').val());
        //remove the message from the url
        window.history.replaceState({}, document.title, "/" + "competiciones/show/"+$('#comp_id').val());
    }

    if($('#mssg-listado').length){
        Swal.fire({
            title: 'Cupo de pilotos completado',
            text: $('#mssg-listado').val(),
            icon: 'warning',
            theme: 'dark',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                window.history.replaceState({}, document.title, "/" + "competiciones?tipo=3");
            }
        );

        //remove the message from the url
    }

    $('.delete_competicion').click(function () {
        let competicion = $(this).data('id');

        Swal.fire({
            title: '¿Estas seguro?',
            text: "No podras revertir esta acción",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar'
            }).then((result) => {
            if (result.isConfirmed) {
                $('#loading-overlay').fadeIn();
                $.ajax({
                    url: '/competiciones/delete_competicion/'+competicion,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response){
                        //add timer to toast then reload
                        toastr.success('Competicion eliminada correctamente');
                        window.location.reload();
                    },
                    error: function(response){
                        console.log(response);
                        $('.loading-overlay').fadeOut();
                    }
                });
            }
        });
    });


    initSelect2();
});

function initSelect2(){
    $('#vehiculo').select2({
        placeholder: 'Selecciona un vehiculo',
        containerCssClass: 'form-select',
        ajax: {
            url: '/vehiculos/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                };
            },
            processResults: function (data) {
                return {
                    results:$.map(data, function (item) {
                        return {
                          id:item.id,
                          text:item.text
                        }
                      })
                };
            }
        },
        createTag: function (params) {
            var term = $.trim(params.term);

            if (term === '') {
              return null;
            }

            return {
              id: 'new:'+term,
              text: term,
              newTag: true // add additional parameters
            }
        },
        minimumInputLength: 2,
        tags: $('#vehiculo').data('dynamic') == 1 ? true : false,
    });

    if($('#vehiculo').data('id') != ''){
        let id = $('#vehiculo').data('id');
        $('#vehiculo').val(id).trigger('change');
    }

    $('#juego').select2({
        placeholder: 'Selecciona un juego',
        containerCssClass: 'form-select',
        ajax: {
            url: '/juegos/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                };
            },
            processResults: function (data) {
                return {
                    results:$.map(data, function (item) {
                        console.log(item);
                        return {
                          id:item.id,
                          text:item.text
                        }
                      })
                };
            },
        },
        createTag: function (params) {
            var term = $.trim(params.term);

            if (term === '') {
              return null;
            }

            return {
              id: 'new:'+term,
              text: term,
              newTag: true // add additional parameters
            }
        },
        minimumInputLength: 3,
        tags: $('#juego').data('dynamic') == 1 ? true : false,
    });

    if($('#juego').data('id') != ''){
        let id = $('#juego').data('id');
        $('#juego').val(id).trigger('change');
    }

    $('#tags').select2({
        placeholder: 'Selecciona varios tags',
        containerCssClass: 'form-select',
        ajax: {
            url: '/tags/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                };
            },
            processResults: function (data) {
                return {
                    results:$.map(data, function (item) {
                        console.log(item);
                        return {
                          id:item.id,
                          text:item.text
                        }
                      })
                };
            }
        },
        createTag: function (params) {
            var term = $.trim(params.term);

            if (term === '') {
              return null;
            }

            return {
              id: 'new:'+term,
              text: term,
              newTag: true // add additional parameters
            }
        },
        minimumInputLength: 1,
        tags: $('#tags').data('dynamic') == 1 ? true : false,
        multiple: true,
    });

}


function generarListadoPuntos(total){
    let html = '';
    for (let i = 1; i <= total; i++) {
        console.log(i);
        html += htmlPt(i);
    }
    $('#listado-puntos').html(html);

    $('.participante-input').change(function () {
        let index = $(this).data('index');
        let value = $(this).val();

        let continuar = true;
        while(continuar){
            index++;
            let input = $('#participante-'+index);
            if(input.length > 0){
                input.val(value);
            }else{
                continuar = false;
            }
        }
    });
}

function htmlPt(puesto) {
    let html =`
        <div class="col-lg-2 col-md-3 col-sm-4 col-12 d-flex p-1 participante list-item p-2">
            <label for="participante-${puesto}">${puesto < 10 ? '0'+puesto : puesto}º</label>
            <input id="participante-${puesto}" name="participante-${puesto}" type="text" data-index="${puesto}" class="participante-input form-control form-control-sm ms-4" placeholder="PT">
        </div>
    `;

    return html;
}

function generarComportamientoTabs(){
    activeTab = 'practice-1';
    $('.btn-tab').click(function () {
        let tab = $(this).data('content');

        $(`#${activeTab}`).addClass('d-none');
        $(`#${tab}`).removeClass('d-none');

        activeTab = tab;
    });

    $('.btn-leyenda').click(function () {
        $('#leyenda').toggleClass('d-none');
        $('#text-leyenda').toggleClass('d-none');
        $('#text-leyenda-hide').toggleClass('d-none');


    });

}
