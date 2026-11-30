<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();

        $editing = isset($viewData['item']);
    ?>
    <x-slot name="header">
        <h3>Formulario Aviso de Internacion</h3>
    </x-slot>

    <form id="form_aviso_internacion" enctype="multipart/form-data">
        @csrf

    @if ($editing)
        <input type="hidden" value="{{$viewData['item']['id']}}" name="id" />
    @endif
        <div class="shadow p-3 bg-white rounded mt-4 mx-4 mb-4">

            <div class="row no-gutters">

                <div class="col-12 col-md-4 px-4">
                    <label>Afiliado Nro. Doc.</label>
                    <div class="input-group mb-3">
                        <input required readonly id="afiliado_numero_documento" name="afiliado_numero_documento" type="text" class="form-control" value="{{$editing ? $viewData['item']['afiliado_numero_documento'] : ''}}">
                        <input type="hidden" name="afiliado_id" id="afiliado_id" value="{{ $editing ? $viewData['item']['afiliado_id'] : ''}}"/>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" data-toggle="modal" data-target="#modalGetAfiliado">+</button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Afiliado Apellido y Nombre</label>
                    <input class="form-control" id="afiliado_apellido_nombre" type="text" value="{{ $editing ? $viewData['item']['afiliado_apellido_nombre'] : '' }}" readonly/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Fecha de Aviso</label>
                    <input class="form-control" required type="date" name="fecha_mail" value="{{ $editing ? ( new DateTime($viewData['item']['fecha_mail']))->format('Y-m-d') : ''}}" />
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Fecha Internacion</label>
                    <input class="form-control" required type="date" name="fecha_internacion" value="{{ $editing ? ( new DateTime($viewData['item']['fecha_internacion']))->format('Y-m-d') : ''}}" />
                </div>

                <div class="col-12 col-md-12 px-4">
                    <label>Detalle</label>
                    <textarea class="form-control" rows="10" name="detalle" >{{ $editing ? $viewData['item']['detalle'] : ''}}</textarea>

                </div>
            </div>

            <hr/>

            <div class="mx-auto" style="width: max-content;">
                <div class="text-center">
                    <h5><b><u>Nuevos Archivos</u></b></h5>
                </div>
                <div class="form-inline">
                    <button id="btn_add_file" type="button" class="btn btn-success" onclick="$('#input_files').click();"> + Agregar Archivos</button>
                </div>

                <input id="input_file" type="file" style="display:none;" />
                <div id="list_files" class="mt-2"></div>
            </div>

            <button type="button" onclick="submitForm();" class="btn btn-success float-right">Aceptar</button>
            <div style="clear: both;"></div>
        </div>

        @if (isset($viewData['item']))
        <div class="mx-auto" style="width: max-content;">
            <div class="text-center">
                <h5><b><u>Archivos</u></b></h5>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['item']['files'] as $key => $file)
                    <tr>
                        <td>
                            <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$file->file_path)])}}" target="_blank" >{{$file->file_name}}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </form>

    <input type="hidden" value="aviso-internacion" id="get-afiliado_formulario" />
    @include('App.Modals.get-afiliado')

    <script type="text/javascript">
    
        function getAfiliado(apellido_nombre,numero_documento,afiliado_id) {
            $('#afiliado_id').val(afiliado_id);
            $('#afiliado_numero_documento').val(numero_documento);
            $('#afiliado_apellido_nombre').val(apellido_nombre);
        }
    </script>



    <script type="text/javascript">

        const files = [];
        const files_tipo_archivo = [];
        const tipo_archivo = {!! json_encode($viewData['tipo_archivo']) !!};

        async function submitForm(){
            
            if ($('#form_aviso_internacion').valid() && $('#afiliado_id').val()) {
                if (confirm('¿Seguro que desea enviar el formulario?')) {
                    let formElement = document.getElementById("form_aviso_internacion");
                    let formData = new FormData(formElement);

                    files.forEach((element,index) => {
                        formData.append(`file[]`, element);
                        formData.append(`files_tipo_archivo[]`, files_tipo_archivo[index]);
                    });

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{route('aviso-internacion.store-update')}}",
                        type: 'POST',
                        data: formData,
                        success: function (response) {

                            window.location.href = `<?php
                                                        if (isset($viewData['item'])) 
                                                            echo route('aviso-internacion.show',['id'=>$viewData['item']['id']]);
                                                        else
                                                            echo route('aviso-internacion.list');
                                                    ?>`;
                        },
                        error: function (response) {
                            alert('Ah ocurrido un error inesperado!')
                            window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
                        },
                        cache: false,
                        processData: false,
                        contentType: false
                    });
                }
            } else {
                alert('Uno o mas campos tienen errores o estan vacios.');
            }
        }

        $('#btn_add_file').click(function() {
            $('#input_file').click();
        });

        $('#input_file').change(function() {
            if ($('#input_file').val() != '') {
                files.push($('#input_file')[0].files[0]);
                files_tipo_archivo.push(tipo_archivo);
            }
            drawFileList();
            $('#input_file').val('');
        });

        const urlIconTrash = "{{asset('storage/images/icon-trash.png')}}";
        function drawFileList() {
            $('#list_files').empty();
            if (files) {
                files.forEach((file,index) => {
                    let fileElement = $(`<div id="file-element-${index}"></div>`);
                    let fileElementIconTrash = $(`<img src="${urlIconTrash}" width="25" class="d-inline" style="margin-top: -5px; cursor:pointer;"/>`)
                    fileElement.append(fileElementIconTrash);
                    fileElement.append(`${file.name}`)
                    let br = $('<br class="mt-2"/>');
                    fileElementIconTrash.data('fileIndex', index);
                    $('#list_files').append(fileElement);
                    $('#list_files').append(br);
                    
                    fileElementIconTrash.click(function(event) {
                        let fileElementIconTrash = $(event.target);
                        files.splice(fileElementIconTrash.data('fileIndex'), 1);
                        files_tipo_archivo.splice(fileElementIconTrash.data('fileIndex'), 1);
                        $('#file-element-'+fileElementIconTrash.data('fileIndex')).remove();
                        fileElement.remove();
                        br.remove();
                    });
                });
            }
        }
    </script>

</x-app-layout>