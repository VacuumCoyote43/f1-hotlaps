{{-- infoModalCompeticion --}}
{{-- modal --}}
<div class="modal fade modal-completo" tabindex="-1" id="infoModalCompeticion">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
        <div class="modal-header">
            <h5 class="modal-title">Uso del configurador de competiciones</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <h3>
                Selección de visibilidad de la competición
            </h3>

            <p>
                La visibilidad de la competición se puede configurar de 2 formas:
            </p>
            <ul>
                <li>
                    <strong>Pública:</strong> Cualquier usuario puede ver la competición y sus resultados.
                </li>
                <li>
                    <strong>Privada:</strong> Solo los usuarios registrados en la competición pueden verla y sus resultados.
                </li>
            </ul>
            <div class="form-group mb-3">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check"  autocomplete="off" checked>
                    <label class="btn btn-outline-success" for="es_publica">Publica</label>

                    <input type="radio" class="btn-check" autocomplete="off" >
                    <label class="btn btn-outline-danger" for="es_privada">Privada</label>
                </div>
            </div>

            <h3>
                Nombre de la competición
            </h3>
            <p>
                El nombre de la competición es el nombre que se mostrará en la lista de competiciones y en la página de la competición.
            </p>

            <h3>
                Número de intentos en libres (Int. en libres)
            </h3>
            <p>
                El número de intentos en libres es el número de intentos que se pueden realizar en la sesión de libres.
            </p>

            <h3>
                Número de tandas (Nº de tandas)
            </h3>
            <p>
                El número de tandas es el número de rondas que se realizarán en cada circuito.
            </p>

            <h3>
                Número de intentos en tandas (Nº de intentos)
            </h3>
            <p>
                El número de intentos en tandas es el número de intentos que se pueden realizar en cada tanda.
            </p>

            <h3>
                Número de participantes (Participantes)
            </h3>
            <p>
                El número de participantes es el número de pilotos que pueden participar en la competición.
            </p>

            <h3>
                Vehiculo
            </h3>
            <p>
                El vehiculo es el vehiculo que se utilizará en la competición.
            </p>

            <h3>
                Juego
            </h3>
            <p>
                El juego es el juego que se utilizará en la competición.
            </p>

            <h3>
                Tags
            </h3>
            <p>
                Los tags son palabras clave que se utilizarán para buscar la competición.
            </p>
            <h3>
                Sistema de puntuación de pilotos
            </h3>
            <ul>
                <li>
                    El sistema de puntuación de pilotos es el sistema que se utilizará para puntuar a los pilotos en cada circuito.
                </li>
                <li>
                    El sistema cogerá el número de pilotos que se haya configurado y mostrara un campo de texto para cada uno de ellos.
                </li>
                <li>
                    En cada campo de texto se podrá configurar la puntuación que se le dará al piloto en cada posición.
                </li>
                <li>
                    Para mayor comodidad al indicar el valor en un campo concreto, los siguientes campos se rellenarán automáticamente con el valor del campo anterior.
                </li>
            </ul>
            <p>
                <strong>Nota:</strong> El sistema de puntuación de pilotos se puede configurar en cualquier momento.
            </p>

            <h3>
                Guardar competición
            </h3>

            <p>
                Una vez configurada la competición, se puede guardar pulsando el botón "Guardar".
            </p>

            <h3>
                Listado de pilotos
            </h3>
            <p>
                Para añadir un piloto a la competición, se debe pulsar el botón @include('icons.circle-plus', ['color' => '#00abfb', 'width' => '24', 'height' => '24']) que se encuentra al lado del titulo "Listado de pilotos".
            </p>
            <p>
                Se mostrará un desplegable con todos los pilotos registrados en la aplicación.
            </p>
            <p>
                Además existe la opcion de usar la invitacion por enlace para que los pilotos se unan a la competición, con el boton @include('icons.link', ['color' => '#00abfb', 'width' => '24', 'height' => '24']), se generará un link.
            </p>

            <h3>
                Eliminar piloto
            </h3>
            <p>
                Para eliminar un piloto de la competición, se debe pulsar el botón @include('icons.equis', ['color' => '#dc3545' , 'width' => '24', 'height' => '24']) que se encuentra al lado del nombre del piloto.
                <br>
                <strong>Nota:</strong> Los registros de tiempos del piloto no se eliminarán, pero no se tendrán en cuenta para la clasificación.
            </p>

            <h3>
                Listado de circuitos
            </h3>

            <p>
                Para añadir un circuito a la competición, se debe pulsar el botón @include('icons.circle-plus', ['color' => '#00b341', 'width' => '24', 'height' => '24']) que se encuentra al lado del titulo "Listado de circuitos".
            </p>
            <p>
                Se mostrará un desplegable con todos los circuitos registrados en la aplicación.
            </p>
            <p>
                Para añadir un circuito que aún no está registrado en la aplicación, se debe pulsar el botón @include('icons.circle-plus', ['color' => '#00abfb', 'width' => '24', 'height' => '24']) que se encuentra al lado del titulo "Listado de circuitos".
            </p>
            <p>
                Se abrirá un modal con un formulario para añadir un nuevo circuito.
            </p>

            <h3>
                Opciones de circuito
            </h3>
            <p>
                Para ver los resultados de un circuito, se debe pulsar el botón <a class="btn btn-success"> @include('icons.results', ['color' => '#ffffff', 'width' => '34', 'height' => '34']) </a>.
            </p>
            <p>
                Para ingresar en la sesion de registro de tiempos de un circuito, se debe pulsar el botón <a class="btn btn-secondary"> @include('icons.road', ['color' => '#ff2825', 'width' => '34', 'height' => '34']) </a>.
                <br>
                <strong>Nota:</strong> Solo se puede ingresar en la sesion de registro de tiempos si la competición está abierta.
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
</div>
