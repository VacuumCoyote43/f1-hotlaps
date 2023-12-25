$(document).ready(function() {
    $('.ver-circuito').click(function() {
        let circuito = $(this).data('circuito');
        let html = `
            <img src="${circuito}" class="img-fluid" alt="Responsive image">
        `;
        $('#modalcircuito .modal-body').html(html);
        $('#modalcircuito').modal('show');
    });

    $('.modal-crear-circuito').click(function() {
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

});
