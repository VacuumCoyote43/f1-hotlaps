@php
    $personal_fastter = [];
@endphp
<div class="tanda my-5 ">
    <table class="table-container">
        @foreach ($resultados as $resultado)
            @php
                if(!isset($personal_fastter[$resultado['user']->id])) {
                    $personal_fastter[$resultado['user']->id]['lap'] = null;
                    $personal_fastter[$resultado['user']->id]['target'] = null;
                }
            @endphp
            <tr class="table-content my-2">
                <td>
                    <span class="driver-surname">{{$resultado['user']->name}}</span>
                </td>
                <td class="d-flex flex-column align-items-center">
                    @foreach ($resultado['laps'] as $vuelta)
                        @php
                            $target = 'lap-'.$resultado['user']->id.$vuelta->id;
                        @endphp
                        @if ($vuelta->tiempo < $personal_fastter[$resultado['user']->id]['lap'] || $personal_fastter[$resultado['user']->id]['lap'] == null && $vuelta->tiempo != 'DNF' && !$vuelta->dnf && !$vuelta->offtrack)
                            @php
                                if(!isset($fastter_lap->user_id) || $vuelta->user_id != $fastter_lap->user_id){
                                    $personal_fastter[$resultado['user']->id]['lap'] = $vuelta->tiempo;
                                    $personal_fastter[$resultado['user']->id]['target'] = $target;
                                }
                            @endphp
                        @endif

                        <span id="{{$target}}" class="lap my-1 w-100 text-center {{!is_null($fastter_lap) && $vuelta->id == $fastter_lap->id ? 'ab_fastter' : ''}} {{$vuelta->dnf ? 'dnf' : ''}} {{$vuelta->offtrack ? 'of' : ''}}">{{$vuelta->dnf ? 'DNF' : $vuelta->tiempo}}</span>
                    @endforeach
                </td>
            </tr>
        @endforeach
    </table>
</div>
<input type="hidden" id="personals" value="{{json_encode($personal_fastter)}}">
<script>
    $(document).ready(function() {

        var personals = JSON.parse($('#personals').val());

        for (const [key, value] of Object.entries(personals)) {
            if(!$('#'+value.target).hasClass('ab_fastter')){
                $('#'+value.target).addClass('personal_best');
            }
        }


        $('.lap').on('click', function() {
            var id = $(this).attr('id');

            //edit
        });
    });
</script>
