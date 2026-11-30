<x-app-layout>
    <?php
        $user = Illuminate\Support\Facades\Auth::user();
    ?>
    <x-slot name="header">
        <h3>Crear Orden de Pago</h3>
    </x-slot>

    <div class="container mt-4">

        <form id="form_orden_pago">
            @csrf

            <h4 class="mt-2 float-left mr-4"><b><u>Nro. Liquidacion: {{$viewData['liquidacion_id']}}</u></b></h4>
            <div>
                <button id="btn_add_file" type="button" class="btn btn-success" onclick="$('#input_files').click();"> + Agregar Comprobante</button>
                <input id="input_file" type="file" style="display:none" />
            </div>
            <br/>

            <div>
                <div class="float-left mr-4">
                    <label>Fecha</label>
                    <input required type="date" name="fecha" class="form-control" style="width:200px;" value="{{date('Y-m-d')}}"/>
                </div>
                <div>
                    <label>Banco</label>
                    <input required type="text" maxlength="100" name="banco" class="form-control" style="width:300px;"/>
                </div>
            </div>
            

            <div id="div_comprobantes" class="row no-gutters mt-2">

            </div>
            
            <button type="button" onclick="send()" class="btn btn-success float-right mt-4">Enviar</button>
        </form>
    </div>

    <script type="text/javascript">

        var files = [];
        var comprobantes_deleted = [];
        const afiliados = {!! json_encode($viewData['afiliados']) !!};

        function send() {
            if ($('#form_orden_pago').valid() ) {
                let formElement = document.getElementById("form_orden_pago");
                let formData = new FormData(formElement);

                files.forEach((element,index) => {
                    formData.append('file[]',element);
                    formData.append('comprobantes_deleted[]',comprobantes_deleted[index]);
                });

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('tesoreria.comprobante-pago.guardar',['liquidacion_id'=>$viewData['liquidacion_id']])}}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
                    },
                    error: function (response) {
                        alert('Ah ocurrido un error inesperado!')
                        window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            } else {
                alert('Algunos campos estan vacios o tienen errores.')
            }
        }

        $('#btn_add_file').click(function() {
            $('#input_file').click();
        });

        $('#input_file').change(function() {
            if ($('#input_file').val() != '') {
                files.push($('#input_file')[0].files[0]);
                comprobantes_deleted.push(false);

                let div_comprobantes = $('<div class="col-12 col-md-6 d-inlne"></div>');
                let comprobante_pago = $(`
                    <div id="div_comprobante_${files.length}" class="shadow p-3 my-2 bg-white rounded mx-4">
                        <button id="delete_${files.length}" onclick="deleteComprobante(${files.length})" type="button" class="close float-right" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <label><b>#${files.length}</b></label>
                        <br/>
                        <label><b><u>Fecha</u></b></label>
                        <input name="fecha${files.length}" required class="form-control" type="date" />
                        <label class="mt-2"><b><u>CBU - Alias</u></b></label>
                        <input readonly id="cbu${files.length}" name="cbu${files.length}" required class="form-control" type="text" />
                        <label class="mt-2"><b><u>Banco</u></b></label>
                        <input readonly id="banco${files.length}" name="banco${files.length}" required class="form-control" type="text" />
                        <label class="mt-2"><b><u>Monto</u></b></label>
                        <input readonly id="monto${files.length}" name="monto${files.length}" required class="form-control" type="number"/>
                        <label class="mt-2"><b><u>Archivo - Comprogante de Pago</u></b></label>
                        <br/>
                        <label>${files[files.length - 1].name}</label>
                        <br/>
                        <label class="mt-2"><b><u>Pagado a:</u></b></label>
                    </div>
                `);
                var sel = $('<select>').attr('name',`owner_id${files.length}`).attr('required',true).addClass('form-control');
                sel.on('change',function(e) {
                    values = e.target.value.split(",");
                    $('#monto'+values[4]).val(values[1]);
                    $('#banco'+values[4]).val(values[2]);
                    $('#cbu'+values[4]).val(values[3]);
                })
                $(afiliados).each(function() {
                    sel.append($("<option>").attr('hidden',true));
                    sel.append($("<option>").attr('value',[this.afiliado_id,this.afiliado_monto,this.banco,this.cbu,files.length]).text('EXP '+this.numero_expediente+' - $'+this.afiliado_monto+' - '+this.apellido_nombre));
                });

                comprobante_pago.append(sel);
                div_comprobantes.append(comprobante_pago)
                $('#div_comprobantes').append(div_comprobantes);
            }
            $('#input_file').val('');
        });

        function deleteComprobante(numero_comprobante) {
            $('#div_comprobante_'+numero_comprobante).remove();
            comprobantes_deleted[numero_comprobante - 1] = true;
        }

    </script>

</x-app-layout>