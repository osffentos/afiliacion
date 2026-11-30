<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // php artisan db:seed --class=UsersSeeder
    public function run()
    {
        $this->call([
            EstadoCivilSeeder::class,
            NacionalidadSeeder::class,
            ProvinciaSeeder::class,
            ProvinciaAfipSeeder::class,
            LocalidadSeeder::class,
            TipoDomicilioSeeder::class,
            TipoSituacionSeeder::class,
            TipoBeneficiarioSeeder::class,
            TipoIncapacidadSeeder::class,
            TipoParentescoSeeder::class,
            EmpresaCampoSeeder::class,
            FilialSeeder::class,
            ObraSocialSeeder::class,
            GrupoSeeder::class,
            SubGrupoSeeder::class,
            TipoDocumentoSeeder::class,
            TipoSexoSeeder::class,
            TipoArchivoSeeder::class,
            FileSSSMovimientoSeeder::class,
            EntidadTipoSeeder::class,
            EntidadSubTipoSeeder::class,
            CodigoErrorSeeder::class,
            UsersSeeder::class,
            LevelSeeder::class
        ]);
    }
}
