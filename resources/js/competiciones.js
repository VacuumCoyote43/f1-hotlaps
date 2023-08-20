$(document).ready(function () {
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

        $.ajax({
            url: '/competiciones/update',
            type: 'POST',
            data: data,
            success: function (response) {
                toastr.success('Competicion actualizada correctamente');
            },
            error: function (response) {
                console.log(response);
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
            },
            error: function (response) {
                console.log(response);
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
            }
        });
    });
});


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

function buscar(tipo = 1){

}
