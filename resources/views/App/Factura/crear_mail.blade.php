<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user(); ?>
    <x-slot name="header">
        <h3>Enviar Factura por Mail</h3>
    </x-slot>

    <div class="shadow p-3 bg-white rounded my-4 mx-auto" >

        <form method="POST" action="{{route('mail.send')}}" onsubmit="return confirm('¿Seguro que desea enviar el mail?');">
            @csrf

            <input type="hidden" name="token" value="{{$viewData['token']}}" />
            <input type="hidden" name="table" value="{{$viewData['table']}}" />
            <input type="hidden" name="table_id" value="{{$viewData['factura']['id']}}" />

            <div class="row no-gutters" style="font-size: 24px;">
                
                <div class="col-12 col-md-4 text-center">
                    <b><label class="shadow p-3 rounded" style="background-color: rgb(233, 233, 255); border: 2px solid;">Factura Nro.<br/>#{{$viewData['factura']['numero']}}</label></b>
                </div>

                <div class="col-12 col-md-4 text-center">
                    <b><label class="shadow p-3 rounded" style="background-color: rgb(233, 233, 255); border: 2px solid;">Fecha<br/>{{ ( new \DateTime($viewData['factura']['fecha_factura']))->format('d/m/Y')}}</label></b>
                </div>

                <div class="col-12 col-md-4 text-center">
                    <b><label class="shadow p-3 rounded" style="background-color: rgb(233, 233, 255); border: 2px solid;">Entidad<br/>{{$viewData['factura']['razon_social_nombre_comercial']}}</label></b>
                </div>
                

            </div>

            <div class="mx-auto w-50 text-center">
                <h3>Mensaje del Mail</h3>
                <textarea required name="mensaje" class="form-control w-100 shadow" rows="5"></textarea>
            </div>

            
            <button class="btn btn-primary float-right" type="button" data-toggle="modal" data-target="#searchEntidad">Buscar Contacto</button>
            <div style="clear: both;"></div>

            <table id="table_send_mail_contacto" class="table mt-2">
                <thead class="thead-dark">
                    <th>Entidad</th>
                    <th>Area</th>
                    <th>Contacto</th>
                    <th>Mail</th>
                    <th></th>
                </thead>
                <tbody>
                </tbody>
            </table>
            <input id="send_mail_contacto_last_id" type="hidden" name="send_mail_contacto_last_id" />

            <button type="submit" class="btn btn-success float-right mt-2">Enviar</button>

            <div style="clear: both;"></div>
        </form>

    </div>

    @include('App.Modals.search-entidad')
    @include('App.Modals.get-entidad-contacto')
    <script type="text/javascript">

        let idTrSendMailContacto = -1;

        function removeTrSendMailContacto(id) {
            $('#tr_send_mail_contacto_'+id).remove();
        }

        let gEntidadNombre;
        let gEntidadId;
        let gEntidadCategoriaDescripcion;
        let gEntidadSubCategoriaDescripcion;

        function fSelectEntidad(entidadId,entidadNombre,entidadCategoriaDescripcion,entidadSubCategoriaDescripcion) {
            gEntidadNombre = entidadNombre;
            gEntidadId = entidadId;
            gEntidadCategoriaDescripcion = entidadCategoriaDescripcion;
            gEntidadSubCategoriaDescripcion = entidadSubCategoriaDescripcion;

            $('#entidad_nombre').val(entidadNombre);
            $('#entidad_id').val(entidadId);
            $('#entidad_categoria_descripcion').val(entidadCategoriaDescripcion);
            $('#entidad_sub_categoria_descripcion').val(entidadSubCategoriaDescripcion);

            fEntidadContactoGet(entidadId);
        }

        function fSelectEntidadContacto(entidadContactoArea,entidadContactoContacto,entidadContactoMail) {

            if (entidadContactoMail) {
                idTrSendMailContacto += 1;
                let newRowTableSendMailContacto = `
                    <tr id="tr_send_mail_contacto_${idTrSendMailContacto}">
                        <td>${gEntidadCategoriaDescripcion} - ${gEntidadSubCategoriaDescripcion} - ${gEntidadNombre}</td>
                        <td>${entidadContactoArea}</td>
                        <td>${entidadContactoContacto}</td>
                        <td>${entidadContactoMail}</td>
                        <td class="text-center"><button class="btn btn-danger" onclick="removeTrSendMailContacto(${idTrSendMailContacto});">-</button></td>
                        <input type="hidden" name="contacto_${idTrSendMailContacto}" value="${entidadContactoMail}" />
                    </tr>
                `;

                $('#send_mail_contacto_last_id').val(idTrSendMailContacto);

                $('#table_send_mail_contacto').append(newRowTableSendMailContacto);
            } else {
                alert('El contacto seleccionado no posee Mail!');
            }

            
        };
    </script>
</x-app-layout>