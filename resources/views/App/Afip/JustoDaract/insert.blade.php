<x-app-layout>
  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        /* display: none; <- Crashes Chrome on hover */
        -webkit-appearance: none;
        margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
    }

    input[type=number] {
        -moz-appearance:textfield; /* Firefox */
    }
  </style>
  <x-slot name="header">
    <h2>
      Aportes - Justo Daract - Importacion
    </h2>
  </x-slot>
    <form method="POST" action="{{route('aportes.justo-daract.insert')}}">
      @csrf
      <div class="shadow p-3 my-3 bg-white rounded">
        <div class="row no-gutters">
          <div class="col-12 col-md-4 p-2">
            <label>Denominacion Empresa</label>
            <select id="denominacion" class="form-control" id="denominacion" name="denominacion" required onchange="$('#cuit').val(this.value);">
              <option value="">Empresa</option>
              @foreach($viewData['empresa'] as $empresa)
                <option value="{{$empresa['cuit']}}" {{$empresa['cuit'] == '30999058775' ? 'selected=true' : ''}} >{{$empresa['denominacion']}}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 col-md-4 p-2">
            <label>CUIT Empresa</label>
            <input required id="cuit" name="cuit" class="form-control" minlength="11" maxlength="11" onchange="getEmpresa($(this).val())" value="30999058775"/>
          </div>
          <div class="col-12 col-md-4 p-2 d-none">
            <label>Fecha</label>
            <input required id="fecha" type="date" name="fecha" class="form-control" />
          </div>
          <div class="col-12 p-2 d-none">
            <button id="btnAceptarEmpresa" class="btn btn-success float-right" type="button" onclick="aceptar()">Aceptar</button>
          </div>
        </div>
      </div>
      <div id="tableInsertAporte" class="shadow p-3 my-3 bg-white rounded" style="display: none;">
        <div class="col-12 p-2 d-flex">
          <div class="d-flex">
            <input id="cuil" class="form-control" type="tel" maxlength="11" minlength="11" style="width: 300px;" placeholder="CUIL"/>
            <button class="btn btn-success" type="button" onclick="getAfiliadoCuil();">
              <img src="{{ asset('storage/images/icon-search.png') }}" width="25" />
            </button>
          </div>
          <button class="btn btn-success ml-2" type="button" data-toggle="modal" data-target="#APORTESAModal" onclick="afiliados = []">
            Listado
          </button>
        </div>
        <div class="col-12 p-2">
          <table class="table">
            <thead class="thead-dark">
                <tr>
                  <th>CUIL</th>
                  <th>Apellido y Nombre</th>
                  <th></th>
                </tr>
            </thead>
            <tbody id="bodyTable">
            </tbody>
          </table>
        </div>
        <div class="col-12 p-2">
          <button type="button" class="btn btn-success" onclick="newRowTableAporte()">+ Periodo</button>
        </div>
        <div class="col-12 p-2">
          <table class="table">
            <thead class="thead-dark">
                <tr>
                  <th>Periodo</th>
                  <th>Aporte</th>
                  <th>Contribucion</th>
                  <th></th>
                </tr>
            </thead>
            <tbody id="bodyTableAporte">
            </tbody>
          </table>
        </div>
        <div id="btnsInsertAporte" class="col-12" style="display: none;">
          {{-- <button class="btn btn-success float-left" type="button" onclick="newRowTable()">+</button> --}}
          <button class="btn btn-success float-right" type="submit">Aceptar</button>
          <div style="clear: both;"></div>
        </div>
      </div>
    </form>
  <script>
    let cuitEmpresa = null;
    function aceptar() {
      if (!$('#cuit').val()) {
        alert('Debe ingresar el CUIT de la empresa.');
      //} else if (!$('#fecha').val()) {
        //alert('Debe ingresar la fecha.');
      } else {
        $('#tableInsertAporte').css('display','block');
        $('#btnsInsertAporte').css('display','block');
        $('#btnAceptarEmpresa').css('display','none');

        $('#denominacion').css('pointer-events','none');
        $('#denominacion').attr('readonly',true);
        $('#cuit').attr('readonly',true);
        $('#fecha').attr('readonly',true);
        cuitEmpresa = $('#cuit').val();
      }
    }
  </script>
  <script type="text/javascript">

    let rowsBodyTable = 0;
    let rowsBodyTableAporte = 0;
    let searchAfiliadoRow = null;
    let afiliados = [];
    function newRowTableAporte() {
      let element = `
        <tr id="rowBodyTableAporte`+rowsBodyTableAporte+`">
          <td class="p-0"><input class="form-control" name="periodo[]" type="month"/></td>
          <td class="p-0"><input class="form-control float-left" name="aporte[]" /></td>
          <td class="p-0"><input class="form-control float-left" name="contribucion[]" /></td>
          <td class="p-0 text-center"><button class="btn btn-danger" type="button" onclick="$('#rowBodyTableAporte`+rowsBodyTableAporte+`').remove();">-</button></td>
        </tr>
      `;
      rowsBodyTableAporte += 1;
      $('#bodyTableAporte').append(element);
    }
    function newRowTable() {
      let element = `
        <tr id="rowBodyTable`+rowsBodyTable+`">
          <td class="p-0"><input class="form-control" type="tel" maxlength="11" minlength="11" name="cuil[]" readonly value="`+$('#cuil').val()+`"/></td>
          <td class="p-0"><input class="form-control float-left" name="apNom[]" readonly value="`+$('#apNom').val()+`"/></td>
          <td class="p-0 text-center"><button class="btn btn-danger" type="button" onclick="$('#rowBodyTable`+rowsBodyTable+`').remove();">-</button></td>
        </tr>
      `;
      rowsBodyTable += 1;
      $('#bodyTable').append(element);

      $('#cuil').val('');
      $('#apNom').val('');
      $('#aporte').val('');
      $('#contribucion').val('');
      $('#nomina').val('');
    };

    function isNumber(evt) {
      var theEvent = evt || window.event;
      var key = theEvent.keyCode || theEvent.which;
      key = String.fromCharCode(key);
      if (key.length == 0) return;
      var regex = /^[0-9,\b]+$/;
      if (!regex.test(key)) {
          theEvent.returnValue = false;
          if (theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    function getEmpresa(cuit) {
      if (cuit.length == 11) {
        let urlGetEmpresa = "{{route('get-empresa')}}"+'?cuit='+cuit;
        $.ajax({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          url: urlGetEmpresa,
          type: 'GET',
          success: function(response) {
              if (response) {
                $('#denominacion').append($('<option>', {
                    value: response.cuit,
                    text: response.denominacion,
                    selected: true
                }));
                if (!response.no_afip) {
                  alert('La empresa '+response.denominacion+' no está en el listado de no AFIP. Se agrergara en la carga de este formulario.')
                }
              } else {
                if (confirm('La empresa con cuit '+$('#cuit').val()+' no esta ingresada. Debe ingresar la empresa en la siguiente pantalla.')) {
                  window.location.href = 'create/'+$('#cuit').val();
                } else {
                  $('#cuit').val('');
                }
              }
              
          },
          error: function(response) {
              alert('Ah ocurrido un error inesperado!')
          },
          cache: false,
          processData: false,
          contentType: false
        });
      } else {
        $('#denominacion').val('');
      }
    }
    function getAfiliadoCuil(id) {
      let urlGetAfiliado = "{{route('get-afiliado')}}"+'?cuil='+$('#cuil').val();
      $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: urlGetAfiliado,
        type: 'GET',
        success: function(response) {
            if (response) {
              let element = `
                <tr id="rowBodyTable`+rowsBodyTable+`">
                  <td class="p-0"><input class="form-control" type="tel" maxlength="11" minlength="11" name="cuil[]" readonly value="`+response.cuil+`"/></td>
                  <td class="p-0"><input class="form-control float-left" name="apNom[]" readonly value="`+response.apellido_nombre+`"/></td>
                  <td class="p-0"><input class="form-control" type="number" step="0.01" name="aporte[]" value="" /></td>
                  <td class="p-0"><input class="form-control" type="number" step="0.01" name="contribucion[]" value=""/></td>
                  <td class="p-0"><input class="form-control" type="number" step="0.01" name="nomina[]" value=""/></td>
                  <td class="p-0"><button class="btn btn-danger" type="button" onclick="$('#rowBodyTable`+rowsBodyTable+`').remove();">-</button></td>
                </tr>
              `;
              rowsBodyTable += 1;
              $('#bodyTable').append(element);
            } else {
              alert('Afiliado con CUIL '+$('#cuil').val()+' no encontrado.');
              $('#apNom').val('');
            }
            
        },
        error: function(response) {
            alert('Ah ocurrido un error inesperado!')
        },
        cache: false,
        processData: false,
        contentType: false
      });
    }
    function APORTEAddAfiliado(cuil, apellidoNombre) {
      $('#apNom').val(apellidoNombre);
      $('#cuil').val(cuil);
    }
    function selectAfiliadoSearch(cuil, apellidoNombre) {
      let index = afiliados.findIndex((afiliado) => {
        return afiliado[0] == cuil;
      })
      if (index != -1) {
        afiliados.splice(index,1);
      } else {
        afiliados.push([cuil,apellidoNombre]);
      }
    }
    function addAfiliadoSearch() {
      afiliados.forEach(afiliado => {
        let element = `
          <tr id="rowBodyTable`+rowsBodyTable+`">
            <td class="p-0"><input class="form-control" type="tel" maxlength="11" minlength="11" name="cuil[]" readonly value="`+afiliado[0]+`"/></td>
            <td class="p-0"><input class="form-control float-left" name="apNom[]" readonly value="`+afiliado[1]+`"/></td>
            <td class="p-0"><button class="btn btn-danger" type="button" onclick="$('#rowBodyTable`+rowsBodyTable+`').remove();">-</button></td>
          </tr>
        `;
        rowsBodyTable += 1;
        $('#bodyTable').append(element);
      });
    }
    aceptar();
  </script>
  @include('App.Afip.JustoDaract.SearchAfiliadoModal');
</x-app-layout>