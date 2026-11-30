<!-- The Modal -->
<div class="modal" id="exportar">
    <div class="modal-dialog">
        <div class="modal-content">
            <form target="_blank" action="{{ route('empresa.exportar')}}" method="GET">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Exportar Credenciales</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <label>Ingreso Desde</label>
                            <input required class="form-control" type="date" name="desde" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label>Ingreso Hasta</label>
                            <input required class="form-control" type="date" name="hasta" />
                        </div>
                        <div class="col-12">
                            <label>Grupo</label>
                            <select class="form-control" name="grupo">
                                @foreach ($grupo as $item)
                                    <option value="{{$item['codigo']}}">{{$item['codigo']}} - {{$item['descripcion']}}</option>
                                @endforeach
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Exportar</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>