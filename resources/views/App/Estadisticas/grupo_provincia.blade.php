<x-app-layout>
    <style>
        td, th, tr {
            border: 1px solid black !important;
        }
    </style>

    <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">
        Estadistica | Exportacion PDF Provincia - Grupo
    </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded container">
        <form target="_blank" method="POST" action="{{route('estadisticas.grupo-provincia-post')}}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-6">
                    <label><b><u>Provincias</u></b></label>
                    @foreach ($viewData['provincia'] as $item)
                        <div class="form-group form-check" style="margin: 0;">
                            <input name="provincia[]" type="checkbox" class="form-check-input" id="provinciaCheck{{$item['codigo']}}" value="{{$item['codigo']}}">
                            <label class="form-check-label" for="provinciaCheck{{$item['codigo']}}">{{$item['descripcion']}}</label>
                        </div>
                    @endforeach
                </div>
                <div class="col-12 col-md-6">
                    <label><b><u>Grupos</u></b></label>
                    @foreach ($viewData['grupo'] as $item)
                        <div class="form-group form-check" style="margin: 0;">
                            <input name="grupo[]" type="checkbox" class="form-check-input" id="grupoCheck{{$item['codigo']}}" value="{{$item['codigo']}}">
                            <label class="form-check-label" for="grupoCheck{{$item['codigo']}}">{{$item['descripcion']}}</label>
                        </div>
                    @endforeach
                </div>
                <div class="col-12">
                    <button class="btn btn-success float-right mx-2" type="submit" value="pdf" name="submit">Filtrar PDF</button>
                    <button class="btn btn-success float-right" type="submit" value="excel" name="submit">Filtrar Excel</button>
                </div>
            </div>
        </form>
    </div>
    <script type="text/javascript">
            $('[name="provincia[]"]').each(function() {
                $(this).removeAttr('checked');
                $(this).removeAttr('disabled');
            });
            $('[name="grupo[]"]').each(function() {
                $(this).removeAttr('checked');
                $(this).removeAttr('disabled');
            });
        $('[name="provincia[]"]').on('click', function() {
            if ($(this).val() == 'all') {
                if ($(this).is(":checked")) {
                    $('[name="provincia[]"]').each(function() {
                        if ($(this).val() != 'all') {
                            $(this).attr('checked', true);
                            $(this).attr('disabled', true);
                        }
                    });
                } else {
                    $('[name="provincia[]"]').each(function() {
                        if ($(this).val() != 'all') {
                            $(this).removeAttr('checked');
                            $(this).removeAttr('disabled');
                        }
                    });
                }
            }
        });
        $('[name="grupo[]"]').on('click', function() {
            if ($(this).val() == 'all' || $(this).val() == 'all_grupo') {
                if ($(this).is(":checked")) {
                    $('[name="grupo[]"]').each(function() {

                        $(this).prop('checked', true);
                        $(this).prop('disabled', true);

                    });
                    if ($('[name="grupo[]"][value="all"]').is(":checked") && $(this).val() == 'all') {
                        $('[name="grupo[]"][value="all_grupo"]').prop('checked', false);
                        $('[name="grupo[]"][value="all"]').prop('disabled', false);
                        $('[name="grupo[]"][value="detalle_grupo"]').prop('checked', false);
                    } 
                    if ($('[name="grupo[]"][value="all_grupo"]').is(":checked") && $(this).val() == 'all_grupo') {
                        $('[name="grupo[]"][value="all"]').prop('checked', false);
                        $('[name="grupo[]"][value="all_grupo"]').prop('disabled', false);
                        $('[name="grupo[]"][value="detalle_grupo"]').prop('checked', true);
                    }
                } else {
                    $('[name="grupo[]"]').each(function() {
                        $(this).prop('disabled', false);
                        $(this).prop('checked', false);
                        $('[name="grupo[]"][value="detalle_grupo"]').prop('checked', false);
                    });
                }
            }
        });
    </script>
</x-app-layout>