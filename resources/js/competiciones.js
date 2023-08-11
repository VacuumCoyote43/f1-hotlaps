$(document).ready(function () {
    $('#participantes').change(function () {
        let participantes = $(this).val();
        generarListadoPuntos(participantes);
    });
});


function generarListadoPuntos(total){
    let html = '';
    for (let i = 1; i <= total; i++) {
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
