{{--
    VARIABLES
    $cuit_empleador
    $plan
    $view_id
  --}}
<!-- Modal -->
<div class="modal fade" id="modal_create_empresa_scis" tabindex="-1" role="dialog" aria-labelledby="modal_create_empresa_scis_label" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modal_create_empresa_scis_label">Crear Convenio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="f_{{$view_id}}_create_empresa" method="POST" action="{{route('afip.manage-empresa.create-convenio')}}">
        @csrf
        <div class="modal-body">
            <input hidden name="cuit_empleador" value="{{$cuit_empleador}}"/>
            <label>Fecha Convenio</label>
            <input name="fecha_convenio" type="date" required class="form-control"/>
            <label>Campo</label>
            <select name="empresa_scis_campo_codigo" required class="form-control">
              <option value="">Seleccionar</option>
            @foreach ($campo as $item)
              <option value="{{$item['id']}}">{{$item['descripcion']}}</option>
            @endforeach
            </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>