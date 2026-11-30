<x-jet-form-section submit="updateProfileInformation">
    <x-slot name="title">
        {{ __('Información de Perfil') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Actualice la información de perfil y la dirección de correo electrónico de su cuenta.') }}
    </x-slot>

    <x-slot name="form">
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4">
                <!-- Profile Photo File Input -->
                <input type="file" class="hidden"
                            wire:model="photo"
                            x-ref="photo"
                            x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

                <x-jet-label for="photo" value="{{ __('Photo') }}" />

                <!-- Current Profile Photo -->
                <div class="mt-2" x-show="! photoPreview">
                    <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="rounded-full h-20 w-20 object-cover">
                </div>

                <!-- New Profile Photo Preview -->
                <div class="mt-2" x-show="photoPreview">
                    <span class="block rounded-full w-20 h-20"
                          x-bind:style="'background-size: cover; background-repeat: no-repeat; background-position: center center; background-image: url(\'' + photoPreview + '\');'">
                    </span>
                </div>

                <x-jet-secondary-button class="mt-2 mr-2" type="button" x-on:click.prevent="$refs.photo.click()">
                    {{ __('Select A New Photo') }}
                </x-jet-secondary-button>

                @if ($this->user->profile_photo_path)
                    <x-jet-secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                        {{ __('Remove Photo') }}
                    </x-jet-secondary-button>
                @endif

                <x-jet-input-error for="photo" class="mt-2" />
            </div>
        @endif

        <!-- Name -->
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="name" value="{{ __('Nombre') }}" />
            <x-jet-input id="name" type="text" class="mt-1 block w-full" wire:model.defer="state.name" autocomplete="name" />
            <x-jet-input-error for="name" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="email" value="{{ __('Email') }}" />
            <x-jet-input id="email" type="email" class="mt-1 block w-full" wire:model.defer="state.email" />
            <x-jet-input-error for="email" class="mt-2" />
        </div>

        <!-- Telefono -->
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="telefono" value="{{ __('Telefono') }}" />
            <x-jet-input id="telefono" type="texto" class="mt-1 block w-full" wire:model.defer="state.telefono" />
            <x-jet-input-error for="telefono" class="mt-2" />
        </div>

        <!-- Direccón -->
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="direccion" value="{{ __('Direacción') }}" />
            <x-jet-input id="direccion" type="texto" class="mt-1 block w-full" wire:model.defer="state.direccion" />
            <x-jet-input-error for="direccion" class="mt-2" />
        </div>

        <!-- Localidad -->
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="localidad" value="{{ __('Localidad') }}" />
            <x-jet-input id="localidad" type="texto" class="mt-1 block w-full" wire:model.defer="state.localidad" />
            <x-jet-input-error for="localidad" class="mt-2" />
        </div>

        <!-- Provincia -->
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="provincia_code" value="{{ __('Provincia') }}" />
            <?php $provincias = \App\Models\Provincia::all()->toArray() ?>
            <select id="provincia_code" name="provincia_code" class="form-control form-control" wire:model.defer="state.provincia_code">
                <option value="" hidden>Seleccionar</option>
                @foreach ( $provincias as $key => $provincia)
                    <option value="{{$provincia['codigo']}}" {{ (( $state['provincia_code'] == $provincia['codigo']) || (old('provincia_code') == $provincia['codigo']) ) ? 'selected=true' : ''}} >{{$provincia['codigo'] . ' - ' . $provincia['descripcion']}}</option>
                @endforeach
            </select>
        </div>

        <!-- Filial -->
        <?php
            $filial = App\Models\Filial::where('codigo','=',$state['filial'])->first();
        ?>
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="filial" value="{{ __('Filial') }}" />
            <x-jet-input id="filial" type="texto" class="mt-1 block w-full" value="{{$filial['codigo'] . ' - ' . $filial['descripcion']}}" disabled/>
            <x-jet-input-error for="filial" class="mt-2" />
        </div>

    </x-slot>

    <x-slot name="actions">
        <x-jet-action-message class="mr-3" on="saved">
            {{ __('Guardado.') }}
        </x-jet-action-message>

        <x-jet-button wire:loading.attr="disabled" wire:target="photo">
            {{ __('Guardar') }}
        </x-jet-button>
    </x-slot>
</x-jet-form-section>
