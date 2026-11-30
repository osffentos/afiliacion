<x-app-layout>
    <x-slot name="header">
      <h2>
        Importacion Aportes OSDE
      </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <div class="container">
            <form action="{{isset($viewData['archivoDat']) ? route('osde.editar'): route('osde.importar')}}" method="POST" enctype="multipart/form-data">
                @csrf
                @if (isset($viewData['archivoDat']))
                <input hidden value="{{$viewData['archivoDat']['id']}}" name="datId" />
                <input hidden value="{{$viewData['archivoDat']['fecha']}}" name="oldPeriodo" />
                @endif
                <div class="row no-gutters">
                    <div class="col-12 p-2">
                        <label><b><u>Periodo</b></u></label>
                        <input required name="periodo" type="month" class="form-control" style="max-width: min-content;" value="{{isset($viewData['archivoDat']) ? substr($viewData['archivoDat']['fecha'],0,7) : ''}}">
                    </div>
                    <div class="col-12 col-md-6 p-2">
                        <label><b><u>Pagos Efectuados</b></u></label>
                        <input required name="pagoEfectuado" step=".01" type="number" class="form-control" value="{{isset($viewData['archivoDat']) ? $viewData['archivoDat']['pago_efectuado'] : ''}}"/>
                    </div>
                    <div class="col-12 col-md-6 p-2">
                        <label><b><u>Impuesto al cheque</b></u></label>
                        <input required name="impuestoCheque" step=".01" type="number" class="form-control" value="{{isset($viewData['archivoDat']) ? $viewData['archivoDat']['impuesto_cheque'] : ''}}"/>
                    </div>
                    <div class="col-12 col-md-6 p-2">
                        <label><b><u>Saldo Subsidio Desempleo</b></u></label>
                        <input required name="saldoSubsidioDesempleo" step=".01" type="number" class="form-control" value="{{isset($viewData['archivoDat']) ? $viewData['archivoDat']['saldo_subsidio_desempleo'] : ''}}"/>
                    </div>
                    <div class="col-12 col-md-6 p-2">
                        <label><b><u>Saldo Subsidio Automatico</b></u></label>
                        <input required name="saldoSubsidioAutomatico" step=".01" type="number" class="form-control" value="{{isset($viewData['archivoDat']) ? $viewData['archivoDat']['saldo_subsidio_automatico'] : ''}}"/>
                    </div>
                    @if (!isset($viewData['archivoDat']))
                        <div class="col-12 col-md-6 p-2">
                            <label><b><u>Archivo Liquidacion .dat</b></u></label><br />
                            <input type="file" name="archivodat" required/>
                        </div>
                    @endif
                    <div class="col-12 col-md-6 p-2">
                        <label><b><u>Otros Archivos</b></u></label><br />
                        <input type="file" name="archivos[]" multiple="multiple" />
                    </div>
                    @if (isset($viewData['archivosOtros']))
                        <div class="col-12 p-2">
                            <label><b><u>Seleccione Archivos a Eliminar</u></b></label>
                            @foreach ($viewData['archivosOtros'] as $item)
                                <div class="form-group form-check">
                                    <input name="eliminar[]" type="checkbox" class="form-check-input" value="{{$item['id']}}">
                                    <label class="form-check-label">{{$item['name']}}</label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="col-12 p-2">
                        <button type="submit" class="btn btn-success float-right">Aceptar</button>
                        @if (isset($viewData['archivoDat']))
                            <a class="btn btn-danger float-right mx-2" href="{{route('osde.eliminar',['periodo'=>$viewData['archivoDat']['fecha']])}}" onclick="return confirm('Esta por eliminar todos los archivos asociados al periodo '+'{{substr($viewData['archivoDat']['fecha'],5,2).'-'.substr($viewData['archivoDat']['fecha'],0,4)}}'+' ¿Desea continuar?')">Eliminar Todo</a>
                        @endif
                        <div style="clear: both;"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>