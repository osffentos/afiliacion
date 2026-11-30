<x-app-layout>


    <style>
        .scis-panel {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
            margin-top: 20px;
        }

        .scis-panel-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .scis-panel-title {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .scis-panel-subtitle {
            margin-top: 5px;
            color: #6c757d;
            font-size: 14px;
        }

        .scis-panel-body {
            padding: 20px;
        }

        .scis-empty {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .scis-empty i {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .scis-table th {
            font-size: 13px;
            text-transform: uppercase;
            color: #6c757d;
            border-top: 0;
        }

        .scis-table td {
            vertical-align: middle;
        }
    </style>

    <x-slot name="header">
        <h2>
            Panel SCIS
        </h2>
    </x-slot>

    <div class="">

        <div class="scis-panel">

            {{-- HEADER --}}
            <div class="scis-panel-header d-flex justify-content-between align-items-center">

                <div>

                    <h4 class="scis-panel-title">
                        Importación de números SCIS
                    </h4>

                    <div class="scis-panel-subtitle">
                        Historial de archivos importados
                    </div>

                </div>

                <div>
                    <a href="{{route('scis.divergencias-scis')}}" class="btn btn-primary mx-1">
                        Diferencias entre SCIS y OSFFENTOS
                    </a>

                    <button type="button" class="btn btn-primary mx-1" data-toggle="modal" data-target="#modalImportarScis">
                        <i class="fas fa-file-import mr-1"></i>
                        Nueva importación
                    </button>
                </div>

            </div>


            {{-- BODY --}}
            <div class="scis-panel-body">

                @if ($archivos->count())

                    <div class="table-responsive">

                        <table class="table table-hover scis-table mb-0">

                            <thead>

                                <tr>

                                    <th>
                                        #
                                    </th>

                                    <th>
                                        Desde
                                    </th>

                                    <th>
                                        Hasta
                                    </th>

                                    <th>
                                        Archivo
                                    </th>

                                    <th>
                                        Fecha de carga
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($archivos as $archivo)
                                    <tr style="cursor: pointer;" onclick="window.location='{{ route('scis.afiliados', ['scis_semanal_id' => $archivo->id]) }}'">

                                        <td>
                                            {{ $archivo->id }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($archivo->desde)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($archivo->hasta)->format('d/m/Y') }}
                                        </td>

                                        <td>

                                            <i class="fas fa-file-excel text-success mr-1"></i>

                                            {{ basename($archivo->path) }}

                                        </td>

                                        <td>
                                            {{ $archivo->created_at->format('d/m/Y H:i') }}
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>
                @else
                    <div class="scis-empty">

                        <i class="fas fa-file-excel d-block"></i>

                        <div>
                            No hay importaciones realizadas.
                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- MODAL IMPORTACIÓN --}}
    <div class="modal fade" id="modalImportarScis" tabindex="-1" role="dialog"
        aria-labelledby="modalImportarScisLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form action="{{ route('scis.importar-numero-scis') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="modal-header">

                        <h5 class="modal-title" id="modalImportarScisLabel">
                            Nueva importación
                        </h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>

                    </div>


                    <div class="modal-body">

                        {{-- ARCHIVO --}}
                        <div class="form-group">

                            <label for="archivo">
                                Archivo
                            </label>

                            <div class="custom-file">

                                <input type="file" class="custom-file-input" id="archivo" name="archivo"
                                    accept=".xlsx,.xls" required>

                                <label class="custom-file-label" for="archivo">
                                    Seleccionar archivo...
                                </label>

                            </div>

                            <small class="form-text text-muted">
                                Archivo Excel (.xlsx o .xls)
                            </small>

                        </div>


                        <div class="row">

                            {{-- DESDE --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="fecha_desde">
                                        Desde
                                    </label>

                                    <input type="date" class="form-control" id="fecha_desde" name="fecha_desde"
                                        required>

                                </div>

                            </div>


                            {{-- HASTA --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="fecha_hasta">
                                        Hasta
                                    </label>

                                    <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta"
                                        required>

                                </div>

                            </div>

                        </div>


                        <div class="alert alert-info mb-0">

                            <i class="fas fa-info-circle mr-1"></i>

                            El período indicado se utilizará como referencia
                            para esta importación.

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload mr-1"></i>
                            Importar
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <script>
        $(document).ready(function() {

            $('.custom-file-input').on('change', function() {

                let fileName = $(this).val().split('\\').pop();

                $(this)
                    .next('.custom-file-label')
                    .html(fileName || 'Seleccionar archivo...');

            });

        });
    </script>

</x-app-layout>
