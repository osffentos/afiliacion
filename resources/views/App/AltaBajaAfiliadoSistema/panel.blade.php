<x-app-layout>
    <?php
    $user = Illuminate\Support\Facades\Auth::user();
    if ($user->name == 'afiaportes') {
        $user->role = 10;
    }
    //dd($viewData);
    ?>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action' => 'afiliado-show',
            'active' => 'historial-a/b',
            'afiliado_id' => $viewData['afiliado']->id,
            'user->role' => $user->role,
            'filial_code' => $viewData['afiliado']['filial_code'],
        ])
    </x-slot>
    <h3 class="mt-4 text-center"><u>
            Fechas Sistema<br />
            @if ($viewData['tipo'] == 'historial')
                Altas - Bajas - Modificaciones
            @endif
            {{ $viewData['tipo'] == 'alta' ? 'Alta ' : '' }}
            {{ $viewData['tipo'] == 'baja' ? 'Baja ' : '' }}
        </u></h3>
    <div class="mt-4">
        <a class="text-center" href={{ route('afiliado.show', ['afiliado_id' => $viewData['afiliado']->id]) }}>
            <h3>{{ $viewData['afiliado']->apellido_nombre }}</h3>
            <h3>{{ $viewData['afiliado']->cuil }}</h3>
        </a>
    </div>

    @if (
        ($user->role == 20 && $viewData['afiliado']->filial_code == $user->filial) ||
            ($user->role == 10 || $user->role == 0 || $user->role == "admin")))
        <div class="d-flex justify-content-center mt-4">

            <?php if (!isset($viewData['item'])) {
                $viewData['item'] = false;
            } ?>

            @if (
                $user->role == 10 ||
                    $user->role == 0 ||
                    $user->role == "admin" ||
                    ($user->role == 20 && $viewData['afiliado']['filial_code'] == $user->filial))
                <form class="max-w-md w-100 mb-3" id="formRegister" method="POST"
                    action="{{ $viewData['item'] ? route('alta-baja-afiliado-sistema.update', $viewData['item']->id) : route('alta-baja-afiliado-sistema.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @if ($viewData['item'])
                        @method('PUT')
                    @endif
                    @if ($viewData['origen'] && $viewData['item_id'])
                        <input hidden value="{{ $viewData['origen'] }}" name="origen" />
                        <input hidden value="{{ $viewData['item_id'] }}" name="item_id" />
                        <input hidden value="{{ $viewData['status'] }}" name="sss_status" />
                        <input hidden value="true" name="redirectAfterSSS" />
                    @endif

                    <div>
                        <label for="motivo">Motivo</label>
                        <textarea id="motivo" class="form-control" style="resize: none;" rows="5" name="motivo" autofocus>{{ $viewData['item'] ? $viewData['item']['motivo'] : old('motivo') }}</textarea>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <label for="descripcion">Accion</label>
                            <select name="tipo_code" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="alta"
                                    {{ isset($viewData['tipo']) && $viewData['tipo'] == 'alta' ? 'selected=true' : '' }}>
                                    Alta</option>
                                <option value="baja"
                                    {{ isset($viewData['tipo']) && $viewData['tipo'] == 'baja' ? 'selected=true' : '' }}>
                                    Baja</option>
                                <option value="modificacion"
                                    {{ isset($viewData['tipo']) && $viewData['tipo'] == 'modificacion' ? 'selected=true' : '' }}>
                                    Modificacion</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <label for="descripcion">Fecha</label>
                            <input class="form-control" name="fecha" type="date" value="{{ old('fecha') }}"
                                required />
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="form-inline">
                                <label>Tipo de Archivo</label>
                                <select id="select_tipo_archivo" name="select_tipo_archivo" class="form-control mr-2">
                                    <option value="" hidden>Seleccionar</option>
                                    @foreach ($viewData['tipo_archivo'] as $key => $fr_item)
                                        <option value="{{ $fr_item['id'] }}">{{ $fr_item['descripcion'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-6 mt-4">
                            <button type="button" class="btn btn-primary" onclick="btn_upload_file()">Subir
                                Archivo</button>
                            <input hidden type="file" id="input_file" multiple />
                        </div>
                        <div class="col-12 mt-3">
                            <ul id="file_list" class="list-group"></ul>
                        </div>

                        <div class="col-12">
                            <hr />
                        </div>
                    </div>

                    <input hidden value={{ $viewData['afiliado']->id }} name="afiliado_id" />

                    <div class="flex items-center justify-end mt-4">
                        <button type="button" class="btn btn-danger mr-2"
                            onclick="window.history.back();">Cancelar</button>
                        <button class="btn btn-success" type="submit">
                            Aceptar
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @endif
    @if (isset($viewData['items']))
        <div class="mx-4 mt-4">
            <table class="table mb-3">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">Tipo</th>
                        <th scope="col">Motivo</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Archivo</th>
                        <th scope="col">Creador</th>
                        <th scope="col">Administrador</th>
                        <th scope="col" class="text-center"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{ $item->tipo }} sistema</td>
                            <td>{{ $item->motivo }}</td>
                            <td>
                                <form id="abasUpdate"
                                    action="{{ route('alta-baja-afiliado-sistema.update', ['id' => $item['ab_id'], 'action' => 'update']) }}"
                                    method="POST">
                                    @csrf
                                    <input hidden name="action" value="update" />
                                    <div class="input-group mb-3">
                                        <input class="form-control" name="fecha" type="date"
                                            value="{{ $item->fecha ? $item->fecha : '' }}" style="min-width: fit-content;" />
                                        <div class="input-group-append">
                                            <button class="btn btn-success" type="submit">Guardar</button>
                                        </div>
                                    </div>

                                </form>
                            </td>
                            <td>
                                @if (isset($item->files) && $item->files->count())
                                    <button class="btn btn-sm btn-primary" data-toggle="modal"
                                        data-target="#filesModal-{{ $item->id }}">
                                        Ver archivos ({{ $item->files->count() }})
                                    </button>
                                @else
                                    <span class="text-muted">Sin archivos</span>
                                @endif
                            </td>

                            <td>{{ $item->user_create }}</td>
                            <td>{{ $item->user_approve ? $item->user_approve : '' }}{{ $item->user_reject ? $item->user_reject : '' }}
                            </td>
                            <td style="width:1px; white-space:nowrap;">

                                <form class="d-inline" method="POST"
                                    action="{{ route('alta-baja-afiliado-sistema.delete') }}">
                                    @csrf
                                    <input hidden name="id" value="{{ $item->id }}" />
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('¿Seguro que quiere eliminar la fecha?');">
                                        Borrar
                                    </button>
                                </form>
                                {{--
                        <a class="btn btn-warning" href="{{ route('alta-baja-afiliado-sistema.edit', $item->id) }}">Modificar</a>
                        --}}
                                @if (!$item['approved_by'] && !$item['rejected_by'] && $user->role <= 10)
                                    <a class="btn btn-danger"
                                        href="{{ route('alta-baja-afiliado-sistema.reject', ['id' => $item['id']]) }}">Rechazar</a>
                                    <a class="btn btn-success"
                                        href="{{ route('alta-baja-afiliado-sistema.approve', ['id' => $item['id']]) }}">Aprobar</a>
                                @endif
                                @if (!$item['approved_by'] && !$item['rejected_by'] && $user->role >= 20)
                                    <b class="text-primary">Pendiente</b>
                                @endif
                                @if ($item['approved_by'])
                                    <b class="text-success">Aprobado</b>
                                @endif
                                @if ($item['rejected_by'])
                                    <b class="text-danger">Rechazado</b>
                                @endif
                            </td>
                            <td>
                                @if ($item['approved_by'])
                                    <div class="d-flex">
                                        @if ($user->role == 0 || $user->role == 10)
                                            <form id="abasDelete"
                                                action="{{ route('alta-baja-afiliado-sistema.update', ['id' => $item['ab_id'], 'action' => 'delete']) }}"
                                                method="POST">
                                                @csrf
                                                <input hidden name="action" value="delete" />
                                                <button type="submit" class="btn btn-danger mx-1">Borrar</button>
                                            </form>
                                            <button type="submit" form="abasUpdate"
                                                class="btn btn-success mx-1">Guardar</button>
                                        @endif
                                    </div>
                                    {{--
                            @if ($user->role == 0 || $user->role == 10)
                                <a id="abas_change" class="btn {{$item['anulado'] ? 'btn-success' : 'btn-danger'}}" href="{{route('alta-baja-afiliado-sistema.change-anulado',['id'=>$item['ab_id']])}}">{{$item['anulado'] ? 'Restaurar' : 'Anular'}}</a>
                            @else
                                @if ($item['anulado'])
                                    <button disabled class="btn btn-danger">Anulado</button>
                                @endif
                            @endif
                        --}}
                                @endif
                            </td>
                        </tr>
                        @if (isset($item->files) && $item->files->count())
                            <div class="modal fade" id="filesModal-{{ $item->id }}" tabindex="-1"
                                role="dialog" aria-labelledby="filesModalLabel-{{ $item->id }}"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="filesModalLabel-{{ $item->id }}">
                                                Archivos del movimiento #{{ $item->movimiento_id }}
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span>&times;</span>
                                            </button>
                                        </div>

                                        <div class="modal-body">
                                            <ul class="list-group">
                                                @foreach ($item->files as $file)
                                                    <li
                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span>{{ $file->name }}</span>

                                                        <a class="btn btn-sm btn-outline-primary"
                                                            href="{{ route('open-file.index', ['path' => str_replace('documentos/', '', $file->path)]) }}"
                                                            target="_blank">
                                                            Abrir
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                Cerrar
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <div class="mb-3">
                {{ $viewData['items']->links() }}
            </div>
    @endif
    </div>
    <script type="text/javascript">
        $('#abas_change').click(function(e) {
            if ("{{ isset($viewData['afiliado']['titularActivo']) && !$viewData['afiliado']['titularActivo'] ? 'tit_inactivo' : '' }}" ==
                'tit_inactivo') {
                e.preventDefault();
                alert('Debe dar de alta al titular para realizar esta accion');
            }
        })

        let selectedFiles = [];

        function btn_upload_file() {
            const tipoArchivo = document.getElementById('select_tipo_archivo').value;

            if (!tipoArchivo) {
                alert('Seleccioná un tipo de archivo');
                return;
            }

            document.getElementById('input_file').click();
        }

        document.getElementById('input_file').addEventListener('change', function(e) {
            for (let file of e.target.files) {
                selectedFiles.push({
                    file: file,
                    tipo_archivo: document.getElementById('select_tipo_archivo').value
                });
            }

            renderFileList();
            e.target.value = '';
        });

        function renderFileList() {
            const list = document.getElementById('file_list');
            list.innerHTML = '';

            selectedFiles.forEach((item, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';

                li.innerHTML = `
                <div>
                    <strong>${item.file.name}</strong>
                    <br>
                    <small>Tipo: ${item.tipo_archivo}</small>
                </div>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(${index})">
                    Eliminar
                </button>
            `;

                list.appendChild(li);
            });
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            renderFileList();
        }

        document.getElementById('formRegister').addEventListener('submit', function(e) {
            const form = this;

            selectedFiles.forEach((item, index) => {
                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.name = `files[${index}]`;
                fileInput.files = createFileList(item.file);

                const tipoInput = document.createElement('input');
                tipoInput.type = 'hidden';
                tipoInput.name = `files_tipo[${index}]`;
                tipoInput.value = item.tipo_archivo;

                form.appendChild(fileInput);
                form.appendChild(tipoInput);
            });
        });

        function createFileList(file) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            return dataTransfer.files;
        }
    </script>
</x-app-layout>
