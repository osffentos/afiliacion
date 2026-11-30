<x-app-layout>
    <x-slot name="header">
        <h2>{{ isset($registro) ? 'Editar Empresa' : 'Crear Empresa' }}</h2>
    </x-slot>

    <div class="container mt-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('afip.empresa-ddjj.update-store') }}">
            @csrf
            @if (isset($registro))
                <input hidden name="id" value="{{ $registro['id'] }}" />
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Razon Social</label>
                    <input type="text" name="razon_social" class="form-control"
                        value="{{ old('razon_social', $registro->razon_social ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fantasia</label>
                    <input type="text" name="fantasia" class="form-control"
                        value="{{ old('fantasia', $registro->fantasia ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">CUIT</label>
                    <input type="text" name="cuit" class="form-control"
                        value="{{ old('cuit', $registro->cuit ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Calle Fantasia</label>
                    <input type="text" name="calle_fan" class="form-control"
                        value="{{ old('calle_fan', $registro->calle_fan ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Número Fantasia</label>
                    <input type="text" name="numero_fan" class="form-control"
                        value="{{ old('numero_fan', $registro->numero_fan ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Piso/Depto Fantasia</label>
                    <input type="text" name="piso_fan" class="form-control"
                        value="{{ old('piso_fan', $registro->piso_fan ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Localidad Fantasia</label>
                    <input type="text" name="localidad_fan" class="form-control"
                        value="{{ old('localidad_fan', $registro->localidad_fan ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">CP Fantasia</label>
                    <input type="text" name="cp_fan" class="form-control"
                        value="{{ old('cp_fan', $registro->cp_fan ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control"
                        value="{{ old('telefono', $registro->telefono ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Calle Real</label>
                    <input type="text" name="calle" class="form-control"
                        value="{{ old('calle', $registro->calle ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Número Real</label>
                    <input type="text" name="numero" class="form-control"
                        value="{{ old('numero', $registro->numero ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Piso/Depto Real</label>
                    <input type="text" name="piso" class="form-control"
                        value="{{ old('piso', $registro->piso ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Localidad Real</label>
                    <input type="text" name="localidad" class="form-control"
                        value="{{ old('localidad', $registro->localidad ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">CP Real</label>
                    <input type="text" name="cp" class="form-control"
                        value="{{ old('cp', $registro->cp ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $registro->email ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Organismo Público</label>
                    <select name="organismo_publico" class="form-control">
                        <option value="0"
                            {{ old('organismo_publico', $registro->organismo_publico ?? '') == '0' ? 'selected' : '' }}>
                            No</option>
                        <option value="1"
                            {{ old('organismo_publico', $registro->organismo_publico ?? '') == '1' ? 'selected' : '' }}>
                            Sí</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit"
                    class="btn btn-primary">{{ isset($registro) ? 'Actualizar' : 'Crear' }}</button>
                <a href="{{ route('afip.empresa-ddjj.panel') }}" class="btn btn-secondary">Listado</a>
            </div>
        </form>
    </div>
</x-app-layout>
