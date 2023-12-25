<div>
    <div class="btn-options-libres">
        @for ($i = 1 ; $i <= $competicion->intentos_libres; $i++)
            <a class="btn btn-warning btn-sm my-auto mb-1 btn-tab" data-content="practice-{{$i}}">
                @include('icons.arrow-right', ['color' => '#000000'])
                P {{$i}}
            </a>
        @endfor
    </div>
    <div class="btn-options-competicion">
        @for ($i = 1 ; $i <= $competicion->tandas; $i++)
            <a class="btn btn-success btn-sm my-auto mb-1 btn-tab" data-content="tanda-{{$i}}">
                @include('icons.arrow-right', ['color' => '#ffffff'])
                R {{$i}}
            </a>
        @endfor
    </div>

    <div class="contenido">
        @php
            $ab_fastter = null;
            $ab_fastter_target = null;
            $personal_fastter = [];
        @endphp
        @for ($i = 1 ; $i <= $competicion->tandas; $i++)
            <div class="tanda my-5 d-none" id="tanda-{{$i}}">
                <table class="table-container">
                    @foreach ($resultados as $resultado)
                        @php
                            if(!isset($personal_fastter[$resultado['user']->id])) {
                                $personal_fastter[$resultado['user']->id]['lap'] = null;
                                $personal_fastter[$resultado['user']->id]['target'] = null;
                            }
                        @endphp
                        <tr class="table-content my-2 {{$resultado['user']->piloto->team}}">
                            <td>
                                <span class="driver-surname">{{$resultado['user']->name}}</span>
                            </td>
                            <td class="d-flex flex-column align-items-center">
                                @foreach ($resultado['laps'][$i] as $vuelta)
                                    @php
                                        $target = 'lap-'.$resultado['user']->id.$i.$vuelta->id;
                                    @endphp
                                    @if (($vuelta->tiempo < $personal_fastter[$resultado['user']->id]['lap'] || $personal_fastter[$resultado['user']->id]['lap'] == null) && $vuelta->tiempo != '9:99:998' && !$vuelta->dnf && !$vuelta->offtrack && $vuelta->tiempo != null)
                                        @php
                                            $personal_fastter[$resultado['user']->id]['lap'] = $vuelta->tiempo;
                                            $personal_fastter[$resultado['user']->id]['target'] = $target;
                                            @endphp
                                        @if($ab_fastter == null || $ab_fastter > $vuelta->tiempo)
                                        @php
                                                $ab_fastter = $vuelta->tiempo;
                                                $ab_fastter_target = $target;
                                            @endphp
                                        @endif
                                    @endif

                                    <span id="{{$target}}" class="lap my-1 w-100 text-center {{$vuelta->tiempo == '99:99:999' ? 'dsq' : ''}}{{$vuelta->dnf ? 'dnf' : ''}} {{$vuelta->offtrack ? 'of' : ''}}">{{$vuelta->dnf ? 'DNF' : ($vuelta->tiempo == '99:99:999' ? 'DSQ' : $vuelta->tiempo)}}</span>
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>

        @endfor
        @for ($i = 1 ; $i <= $competicion->intentos_libres; $i++)
            <div class="tanda my-5 {{$i == 1 ? '' : 'd-none'}}" id="practice-{{$i}}">
                <table class="table-container my-2">
                        @foreach ($vueltas_libres as $resultado)
                            <tr class="table-content my-2 {{$resultado->user->piloto->team}}">
                                <td>
                                    <span class="driver-surname">{{$resultado->user->name}}</span>
                                </td>
                                <td>
                                    <span class="lap {{$resultado->tiempo == '99:99:999' ? 'dsq' : ''}}{{$resultado->dnf ? 'dnf' : ''}} {{$resultado->offtrack ? 'of' : ''}}">{{$resultado->dnf ? 'DNF' : ($resultado->tiempo == '99:99:999' ? 'DSQ' : $resultado->tiempo)}}</span>
                                </td>
                            </tr>
                        @endforeach
                    </table>
            </div>
        @endfor
        <input type="hidden" id="personals" value="{{json_encode($personal_fastter)}}">
        <input type="hidden" id="ab_fastter" value="{{$ab_fastter_target}}">
        <script>
            $(document).ready(function() {
                var ab_fastter = $('#ab_fastter').val();
                if (ab_fastter != null) {
                    $('.lap').each(function() {

                        if ($(this).attr('id') == ab_fastter) {
                            $(this).addClass('ab_fastter');
                        }
                    });
                }

                var personals = JSON.parse($('#personals').val());

                for (const [key, value] of Object.entries(personals)) {
                    if(!$('#'+value.target).hasClass('ab_fastter')){
                        $('#'+value.target).addClass('personal_best');
                    }
                }
            });
        </script>
        {{-- ver leyenda --}}
    <div class="d-flex justify-content-center w-100">
        <a class="btn btn-sm text-white my-auto mb-1 btn-leyenda" data-content="leyenda">
            @include('icons.help-hexagon', ['color' => '#ffffff'])
            <span id="text-leyenda">Ver leyenda</span>
            <span id="text-leyenda-hide" class="d-none">Ocultar leyenda</span>

        </a>
    </div>
    <div class="d-flex justify-content-center w-100 d-none leyenda" id="leyenda">
        <div class="leyenda d-flex flex-column text-center">
            <span class="mb-1 lap dnf">DNF</span>
            <span class="mb-1 lap dsq">No participa</span>
            <span class="mb-1 lap of">Límites de pista</span>
            <span class="mb-1 lap">Tiempo anterior</span>
            <span class="mb-1 lap ab_fastter">Vuelta Rápida de sesión</span>
            <span class="lap personal_best">Vuelta Rápida personal</span>
        </div>
    </div>
    </div>
</div>

