$(document).ready(function () {
    $('#participantes').change(function () {
        let participantes = $(this).val();
        generarListadoPuntos(participantes);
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
});


function generarListadoPuntos(total){
    let html = '';
    for (let i = 1; i <= total; i++) {
        console.log(i);
        html += htmlPt(i);
    }
    $('#listado-puntos').html(html);
}

function htmlPt(puesto) {
    let html =`
        <div class="d-flex p-1 participante list-item p-2">
            <label for="participante-${puesto}">${puesto < 10 ? '0'+puesto : puesto}º</label>
            <input id="participante-${puesto}" name="participante-${puesto}" type="text"class=" form-control form-control-sm ms-4" placeholder="PT">
        </div>
    `;

    return html;
}
