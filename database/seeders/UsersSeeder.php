<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    // php artisan db:seed --class=UsersSeeder
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Delegacion Formosa',
                'email' => 'formosa',
                'filial' => '18',
                'password' => Hash::make('formosa10'),
                'role' => '20',
            ],
            [
                'name' => 'Delegacion Cordoba',
                'email' => 'cordoba',
                'filial' => '04',
                'password' => Hash::make('cordoba10'),
                'role' => '20',
            ],
            [
                'name' => 'Delegacion La Rioja',
                'email' => 'larioja',
                'filial' => '08',
                'password' => Hash::make('larioja10'),
                'role' => '20',
            ],
            [
                'name' => 'Delegacion Santiago del Estero',
                'email' => 'santiago',
                'filial' => '14',
                'password' => Hash::make('santiago10'),
                'role' => '20',
            ],

            /*
            [
                'name' => 'Delegacion Venado Tuerto',
                'email' => 'delvenatu',
                'filial' => '29',
                'password' => Hash::make('delvenatu'),
                'role' => '20',
            ],
            [
                'name' => 'Delegacion Misiones',
                'email' => 'delmisi',
                'filial' => '20',
                'password' => Hash::make('delmisi'),
                'role' => '20',
            ],
            */
            /*
            [
                'name' => 'Delegacion Mar del Plata',
                'email' => 'delmar',
                'filial' => '27',
                'password' => Hash::make('delmar'),
                'role' => '20',
            ],
            [
                'name' => 'Delegacion Villa Mercedes',
                'email' => 'villame',
                'filial' => '12',
                'password' => Hash::make('villame'),
                'role' => '20',
            ],
            [
                'name' => 'Delegacion Jujuy',
                'email' => 'deljuju',
                'filial' => '07',
                'password' => Hash::make('deljuju'),
                'role' => '20',
            ],
            */
            /*
            [
                'name' => 'Delegacion Corrientes',
                'email' => 'delcorri',
                'filial' => '05',
                'password' => Hash::make('delcorri'),
                'role' => '20',
            ],
            [
                'name' => 'Rosario',
                'email' => 'del20',
                'filial' => '09',
                'password' => Hash::make('del20'),
                'role' => '20',
            ],
            */
            /*
            [
                'name' => 'Rio Cuarto',
                'email' => 'delrio',
                'filial' => '30',
                'password' => Hash::make('delrio'),
                'role' => '20',
            ],
            [
                'name' => 'Tucuman',
                'email' => 'deltucu',
                'filial' => '15',
                'password' => Hash::make('deltucu'),
                'role' => '20',
            ],
            [
                'name' => '20 de Octubre',
                'email' => 'del20',
                'filial' => '09',
                'password' => Hash::make('del20'),
                'role' => '20',
            ],
            */
            /*
            [
                'name' => 'Afi Admin',
                'email' => 'afiadmin',
                'filial' => '99',
                'password' => Hash::make('afiadmin1314'),
                'role' => 'admin',
            ],
            */
            /*
            [
                'name' => 'Afiliaciones',
                'email' => 'afiliaciones',
                'filial' => '99',
                'password' => Hash::make('afiliaciones'),
                'role' => '9010',
            ],
            */
            /*
            [
                'name' => 'Consulta Padron',
                'email' => 'consultapadron',
                'filial' => '99',
                'password' => Hash::make('consultapadron'),
                'role' => 'consulta_padron',
            ],
            */
            /*        
            [
                'name' => 'Delegacion La Plata',
                'email' => 'delplata',
                'filial' => '02',
                'password' => Hash::make('delplata'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Rosario',
                'email' => 'delrosa',
                'filial' => '25',
                'password' => Hash::make('delrosa'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Bahia Blanca',
                'email' => 'delbahi',
                'filial' => '28',
                'password' => Hash::make('delbahi'),
                'role' => 20,
            ],
            */
            /*
            [
                'name' => 'Administracion10',
                'email' => 'administracion10',
                'filial' => '99',
                'password' => Hash::make('jeriko'),
            ],
            */
            /*
            [
                'name' => 'Administracion',
                'email' => 'administracion',
                'filial' => '99',
                'password' => Hash::make('administracion'),
            ],
            */
            /*
            [
                'name' => 'Cuenta Corriente Disc.',
                'email' => 'cuentacorrientedisc',
                'filial' => '99',
                'password' => Hash::make('cuentacorrientedisc'),
            ],
            */
            /*
            [
                'name' => 'Mesa de Entrada',
                'email' => 'mesaentrada',
                'filial' => '99',
                'password' => Hash::make('mesaentrada'),
            ],
            */
            /*
            [
                'name' => 'Analia',
                'email' => 'analia',
                'filial' => '99',
                'password' => Hash::make('analia2023'),
            ],
            /*
            [
                'name' => 'Presidencia',
                'email' => 'presi',
                'filial' => '99',
                'password' => Hash::make('presi'),
                'role' => 80,
            ],
            [
                'name' => 'Sistema',
                'email' => 'superad',
                'filial' => '99',
                'password' => Hash::make('superad'),
                'role' => "admin",
            ],
            [
                'name' => 'Afiaportes',
                'email' => 'afiaportes',
                'filial' => '99',
                'password' => Hash::make('afiaportes'),
                'role' => "admin",
            ],
            */
            /*
            [
                'name' => 'Aportes',
                'email' => 'aportes',
                'filial' => '99',
                'password' => Hash::make('aportes'),
                'role' => 90,
            ],
            [
                'name' => 'Gerencia',
                'email' => 'gere',
                'filial' => '99',
                'password' => Hash::make('gere'),
                'role' => 70,
            ],
            [
                'name' => 'Tesoreria',
                'email' => 'teso',
                'filial' => '99',
                'password' => Hash::make('teso'),
                'role' => 60,
            ],
            [
                'name' => 'Contaduria',
                'email' => 'conta',
                'filial' => '99',
                'password' => Hash::make('conta'),
                'role' => 50,
            ],
            [
                'name' => 'Mesa de Entrada',
                'email' => 'mesa',
                'filial' => '99',
                'password' => Hash::make('mesa'),
                'role' => 40,
            ],
            [
                'name' => 'Auditoria Medica',
                'email' => 'audimedic',
                'filial' => '99',
                'password' => Hash::make('audimedic'),
                'role' => 30,
            ],
            [
                'name' => 'Administrador Afiliados',
                'email' => 'adafi',
                'filial' => '99',
                'password' => Hash::make('adafi'),
                'role' => 10,
            ],
            [
                'name' => 'Delegacion Capital Federal',
                'email' => 'delcapi',
                'filial' => '01',
                'password' => Hash::make('delcapi'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Catamarca',
                'email' => 'delcata',
                'filial' => '03',
                'password' => Hash::make('delcata'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Cordoba',
                'email' => 'delcordo',
                'filial' => '04',
                'password' => Hash::make('delcordo'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Corrientes',
                'email' => 'delcorri',
                'filial' => '05',
                'password' => Hash::make('delcorri'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Entre Rios',
                'email' => 'delrios',
                'filial' => '06',
                'password' => Hash::make('delrios'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Jujuy',
                'email' => 'deljujuy',
                'filial' => '07',
                'password' => Hash::make('deljujuy'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion La Rioja',
                'email' => 'delrioja',
                'filial' => '08',
                'password' => Hash::make('delrioja'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Mendoza',
                'email' => 'delmendo',
                'filial' => '09',
                'password' => Hash::make('delmendo'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Salta',
                'email' => 'delsalta',
                'filial' => '10',
                'password' => Hash::make('delsalta'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion San Juan',
                'email' => 'deljuan',
                'filial' => '11',
                'password' => Hash::make('deljuan'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion San Luis',
                'email' => 'delluis',
                'filial' => '12',
                'password' => Hash::make('delluis'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Santa Fe',
                'email' => 'delsanfe',
                'filial' => '13',
                'password' => Hash::make('delsanfe'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Santiago del Estero',
                'email' => 'delestero',
                'filial' => '14',
                'password' => Hash::make('delestero'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Tucuman',
                'email' => 'deltucu',
                'filial' => '15',
                'password' => Hash::make('deltucu'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Chaco',
                'email' => 'delchaco',
                'filial' => '16',
                'password' => Hash::make('delchaco'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Chubut',
                'email' => 'delchubut',
                'filial' => '17',
                'password' => Hash::make('delchubut'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Formosa',
                'email' => 'delformo',
                'filial' => '18',
                'password' => Hash::make('delformo'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion La Pampa',
                'email' => 'delpam',
                'filial' => '19',
                'password' => Hash::make('delpam'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Misiones',
                'email' => 'delmisio',
                'filial' => '20',
                'password' => Hash::make('delmisio'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Neuquen',
                'email' => 'delneuque',
                'filial' => '21',
                'password' => Hash::make('delneuque'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Rio Negro',
                'email' => 'delrione',
                'filial' => '22',
                'password' => Hash::make('delrione'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Santa Cruz',
                'email' => 'delcruz',
                'filial' => '23',
                'password' => Hash::make('delcruz'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Tercera Verificacion',
                'email' => 'deltercera',
                'filial' => '24',
                'password' => Hash::make('deltercera'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Patagonia',
                'email' => 'delpata',
                'filial' => '26',
                'password' => Hash::make('delpata'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Mar del Plata',
                'email' => 'delmardel',
                'filial' => '27',
                'password' => Hash::make('delmardel'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Venado Tuerto',
                'email' => 'delvena',
                'filial' => '29',
                'password' => Hash::make('delvena'),
                'role' => 20,
            ],
            [
                'name' => 'Delegacion Rio IV',
                'email' => 'delrio4',
                'filial' => '30',
                'password' => Hash::make('delrio4'),
                'role' => 20,
            ]
            */
        ]);
    }
}
