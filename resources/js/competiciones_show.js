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

    if($('#mssg').length){
        toastr.success($('#mssg').val());
        //remove the message from the url
        window.history.replaceState({}, document.title, "/" + "competiciones/show/"+$('#comp_id').val());
    }
});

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
