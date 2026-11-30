<x-app-layout>

    <div class="">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <x-slot name="header">
                <h2>
                    Panel SCIS - Divergencias Generales
                </h2>
            </x-slot>

        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    Afiliados no encontrados en base de datos OSFFENTOS
                </h4>
            </div>

            <div class="card-body">

                @if ($divergencias->count())

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm">

                            <thead>
                                <tr>
                                    <th>Origen</th>

                                    @foreach (array_keys($divergencias->first()['datos']) as $campo)
                                        <th>{{ strtoupper($campo) }}</th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($divergencias as $divergencia)

                                    <tr>
                                        <td>{{ $divergencia['origen'] }}</td>

                                        @foreach ($divergencia['datos'] as $valor)
                                            <td>{{ $valor }}</td>
                                        @endforeach
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="alert alert-success mb-0">
                        No hay divergencias.
                    </div>

                @endif

            </div>
        </div>

    </div>

</x-app-layout>