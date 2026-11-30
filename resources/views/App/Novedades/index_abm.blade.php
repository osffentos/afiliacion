<x-app-layout>
    <?php
    $user = Illuminate\Support\Facades\Auth::user();
    ?>

    @if ($user->role != 'consulta_padron')
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Novedades
                {{ $user->filial != '99' ? \App\Models\Filial::where('codigo', $user->filial)->first()->descripcion : '' }}
            </h2>

            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'recibidas' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'recibidas']) }}">
                        Recibidas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'enviadas' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'enviadas']) }}">
                        Enviadas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'archivadas' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'archivadas']) }}">
                        Archivadas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'consulta' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'consulta']) }}">
                        Mensajes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active"
                        href="{{ route('novedades.get-index-abm', ['sub_page' => 'consulta']) }}">
                        ABM
                    </a>
                </li>
            </ul>
        </x-slot>

        <div class="mt-4">
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="120">Tipo</th>
                                        <th width="180">Fecha</th>
                                        <th>Usuario</th>
                                        <th>Afiliado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($viewData['items'] as $item)
                                        <tr>
                                            <td>
                                                @if($item->tipo == 'modificacion')
                                                    <span class="badge badge-warning">Modificación</span>
                                                @endif

                                                @if($item->tipo == 'alta')
                                                    <span class="badge badge-sucess">Alta</span>
                                                @endif

                                                @if($item->tipo == 'baja')
                                                    <span class="badge badge-danger">Baja</span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ ($item->created_at == $item->updated_at ? $item->created_at : $item->updated_at)->format('d/m/Y H:i') }}
                                            </td>

                                            <td>
                                                {!! nl2br(e($item->name)) !!}
                                            </td>
                                            <td>
                                                <a href="{{ route('afiliado.show', ['afiliado_id' => $item->afiliado_id]) }}">{{ $item->apellido_nombre }}</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                No hay novedades para mostrar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-3">
                                {{ $viewData['items']->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>