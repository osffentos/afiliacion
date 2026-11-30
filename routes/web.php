<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\Auth\Login;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\App\Level_0\EstadoCivilControllerL0;
use App\Http\Controllers\App\Level_0\FilialControllerL0;
use App\Http\Controllers\App\Level_0\GrupoControllerL0;
use App\Http\Controllers\App\Level_0\LocalidadControllerL0;
use App\Http\Controllers\App\Level_0\NacionalidadControllerL0;
use App\Http\Controllers\App\Level_0\ObraSocialControllerL0;
use App\Http\Controllers\App\Level_0\ProvinciaControllerL0;
use App\Http\Controllers\App\Level_0\SubGrupoControllerL0;
use App\Http\Controllers\App\Level_0\TipoParentescoControllerL0;
use App\Http\Controllers\App\Level_0\TipoDomicilioControllerL0;
use App\Http\Controllers\App\Level_0\TipoSituacionControllerL0;
use App\Http\Controllers\App\Level_0\TipoBeneficiarioControllerL0;
use App\Http\Controllers\App\Level_0\TipoIncapacidadControllerL0;
use App\Http\Controllers\App\Level_0\TipoDocumentoControllerL0;
use App\Http\Controllers\App\Level_0\TipoFileControllerL0;
use App\Http\Controllers\App\Level_0\UserControllerL0;

use App\Http\Controllers\App\ImportacionController;

use App\Http\Controllers\App\AfiliadoController;
use App\Http\Controllers\App\AfiliadoFilesController;
use App\Http\Controllers\App\AfiliadoMovimientoController;
use App\Http\Controllers\App\AfipController;
use App\Http\Controllers\App\AltaBajaAfiliadoSistemaController;
use App\Http\Controllers\App\AltaBajaAfiliadoSSSController;
use App\Http\Controllers\App\AltaBajaAfiliadoSSSReciveController;
use App\Http\Controllers\App\AportesExportacionBancoNacionController;
use App\Http\Controllers\App\AportesJustoDaractController;
use App\Http\Controllers\App\AportesOsseController;
use App\Http\Controllers\App\AportesVillaMercedesController;
use App\Http\Controllers\App\AvisoInternacionController;
use App\Http\Controllers\App\CertificadoDiscapacidadController;
use App\Http\Controllers\App\CertificadoEstudioController;
use App\Http\Controllers\App\ConsultaController;
use App\Http\Controllers\App\CuentaCorrienteController;
use App\Http\Controllers\App\DatosComplementariosController;
use App\Http\Controllers\App\EmpresaController;
use App\Http\Controllers\App\EstadisticasController;
use App\Http\Controllers\App\FacturaController;
use App\Http\Controllers\App\FacturaHospitalController;
use App\Http\Controllers\App\FileSSSAceptadosRechazadosController;
use App\Http\Controllers\App\FileSSSController;
use App\Http\Controllers\App\FileSSSDesempleoController;
use App\Http\Controllers\App\FileSSSExportacionController;
use App\Http\Controllers\App\FileSSSOpcionesController;
use App\Http\Controllers\App\FormularioReintegro;
use App\Http\Controllers\App\InformeController;
use App\Http\Controllers\App\InformeSSSController;
use App\Http\Controllers\App\IngresosEspecialesController;
use App\Http\Controllers\App\LiquidacionController;
use App\Http\Controllers\App\LiquidacionFacturaHospitalController;
use App\Http\Controllers\App\LiquidacionReintegroController;
use App\Http\Controllers\App\MailController;
use App\Http\Controllers\App\NovedadesController;
use App\Http\Controllers\App\OpenFileController;
use App\Http\Controllers\App\OrdenPagoController;
use App\Http\Controllers\App\OsdeController;
use App\Http\Controllers\App\PadronController;
use App\Http\Controllers\App\PadronSSSController;
use App\Http\Controllers\App\ReintegroController;
use App\Http\Controllers\App\Rio4Controller;
use App\Http\Controllers\App\AportesNomenclaturaController;
use App\Http\Controllers\App\AfipEmpresaDDJJController;
use App\Http\Controllers\App\ScisController;

use App\Helpers\Helper;
use App\Helpers\HelperAfiliado;
use App\Helpers\HelperAfip;
use App\Helpers\HelperAltaBajaAfiliado;
use App\Helpers\HelperReintegro;
use App\Helpers\HelperEmpresa;
use App\Http\Controllers\App\AfiliadoHIstorialSssController;
use App\Http\Controllers\App\AfiliadoSeguimientoController;
use App\Http\Controllers\App\CuitController;
use App\Http\Controllers\App\EmailController;
use App\Http\Controllers\App\EmpresaActaController;
use App\Http\Controllers\App\HospitalController;
use App\Http\Controllers\App\Level_0\SistemaController;
use App\Http\Controllers\App\Level_0\TipoArchivoControllerL0;
use App\Http\Controllers\App\PlanSuperadorController;
use App\Http\Controllers\App\ProcesoController;

Route::post('email/send', [EmailController::class, 'sendNew'])->name('email.send');

Route::get('/', [Login::class, 'index'])->name('login.index');

Route::get('importacion/empresa', [ImportacionController::class, 'empresa']);
Route::get('importacion/maestro', [ImportacionController::class, 'maestro']);
Route::get('importacion/maestroCodigoPostal', [ImportacionController::class, 'maestroCodigoPostal']);

Route::resource('manage-user', UserControllerL0::class);
Route::resource('manage-estado-civil', EstadoCivilControllerL0::class);
Route::resource('manage-nacionalidad', NacionalidadControllerL0::class);
Route::resource('manage-provincia', ProvinciaControllerL0::class);
Route::resource('manage-tipo-domicilio', TipoDomicilioControllerL0::class);
Route::resource('manage-tipo-situacion', TipoSituacionControllerL0::class);
Route::resource('manage-tipo-beneficiario', TipoBeneficiarioControllerL0::class);
Route::resource('manage-tipo-incapacidad', TipoIncapacidadControllerL0::class);
Route::resource('manage-tipo-documento', TipoDocumentoControllerL0::class);
Route::resource('manage-tipo-parentesco', TipoParentescoControllerL0::class);
Route::resource('manage-tipo-file', TipoFileControllerL0::class);
Route::resource('manage-filial', FilialControllerL0::class);
Route::resource('manage-obra-social', ObraSocialControllerL0::class);
Route::resource('manage-grupo', GrupoControllerL0::class);
Route::resource('manage-tipo-archivo', TipoArchivoControllerL0::class);
Route::get('manage-grupo/remove/{id}', [GrupoControllerL0::class, 'remove'])->name('manage-grupo.remove');
Route::resource('manage-sub-grupo', SubGrupoControllerL0::class);
Route::resource('manage-localidad', LocalidadControllerL0::class);

Route::post('manage-user/search', [UserControllerL0::class, 'searchUserByEmail'])->name('manage-user.search');

Route::prefix('empresa')->name('empresa.')->group(function () {
    Route::get('', [EmpresaController::class, 'index'])->name('index');
    Route::get('create', [EmpresaController::class, 'create'])->name('create');
    Route::get('edit', [EmpresaController::class, 'edit'])->name('edit');
    Route::post('store-update', [EmpresaController::class, 'storeOrUpdate'])->name('store-update');
    Route::get('exportar-credenciales', [EmpresaController::class, 'exportar'])->name('exportar');
    Route::get('check-cuit-empleador', [EmpresaController::class, 'checkCuitEmpresa'])->name('check-cuit-empleador');
    Route::get('create-campo', [EmpresaController::class, 'createCampo'])->name('create-campo');
    Route::post('create-campo', [EmpresaController::class, 'storeCampo'])->name('store-campo');
    Route::get('panel-campo', [EmpresaController::class, 'panelCampo'])->name('panel-campo');
    Route::get('baja-plan/{cuit}', [EmpresaController::class, 'bajaPlan'])->name('baja-plan');
    Route::get('comparativo', [EmpresaController::class, 'comparativo'])->name('comparativo');
});

Route::prefix('cuit')->name('cuit.')->group(function () {
    Route::get('', [CuitController::class, 'index'])->name('index');
    Route::get('/create-search', [CuitController::class, 'createSearch'])->name('create-search');
    Route::get('/create', [CuitController::class, 'create'])->name('create');
    Route::post('/update-store', [CuitController::class, 'updateStore'])->name('update-store');
});

Route::prefix('plan-superador')->name('plan-superador.')->group(function () {

    // Listado
    Route::get('', [PlanSuperadorController::class, 'index'])->name('index');
    // Alta / Edición (opcional ID)
    Route::get('create/{id?}', [PlanSuperadorController::class, 'create'])->name('create');
    // Guardar (alta o update)
    Route::post('store', [PlanSuperadorController::class, 'updateStore'])->name('store');

    Route::get('afiliado-update-plan', [PlanSuperadorController::class, 'afiliadoUpdatePlan'])->name('afiliado-update-plan');
    Route::post('afiliado-store-plan', [PlanSuperadorController::class, 'afiliadoStorePlan'])->name('afiliado-store-plan');
});




Route::get('afiliado/{afiliado_id}/delete-archivo/{archivo_id}', [AfiliadoController::class, 'deleteArchivo'])->name('afiliado.delete-archivo');

Route::prefix('afiliado')->name('afiliado.')->group(function () {
    Route::get('{afiliado_id}/expediente/rechazados', [AfiliadoFilesController::class, 'viewRejected'])->name('expediente-rejected');
    Route::get('{afiliado_id}/expediente/aprobar/{file_id}', [AfiliadoFilesController::class, 'aprobar'])->name('expediente-rejected.aprobar');
});

Route::prefix('alta-baja-afiliado-sistema')->name('alta-baja-afiliado-sistema.')->group(function () {

    Route::get('/approve/{id}', [AltaBajaAfiliadoSistemaController::class, 'approve'])->name('approve');
    Route::get('/reject/{id}', [AltaBajaAfiliadoSistemaController::class, 'reject'])->name('reject');
    Route::get('/change-anulado/{id}', [AltaBajaAfiliadoSistemaController::class, 'changeAnulado'])->name('change-anulado');
    Route::post('/update', [AltaBajaAfiliadoSistemaController::class, 'update'])->name('update');
    Route::post('/delete', [AltaBajaAfiliadoSistemaController::class, 'delete'])->name('delete');
});

Route::prefix('alta-baja-afiliado-sss')->name('alta-baja-afiliado-sss.')->group(function () {

    Route::post('store', [AltaBajaAfiliadoSSSController::class, 'store'])->name('store');
    Route::get('change-anulado/{id}', [AltaBajaAfiliadoSSSController::class, 'changeAnulado'])->name('change-anulado');
    Route::post('update', [AltaBajaAfiliadoSSSController::class, 'update'])->name('update');
    Route::get('delete', [AltaBajaAfiliadoSSSController::class, 'delete'])->name('delete');
});

Route::prefix('alta-baja-afiliado-sss-recive')->name('alta-baja-afiliado-sss-recive.')->group(function () {

    Route::post('store', [AltaBajaAfiliadoSSSReciveController::class, 'store'])->name('store');
    Route::get('change-anulado/{id}', [AltaBajaAfiliadoSSSReciveController::class, 'changeAnulado'])->name('change-anulado');
    Route::post('update', [AltaBajaAfiliadoSSSReciveController::class, 'update'])->name('update');
});




Route::get('check-cuil', [Helper::class, 'checkRepeatedCuil'])->name('afiliado.check-cuil');
Route::get('check-cuil-titular', [Helper::class, 'checkRepeatedCuilTitular'])->name('afiliado.check-cuil-titular');
Route::get('check-apellido-nombre', [Helper::class, 'checkRepeatedApellidoNombreTitular'])->name('afiliado.check-apellido-nombre');
Route::get('check-dni', [Helper::class, 'checkRepeatedNumeroDocumento'])->name('afiliado.check-numero_documento');

Route::prefix('afiliado/{afiliado_id}')->name('afiliado.')->group(function () {

    Route::get('novedades-sss', [AfiliadoController::class, 'afiliadoNovedadesSSS'])->name('sss');
    Route::get('novedades-sss/{file_id}', [AfiliadoController::class, 'afiliadoNovedadesSSSDetalle'])->name('sss.detalle');

    Route::post('upload-file', [AfiliadoFilesController::class, 'uploadFile'])->name('upload-file');
});


Route::prefix('manage-entidad-tipo')->name('manage-entidad-tipo.')->group(function () {
    Route::get('', [EntidadTipoControllerL03040::class, 'index'])->name('index');
    Route::get('crear', [EntidadTipoControllerL03040::class, 'create'])->name('create');
    Route::get('editar/{id}', [EntidadTipoControllerL03040::class, 'edit'])->name('edit');
    Route::post('store', [EntidadTipoControllerL03040::class, 'storeOrUpdate'])->name('store');
    Route::put('update/{id}', [EntidadTipoControllerL03040::class, 'storeOrUpdate'])->name('update');
});

Route::prefix('manage-entidad-sub-tipo')->name('manage-entidad-sub-tipo.')->group(function () {
    Route::get('', [EntidadSubTipoControllerL03040::class, 'index'])->name('index');
    Route::get('crear', [EntidadSubTipoControllerL03040::class, 'create'])->name('create');
    Route::get('editar/{id}', [EntidadSubTipoControllerL03040::class, 'edit'])->name('edit');
    Route::post('store', [EntidadSubTipoControllerL03040::class, 'storeOrUpdate'])->name('store');
    Route::put('update/{id}', [EntidadSubTipoControllerL03040::class, 'storeOrUpdate'])->name('update');
});

Route::prefix('manage-entidad-contacto')->name('manage-entidad-contacto.')->group(function () {
    Route::post('store', [EntidadContactoControllerL03040::class, 'storeOrUpdate'])->name('store');
    Route::post('update', [EntidadContactoControllerL03040::class, 'storeOrUpdate'])->name('update');
});

Route::prefix('manage-entidad-banco')->name('manage-entidad-banco.')->group(function () {
    Route::post('store', [EntidadBancoControllerL03040::class, 'storeOrUpdate'])->name('store');
    Route::post('update', [EntidadBancoControllerL03040::class, 'storeOrUpdate'])->name('update');
});

Route::prefix('manage-entidad')->name('manage-entidad.')->group(function () {
    Route::get('', [EntidadControllerL03040::class, 'index'])->name('index');
    Route::get('crear', [EntidadControllerL03040::class, 'create'])->name('create');
    Route::get('editar/{id}', [EntidadControllerL03040::class, 'edit'])->name('edit');
    Route::post('store', [EntidadControllerL03040::class, 'storeOrUpdate'])->name('store');
    Route::put('update/{id}', [EntidadControllerL03040::class, 'storeOrUpdate'])->name('update');
});


Route::prefix('update-localidad')->name('update-localidad.')->group(function () {

    Route::get('', [AfiliadoController::class, 'updateLocalidadView'])->name('index');
    Route::post('store', [AfiliadoController::class, 'updateLocalidadStore'])->name('store');
    Route::post('agregar', [AfiliadoController::class, 'updateLocalidadAgregar'])->name('agregar');
    Route::get('importar', [AfiliadoController::class, 'codigoPostalImport'])->name('importar');
    Route::get('importar-2', [AfiliadoController::class, 'codigoPostalImport2'])->name('importar-2');
});

Route::prefix('padron')->name('padron.')->group(function () {

    Route::get('', [PadronController::class, 'panel'])->name('panel');
    Route::get('piramide-xlsx', [PadronController::class, 'piramideDownloadXlsx'])->name('piramide-download-xlsx');
    Route::get('piramide-pdf', [PadronController::class, 'piramideDownloadPdf'])->name('piramide-download-pdf');

    Route::get('panel-sss', [PadronSSSController::class, 'panel'])->name('panel-sss');

    Route::get('exportar-activos-verficacion', [PadronController::class, 'exportarActivosVerificacion'])->name('exportar-activos-verificacion');
});

Route::prefix('afiliado-movimiento')->name('afiliado-movimiento.')->group(function () {

    Route::post('resolver', [AfiliadoMovimientoController::class, 'resolve'])->name('resolve');
});

Route::prefix('file-sss-detalle')->name('file-sss-detalle.')->group(function () {
    Route::get('revertir-novedad/{item_id}', [FileSSSController::class, 'revertir'])->name('revertir-novedad');
    Route::get('revertir-opcion/{item_id}', [FileSSSOpcionesController::class, 'revertir'])->name('revertir-opcion');
    Route::get('update-status', [FileSSSController::class, 'updateStatus'])->name('update-status');
});

Route::prefix('file-sss-desempleo')->name('file-sss-desempleo.')->group(function () {

    Route::get('archivos', [FileSSSDesempleoController::class, 'archivos'])->name('archivos');
    Route::get('crear', [FileSSSDesempleoController::class, 'crear'])->name('crear');
    Route::get('detalle/{file_id}', [FileSSSDesempleoController::class, 'detalle'])->name('detalle');
    Route::post('guardar', [FileSSSDesempleoController::class, 'guardar'])->name('guardar');
    Route::get('panel', [FileSSSDesempleoController::class, 'panel'])->name('panel');
});

Route::prefix('certificado-estudio')->name('certificado-estudio.')->group(function () {

    Route::get('{certificado_estudio_id}/resolver/{status}', [CertificadoEstudioController::class, 'resolver'])->name('resolver');
});
Route::prefix('certificado-discapacidad')->name('certificado-discapacidad.')->group(function () {

    Route::get('{certificado_discapacidad_id}/resolver/{status}', [CertificadoDiscapacidadController::class, 'resolver'])->name('resolver');
});

Route::prefix('estadisticas')->name('estadisticas.')->group(function () {

    Route::get('grupo-filial', [EstadisticasController::class, 'grupoFilialIndex'])->name('grupo-filial-index');
    Route::post('grupo-filial', [EstadisticasController::class, 'grupoFilialPost'])->name('grupo-filial-post');
    Route::get('grupo-provincia', [EstadisticasController::class, 'grupoProvinciaIndex'])->name('grupo-provincia-index');
    Route::post('grupo-provincia', [EstadisticasController::class, 'grupoProvinciaPost'])->name('grupo-provincia-post');
    Route::get('localidades', [EstadisticasController::class, 'localidadesIndex'])->name('localidades-index');
    Route::post('localidades', [EstadisticasController::class, 'localidadesPost'])->name('localidades-post');
    Route::get('filial', [EstadisticasController::class, 'mensual'])->name('mensual');
    Route::get('tipo-beneficiario', [EstadisticasController::class, 'tipoBeneficiario'])->name('tipo-beneficiario');
    Route::get('tipo-beneficiario-zona-geografica', [EstadisticasController::class, 'tipoBeneficiarioZonaGeografica'])->name('tipo-beneficiario-zona-geografica');
    Route::get('red-salud-prestadora', [EstadisticasController::class, 'grupo'])->name('grupo');
});

Route::prefix('file-sss')->name('file-sss.')->group(function () {

    Route::get('panel', [FileSSSController::class, 'panel'])->name('panel');
    Route::get('archivos', [FileSSSController::class, 'index'])->name('index');
    Route::get('archivos/detalle/{file_sss_id}', [FileSSSController::class, 'detalle'])->name('detalle');
    Route::get('crear-movimiento/{id}/{tipo}', [FileSSSController::class, 'createMovimiento'])->name('create-movimiento');

    Route::post('import', [FileSSSController::class, 'importFileSSSNovedades'])->name('import');
});

Route::prefix('file-sss-opciones')->name('file-sss-opciones.')->group(function () {

    Route::get('archivos', [FileSSSOpcionesController::class, 'archivos'])->name('archivos');
    Route::get('archivos/detalle/{file_sss_id}', [FileSSSOpcionesController::class, 'detalle'])->name('detalle');
    Route::post('archivos/import', [FileSSSOpcionesController::class, 'import'])->name('import');
    Route::get('create-afiliado/{FileSSSDetalleOpcionesId}', [FileSSSOpcionesController::class, 'afiliadoTitularMovimientoCreate'])->name('create-afiliado');
    Route::get('update-status', [FileSSSOpcionesController::class, 'updateStatus'])->name('update-status');
    Route::get('panel', [FileSSSOpcionesController::class, 'panel'])->name('panel');
});

Route::prefix('file-sss-aceptados-rechazados')->name('file-sss-aceptados-rechazados.')->group(function () {

    Route::get('generate-dates', [FileSSSAceptadosRechazadosController::class, 'generateDates'])->name('generate-dates');
    Route::get('panel', [FileSSSAceptadosRechazadosController::class, 'panel'])->name('panel');
    Route::get('archivos', [FileSSSAceptadosRechazadosController::class, 'index'])->name('index');
    Route::post('import', [FileSSSAceptadosRechazadosController::class, 'import'])->name('import');
    Route::get('delete/{fileId}', [FileSSSAceptadosRechazadosController::class, 'delete'])->name('delete');
    Route::get('prcesar-aceptados/id/{file_id}/fecha/{fecha}', [FileSSSAceptadosRechazadosController::class, 'processAceptados'])->name('process-aceptados');
    Route::get('ok/{id}', [FileSSSAceptadosRechazadosController::class, 'ok'])->name('ok');
    Route::get('{file_sss_id}', [FileSSSAceptadosRechazadosController::class, 'detalle'])->name('detalle');
    Route::post('change-confirmado', [FileSSSAceptadosRechazadosController::class, 'changeConfirmado'])->name('change-confirmado');
});

Route::prefix('file-sss')->name('file-sss.')->group(function () {

    Route::post('export/altas', [FileSSSController::class, 'exportFileSSSAltas'])->name('altas');
    Route::post('export/bajas', [FileSSSController::class, 'exportFileSSSBajas'])->name('bajas');
    Route::post('export/modificaciones', [FileSSSController::class, 'exportFileSSSModificaciones'])->name('modificaciones');
});

Route::prefix('file-sss-exportacion')->name('file-sss-exportacion.')->group(function () {

    Route::get('', [FileSSSExportacionController::class, 'index'])->name('index');
    Route::post('agregar-afiliado', [FileSSSExportacionController::class, 'addAfiliado'])->name('add-afiliado');
    Route::post('borrar-afiliado', [FileSSSExportacionController::class, 'deleteAfiliado'])->name('delete-afiliado');
    Route::post('finalizar', [FileSSSExportacionController::class, 'finish'])->name('finish');
    Route::get('agregar-faltantes', [FileSSSExportacionController::class, 'agregarFaltantes'])->name('agregar-faltantes');
    Route::get('copy-confirmacion-to-presentacion', [FileSSSExportacionController::class, 'copyConfirmacionToPresentacion']);

    Route::post('finalizar-excel', [FileSSSExportacionController::class, 'finishExcel'])->name('finish-excel');
    Route::post('finalizar-pdf', [FileSSSExportacionController::class, 'finishPdf'])->name('finish-pdf');

    Route::get('archivos-enviados', [FileSSSExportacionController::class, 'archivosEnviados'])->name('archivos-enviados');
    Route::post('importar-enviado', [FileSSSExportacionController::class, 'importarEnviado'])->name('importar-enviado');
    Route::get('delete-enviado', [FileSSSExportacionController::class, 'deleteEnviado'])->name('delete-enviado');

    Route::get('aceptados-rechazados-enviados', [FileSSSExportacionController::class, 'aceptadosRechazadosEnviadosView'])->name('aceptados-rechazados-enviados');
    Route::get('aceptados-rechazados-enviados-filter', [FileSSSExportacionController::class, 'aceptadosRechazadosEnviados'])->name('aceptados-rechazados-enviados.post');
});

Route::get('file-sss/panel-general', [FileSSSController::class, 'panelGeneral'])->name('file-sss.panel-general');

Route::prefix('factura-hospital')->name('factura-hospital.')->group(function () {

    //Route::get('item-id/{item_id}/debitar', [FacturaHospitalController::class, 'resolverAfiliadoDebitar'])->name('resolver-item-debitar');
});

Route::get('exportacion-excel/afiliados', [AfiliadoController::class, 'index'])->name('exportacion-excel.index');

Route::get('importacion-csv/afiliado', [ImportacionController::class, 'afiliado'])->name('importacion-csv.afiliado');
Route::get('importacion-csv/afiliado-update', [ImportacionController::class, 'afiliadoUpdate'])->name('importacion-csv.afiliado-update');

Route::get('importacion-csv/vincular-titular', [ImportacionController::class, 'vincularTitular'])->name('importacion-csv.vincularTitular');
Route::get('importacion/empresa-maestro', [ImportacionController::class, 'empresaMaestro'])->name('empresa-maestro');

Route::get('php-info', [SistemaController::class, 'phpInfo']);


Route::prefix('afiliado/{afiliado_id}')->name('afiliado.')->group(function () {

    Route::get('historial-sss', [AfiliadoHIstorialSssController::class, 'index'])->name('historial-sss');

    Route::prefix('certificado-estudio')->name('certificado-estudio.')->group(function () {
        Route::get('delete/{certificado_estudio_id}', [CertificadoEstudioController::class, 'delete'])->name('delete');
        Route::get('{certificado_estudio_id}', [CertificadoEstudioController::class, 'showCreate'])->name('show');
        Route::get('crear', [CertificadoEstudioController::class, 'showCreate'])->name('create');
        Route::post('store-update', [CertificadoEstudioController::class, 'storeUpdate'])->name('storeUpdate');
    });
    Route::prefix('certificado-discapacidad')->name('certificado-discapacidad.')->group(function () {
        Route::get('delete/{certificado_discapacidad_id}', [CertificadoDiscapacidadController::class, 'delete'])->name('delete');
        Route::get('show/{certificado_discapacidad_id}', [CertificadoDiscapacidadController::class, 'showCreate'])->name('show');
        Route::get('crear', [CertificadoDiscapacidadController::class, 'showCreate'])->name('create');
        Route::post('store-update', [CertificadoDiscapacidadController::class, 'storeUpdate'])->name('storeUpdate');
    });
});

Route::prefix('afiliado-movimiento')->name('afiliado-movimiento.')->group(function () {

    Route::get('crear-titular', [AfiliadoMovimientoController::class, 'crearTitular'])->name('create-titular');
    Route::get('crear-IGF/{titular_id}', [AfiliadoMovimientoController::class, 'crearIGF'])->name('crear-igf');
    Route::get('crear-modificacion/{afiliado_id}', [AfiliadoMovimientoController::class, 'crearModificacion'])->name('create-modify');

    Route::post('store/{action}', [AfiliadoMovimientoController::class, 'store'])->name('store');

    Route::get('show/{id}', [AfiliadoMovimientoController::class, 'show'])->name('show');
});

Route::prefix('alta-baja-afiliado-sistema')->name('alta-baja-afiliado-sistema.')->group(function () {

    Route::get('', [AltaBajaAfiliadoSistemaController::class, 'index'])->name('index');
    Route::post('store', [AltaBajaAfiliadoSistemaController::class, 'store'])->name('store');
});

Route::prefix('factura')->name('factura.')->group(function () {

    //Route::get('{factura_id}/hospital/ver', [FacturaHospitalController::class, 'showHospital'])->name('show-hospital');
});


Route::get('informe/reintegro/lista/{option}', [ReintegroController::class, 'reintegroView'])->name('reintegro.index');

Route::prefix('aviso-internacion')->name('aviso-internacion.')->group(function () {
    Route::get('lista', [AvisoInternacionController::class, 'list'])->name('list');
    Route::post('lista', [AvisoInternacionController::class, 'list'])->name('post-list');
    Route::get('{id}/show', [AvisoInternacionController::class, 'show'])->name('show');
});


Route::prefix('informe-sss')->name('informe-sss.')->group(function () {
    Route::prefix('delegacion')->name('delegacion.')->group(function () {
        Route::get('', [InformeSSSController::class, 'periodo'])->name('periodo');
    });
});


Route::prefix('afiliado/{afiliado_id}')->name('afiliado.')->group(function () {
    Route::prefix('formularios')->name('formularios.')->group(function () {
        Route::get('reintegro/crear', [FormularioReintegro::class, 'viewCreate'])->name('reintegro.create');
        Route::post('reintegro/almacenar', [FormularioReintegro::class, 'store'])->name('reintegro.store');
        Route::get('reintegro/ver-movimiento/{reintegro_movimiento_id}', [FormularioReintegro::class, 'viewShowMovimiento'])->name('reintegro.show-movimiento');
    });
});

Route::post('check-ticket-factura-reintegro', [HelperReintegro::class, 'checkTicketFacturaReintegro'])->name('reintegro.check-ticket-factura');


Route::prefix('afiliado')->name('afiliado.')->group(function () {

    Route::prefix('{afiliado_id}/formularios')->name('formularios.')->group(function () {
        Route::post('reintegro/resolver/{movimiento_id}', [FormularioReintegro::class, 'resolver'])->name('reintegro.resolver');
    });
});

Route::prefix('factura/{factura_id}')->name('factura.')->group(function () {
    Route::get('hospital/rechazar', [FacturaController::class, 'rejectHospital'])->name('reject-hospital');
    Route::get('hospital/aprobar', [FacturaController::class, 'approveHospital'])->name('approve-hospital');
    Route::get('crear-mail', [FacturaController::class, 'createMail'])->name('create-mail');
});

Route::prefix('aviso-internacion')->name('aviso-internacion.')->group(function () {
    Route::get('{id}/modificar', [AvisoInternacionController::class, 'edit'])->name('edit');
});


Route::prefix('factura')->name('factura.')->group(function () {
    Route::get('{factura_id}/hospital/modificar', [FacturaController::class, 'editHospital'])->name('edit-hospital');
    Route::get('crear-hospital', [FacturaController::class, 'createHospital'])->name('create-hospital');
    Route::post('store', [FacturaController::class, 'storeUpdateHospital'])->name('store-update-hospital');
});

Route::prefix('aviso-internacion')->name('aviso-internacion.')->group(function () {
    Route::get('crear', [AvisoInternacionController::class, 'create'])->name('create');
    Route::post('store', [AvisoInternacionController::class, 'storeUpdate'])->name('store-update');
});

Route::post('prestador-proveedor-store', [FacturaController::class, 'prestadorProveedorStore'])->name('prestador-proveedor-store');


Route::prefix('liquidacion')->name('liquidacion.')->group(function () {

    Route::prefix('reintegro')->name('reintegro.')->group(function () {

        Route::get('lista', [LiquidacionReintegroController::class, 'list'])->name('list');

        Route::prefix('{liquidacion_id}')->group(function () {
            Route::get('ver', [LiquidacionReintegroController::class, 'show'])->name('show');
            Route::get('reintegro/pdf', [LiquidacionReintegroController::class, 'pdf'])->name('reintegro-pdf');
        });
    });

    Route::prefix('factura-hospital')->name('factura-hospital.')->group(function () {

        Route::get('lista', [LiquidacionFacturaHospitalController::class, 'list'])->name('list');

        Route::prefix('{liquidacion_id}')->group(function () {
            Route::get('ver', [LiquidacionFacturaHospitalController::class, 'show'])->name('show');
            Route::get('pdf', [LiquidacionFacturaHospitalController::class, 'pdf'])->name('pdf');
        });
    });
});

Route::get('informe', [InformeController::class, 'indexGet'])->name('indexGet');
Route::post('informe', [InformeController::class, 'indexPost'])->name('indexPost');

Route::get('orden-pago/lista/{option}', [OrdenPagoController::class, 'ordenPagoView'])->name('orden-pago.index');


Route::prefix('factura')->name('factura.')->group(function () {
    Route::get('lista', [FacturaController::class, 'lista'])->name('get-lista');
    Route::post('lista', [FacturaController::class, 'lista'])->name('post-lista');
    Route::get('{factura_id}/hospital/pdf-items/tipo/{tipo}', [FacturaController::class, 'pdfItems'])->name('pdf-items');
});


Route::prefix('afiliado')->name('afiliado.')->group(function () {
    Route::post('{afiliado_id}/numero-expediente/modificar', [AfiliadoController::class, 'modificar'])->name('numero-expediente.modificar');
});

Route::prefix('contaduria')->name('contaduria.')->group(function () {

    Route::prefix('reintegro')->name('reintegro.')->group(function () {
        Route::get('reintegros-checked/{reintegro_id}', [ReintegroController::class, 'reintegroChecked'])->name('checked');
    });

    Route::prefix('orden-pago')->name('orden-pago.')->group(function () {
        Route::get('{orden_pago_id}', [OrdenPagoController::class, 'ordenPagoChecked'])->name('checked');
    });

    Route::prefix('liquidacion')->name('liquidacion.')->group(function () {
        Route::get('liquidacion-checked/{liquidacion_id}', [LiquidacionController::class, 'liquidacionChecked'])->name('checked');
    });

    Route::prefix('factura')->name('factura.')->group(function () {
        Route::get('factura/{id}/checked', [FacturaController::class, 'facturaChecked'])->name('checked');
    });
});



Route::prefix('orden-pago')->name('orden-pago.')->group(function () {

    Route::prefix('reintegros')->name('reintegros.')->group(function () {
        Route::get('{orden_pago_id}/ver', [OrdenPagoController::class, 'reintegrosVer'])->name('ver');
        Route::get('{orden_pago_id}/ver-detalle', [OrdenPagoController::class, 'reintegrosOrdenPagoPDF'])->name('pdf');
    });
});

Route::prefix('tesoreria')->name('tesoreria.')->group(function () {

    Route::prefix('liquidacion')->name('liquidacion.')->group(function () {

        Route::name('reintegro.')->group(function () {
            Route::get('reintegro/crear', [LiquidacionReintegroController::class, 'create'])->name('create');
            Route::get('{liquidacion_id}/anular/reintegro', [LiquidacionReintegroController::class, 'nulify'])->name('nulify');
            Route::get('{liquidacion_id}/finalizar/reintegro', [LiquidacionReintegroController::class, 'finish'])->name('finish');
            Route::get('{liquidacion_id}/crear-item/reintegro/{reintegro_id}/', [LiquidacionReintegroController::class, 'itemCreate'])->name('item-create');
        });
    });

    Route::prefix('liquidacion/factura-hospital')->name('liquidacion.factura-hospital.')->group(function () {

        Route::get('crear', [LiquidacionFacturaHospitalController::class, 'liquidacionCrear'])->name('crear');
        Route::get('{liquidacion_id}/anular', [LiquidacionFacturaHospitalController::class, 'liquidacionAnular'])->name('anular');
        Route::get('{liquidacion_id}/finalizar', [LiquidacionFacturaHospitalController::class, 'liquidacionFinalizar'])->name('finalizar');
        Route::get('{liquidacion_id}/factura/{factura_id}/crear', [LiquidacionFacturaHospitalController::class, 'liquidacionFacturaCrear'])->name('crear-item');
    });

    Route::prefix('comprobante-pago')->name('comprobante-pago.')->group(function () {

        Route::get('crear/liquidacion/{liquidacion_id}', [OrdenPagoController::class, 'viewCreate'])->name('crear');
        Route::post('guardar/liquidacion/{liquidacion_id}', [OrdenPagoController::class, 'guardar'])->name('guardar');
    });
});

// Level 90 -------------------------------------
Route::prefix('proceso')->name('proceso.')->group(function () {

    Route::get('/form-create/{idAfiliado}', [ProcesoController::class, 'formCreate'])->name('form.create');
    Route::get('/form-update-store/{idItem}', [ProcesoController::class, 'formUpdate'])->name('form.update-store');
    Route::post('/update-store', [ProcesoController::class, 'updateStore'])->name('update-store');
});

Route::prefix('afip')->name('afip.')->group(function () {

    Route::prefix('empresa-ddjj')->name('empresa-ddjj.')->group(function () {
        Route::get('archivos', [AfipEmpresaDDJJController::class, 'archivos'])->name('archivos');
        Route::post('importar', [AfipEmpresaDDJJController::class, 'importar'])->name('importar');
        Route::get('delete-file', [AfipEmpresaDDJJController::class, 'deleteFile'])->name('delete-file');
        Route::get('open-file', [AfipEmpresaDDJJController::class, 'openFile'])->name('open-file');

        Route::get('panel', [AfipEmpresaDDJJController::class, 'panel'])->name('panel');
        Route::get('/edit/{id}', [AfipEmpresaDDJJController::class, 'edit'])->name('edit');
        Route::get('/create', [AfipEmpresaDDJJController::class, 'create'])->name('create');
        Route::post('/update-store', [AfipEmpresaDDJJController::class, 'updateStore'])->name('update-store');
        Route::get('/delete/{id}', [AfipEmpresaDDJJController::class, 'destroy'])->name('delete');
        Route::get('/export', [AfipEmpresaDDJJController::class, 'exportXlsx'])->name('export');
    });
});
Route::prefix('osde')->name('osde.')->group(function () {

    Route::get('panel', [OsdeController::class, 'panel'])->name('panel');
    Route::get('archivo', [OsdeController::class, 'archivo'])->name('archivo');
    Route::post('importar', [OsdeController::class, 'importar'])->name('importar');
    Route::get('importar', [OsdeController::class, 'importarView'])->name('importar-view');
    Route::get('open-file/{path}', [OsdeController::class, 'openFile'])->name('open-file');
    Route::get('eliminar/{periodo}', [OsdeController::class, 'eliminar'])->name('eliminar');
    Route::get('editar/{periodo}', [OsdeController::class, 'editarView'])->name('editar-view');
    Route::post('editar', [OsdeController::class, 'editar'])->name('editar');
});

Route::prefix('aportes')->name('aportes.')->group(function () {

    Route::prefix('banco-nacion')->name('banco-nacion.')->group(function () {
        Route::get('panel', [AportesExportacionBancoNacionController::class, 'panel'])->name('panel');

        Route::get('transferencia-masiva-2', [AportesExportacionBancoNacionController::class, 'transferenciaMasiva2Panel'])->name('transferencia-masiva-2-panel');
        Route::post('transferencia-masiva-2/delete-all', [AportesExportacionBancoNacionController::class, 'transferenciaMasiva2Delete'])->name('transferencia-masiva-2-delete');
        Route::post('transferencia-masiva-2/{action}', [AportesExportacionBancoNacionController::class, 'transferenciaMasiva2Export'])->name('transferencia-masiva-2-export-save');

        Route::get('camatran-v5', [AportesExportacionBancoNacionController::class, 'camatranV5Panel'])->name('camatran-v5-panel');
        Route::post('camatran-v5/delete-all', [AportesExportacionBancoNacionController::class, 'camatranV5Delete'])->name('camatran-v5-delete');
        Route::post('camatran-v5/{action}', [AportesExportacionBancoNacionController::class, 'camatranV5Export'])->name('camatran-v5-export-save');

        Route::get('camacred', [AportesExportacionBancoNacionController::class, 'camacredPanel'])->name('camacred-panel');
        Route::post('camacred', [AportesExportacionBancoNacionController::class, 'camacredExport'])->name('camacred-export');

        Route::get('contactos', [AportesExportacionBancoNacionController::class, 'contactosPanel'])->name('contactos-panel');
        Route::post('contactos-update-insert', [AportesExportacionBancoNacionController::class, 'contactosUpdateInsert'])->name('contactos-update-insert');

        Route::get('delete-contact/{id}', [AportesExportacionBancoNacionController::class, 'deleteContact'])->name('delete-contact');
    });

    Route::prefix('no-afip')->name('no-afip.')->group(function () {
        Route::get('empresas', [AfipController::class, 'noAfipEmpresa'])->name('empresas');
        Route::get('panel', [AfipController::class, 'panelEmpresa'])->name('panel');
        Route::post('importacion-csv', [AfipController::class, 'importacionCsv'])->name('importacion-csv');
        Route::get('importacion', [AfipController::class, 'showInsertEmpresa'])->name('show-insert');
        Route::post('importacion', [AfipController::class, 'insertEmpresa'])->name('insert');
        Route::get('/create/{noAfip}', [EmpresaController::class, 'create'])->name('create-no-afip');
    });
});
Route::prefix('aportes')->name('aportes.')->group(function () {

    Route::prefix('nomenclatura')->name('nomenclatura.')->group(function () {

        Route::get('panel', [AportesNomenclaturaController::class, 'panel'])->name('panel');
        Route::post('update', [AportesNomenclaturaController::class, 'update'])->name('update');
    });

    Route::prefix('villa-mercedes')->name('villa-mercedes.')->group(function () {

        Route::get('archivos', [AportesVillaMercedesController::class, 'archivos'])->name('archivos');
        Route::post('importar', [AportesVillaMercedesController::class, 'importar'])->name('importar');
        Route::get('open-file', [AportesVillaMercedesController::class, 'openFile'])->name('open-file');
        Route::get('delete-file', [AportesVillaMercedesController::class, 'deleteFile'])->name('delete-file');
        Route::get('control', [AportesVillaMercedesController::class, 'control'])->name('control');
        Route::get('panel', [AportesVillaMercedesController::class, 'panel'])->name('panel');
    });

    Route::prefix('justo-daract')->name('justo-daract.')->group(function () {
        Route::get('archivos', [AportesJustoDaractController::class, 'archivos'])->name('archivos');
        Route::post('importar', [AportesJustoDaractController::class, 'importar'])->name('importar');
        Route::get('open-file', [AportesJustoDaractController::class, 'openFile'])->name('open-file');
        Route::get('delete-file', [AportesJustoDaractController::class, 'deleteFile'])->name('delete-file');
        Route::get('panel', [AportesJustoDaractController::class, 'panel'])->name('panel');
        Route::get('importacion', [AportesJustoDaractController::class, 'viewInsert'])->name('view-insert');
        Route::post('importacion', [AportesJustoDaractController::class, 'insert'])->name('insert');
        Route::get('control', [AportesJustoDaractController::class, 'control'])->name('control');
    });

    Route::prefix('osse')->name('osse.')->group(function () {

        Route::get('panel', [AportesOsseController::class, 'panel'])->name('panel');
        Route::get('archivos', [AportesOsseController::class, 'archivos'])->name('archivos');
        Route::post('importar', [AportesOsseController::class, 'importar'])->name('importar');
        Route::get('open-file', [AportesOsseController::class, 'openFile'])->name('open-file');
        Route::get('delete-file', [AportesOsseController::class, 'deleteFile'])->name('delete-file');
        Route::get('enlazar-afiliado', [AportesOsseController::class, 'matchAfiliado'])->name('enlazar-afiliado');
        Route::get('control', [AportesOsseController::class, 'control'])->name('control');
    });

    Route::prefix('rio4')->name('rio4.')->group(function () {

        Route::get('panel', [Rio4Controller::class, 'panel'])->name('panel');
        Route::post('importar', [Rio4Controller::class, 'importar'])->name('importar');
        Route::get('archivos', [Rio4Controller::class, 'archivos'])->name('archivos');
        Route::post('importar-emos', [Rio4Controller::class, 'importarEmos'])->name('importar-emos');
        Route::get('archivos-emos', [Rio4Controller::class, 'archivosEmos'])->name('archivos-emos');
        Route::get('open-file', [Rio4Controller::class, 'openFile'])->name('open-file');
        Route::get('delete-file', [Rio4Controller::class, 'deleteFile'])->name('delete-file');
        Route::get('delete-file-emos', [Rio4Controller::class, 'deleteFileEmos'])->name('delete-file-emos');
        Route::get('control', [Rio4Controller::class, 'control'])->name('control');
        Route::get('control-emos', [Rio4Controller::class, 'controlEmos'])->name('control-emos');
    });

    Route::prefix('osde')->name('osde.')->group(function () {
        Route::get('panel', [OsdeController::class, 'panel'])->name('panel');
        Route::get('archivo', [OsdeController::class, 'archivo'])->name('archivo');
        Route::post('importar', [OsdeController::class, 'importar'])->name('importar');
        Route::get('importar', [OsdeController::class, 'importarView'])->name('importar-view');
        Route::get('open-file/{path}', [OsdeController::class, 'openFile'])->name('open-file');
        Route::get('eliminar/{periodo}', [OsdeController::class, 'eliminar'])->name('eliminar');
        Route::get('editar/{periodo}', [OsdeController::class, 'editarView'])->name('editar-view');
        Route::post('editar', [OsdeController::class, 'editar'])->name('editar');
        Route::get('/control', [OsdeController::class, 'control'])->name('control');
    });
});

//Route::middleware(['auth', 'permission.level-s-3'])->group(function () {
Route::middleware(['auth'])->group(function () {

    Route::prefix('factura-hospital')->name('factura-hospital.')->group(function () {
        Route::get('home', function () {
            return view('App.FacturaHospital.home');
        })->name('home');
        Route::get('edit-factura/{id}', [FacturaHospitalController::class, 'editFactura'])->name('edit-factura');
        Route::get('create-factura', [FacturaHospitalController::class, 'createFactura'])->name('create-factura');
        Route::post('store-factura', [FacturaHospitalController::class, 'storeFactura'])->name('store-factura');
        Route::get('panel', [FacturaHospitalController::class, 'panel'])->name('panel-get');
        Route::post('panel-post', [FacturaHospitalController::class, 'panel'])->name('panel');
        Route::get('open-file', [FacturaHospitalController::class, 'openFile'])->name('open-file');
    });

    Route::prefix('hospital')->name('hospital.')->group(function () {

        Route::get('create', [HospitalController::class, 'hospitalCreate'])->name('create');
        Route::post('store-update', [HospitalController::class, 'storeUpdateHospital'])->name('store-update');
        Route::get('create-emisor', [HospitalController::class, 'createInstitucion'])->name('create-institucion');
        Route::get('listado-emisor', [HospitalController::class, 'listadoInstitucion'])->name('listado-institucion');
    });

    Route::prefix('institucion')->name('institucion.')->group(function () {

        Route::post('store-update', [HospitalController::class, 'storeUpdateInstitucion'])->name('store-update');
    });
});


Route::prefix('cuenta-corriente')->name('cuenta-corriente.')->group(function () {
    Route::get('create-document-get', [CuentaCorrienteController::class, 'createDocument'])->name('create-document-get');
    Route::post('create-document', [CuentaCorrienteController::class, 'createDocument'])->name('create-document');
    Route::get('panel', [CuentaCorrienteController::class, 'panel'])->name('panel');
    Route::get('create-factura', [CuentaCorrienteController::class, 'createFactura'])->name('create-factura');
    Route::get('create-orden-pago', [CuentaCorrienteController::class, 'createOrdenPago'])->name('create-orden-pago');
    Route::post('update-store-factura', [CuentaCorrienteController::class, 'updateStoreFactura'])->name('update-store-factura');
    Route::post('update-store-orden-pago', [CuentaCorrienteController::class, 'updateStoreOrdenPago'])->name('update-store-orden-pago');
    Route::get('delete', [CuentaCorrienteController::class, 'delete'])->name('delete');
});

Route::prefix('ingresos-especiales')->name('ingresos-especiales.')->group(function () {

    Route::get('archivos', [IngresosEspecialesController::class, 'archivos'])->name('archivos');
    Route::post('importar', [IngresosEspecialesController::class, 'importar'])->name('importar');
    Route::get('open-file', [IngresosEspecialesController::class, 'openFile'])->name('open-file');
    Route::get('panel', [IngresosEspecialesController::class, 'panel'])->name('panel');
    Route::get('delete-file', [IngresosEspecialesController::class, 'deleteFile'])->name('delete-file');
});

Route::prefix('afip')->name('afip.')->group(function () {

    Route::get('test', [HelperAfip::class, 'test'])->name('test');

    Route::prefix('impagos')->name('impagos.')->group(function () {

        Route::get('', [AfipController::class, 'impagos'])->name('index');
        Route::get('inspeccion/afiliado/{afiliadoId}/listado/{listado}', [AfipController::class, 'inspeccion'])->name('inspeccion');
    });


    Route::get('delete-file/{id}', [AfipController::class, 'deleteFile'])->name('delete-file');

    Route::prefix('manage-empresa')->name('manage-empresa.')->group(function () {
        Route::get('', [EmpresaController::class, 'index'])->name('index');
        Route::get('create', [EmpresaController::class, 'create'])->name('create');
        Route::get('edit', [EmpresaController::class, 'edit'])->name('edit');
        Route::post('store-update', [EmpresaController::class, 'storeOrUpdate'])->name('store-update');
        Route::post('create-conveion', [EmpresaController::class, 'createConvenio'])->name('create-convenio');
    });

    Route::get('restore-nominas', [HelperAfip::class, 'restoreNominas']);
    Route::get('open-file/{path}', [HelperAfip::class, 'openFile'])->name('open-file');
    Route::post('importar', [HelperAfip::class, 'importar'])->name('importar');

    Route::get('reporte', [AfipController::class, 'reportePanel'])->name('reporte.panel');
    Route::post('reporte/store-update-neto', [AfipController::class, 'reporteExtractoDiarioNetoSotreUpdate'])->name('reporte.store-update-neto');
    Route::get('liquidacion-pdf', [AfipController::class, 'liquidacionPdf'])->name('liquidacion-pdf');

    Route::get('cuil-pdf', [AfipController::class, 'cuilPdf'])->name('cuil.pdf');
    Route::get('cuit-pdf', [AfipController::class, 'cuitPdf'])->name('cuit.pdf');
    Route::get('excel', [AfipController::class, 'excel'])->name('excel');
    Route::get('excel-grupo', [AfipController::class, 'excel'])->name('excel-grupo');

    Route::prefix('ddjj-nominas')->name('ddjj-nominas.')->group(function () {
        Route::get('panel', [AfipController::class, 'ddjjNominasPanel'])->name('panel');
        Route::get('archivos', [AfipController::class, 'ddjjNominasArchivos'])->name('archivos');
        Route::post('importar', [HelperAfip::class, 'importar'])->name('importar');
    });
    Route::prefix('ddjj-padron')->name('ddjj-padron.')->group(function () {
        Route::get('panel', [AfipController::class, 'ddjjPadronPanel'])->name('panel');
        Route::get('panel-convenio', [AfipController::class, 'ddjjPadronPanelConvenio'])->name('panel-convenio');
        Route::get('archivos', [AfipController::class, 'ddjjPadronArchivos'])->name('archivos');
        Route::post('importar', [HelperAfip::class, 'importar'])->name('importar');
    });
    Route::prefix('transferencias-diarias')->name('transferencias-diarias.')->group(function () {
        Route::get('panel', [AfipController::class, 'transferenciasDiariasPanel'])->name('panel');
        Route::get('archivos', [AfipController::class, 'transferenciasDiariasArchivos'])->name('archivos');
        Route::post('importar', [HelperAfip::class, 'importar'])->name('importar');
    });
    Route::prefix('transferencias-externas')->name('transferencias-externas.')->group(function () {
        Route::get('panel', [AfipController::class, 'transferenciasExternasPanel'])->name('panel');
        Route::get('archivos', [AfipController::class, 'transferenciasExternasArchivos'])->name('archivos');
        Route::post('importar', [HelperAfip::class, 'importar'])->name('importar');
    });
    Route::prefix('extracto-diario')->name('extracto-diario.')->group(function () {
        Route::get('panel', [AfipController::class, 'extractoDiarioPanel'])->name('panel');
        Route::get('panel-detallado', [AfipController::class, 'extractoDiarioPanel2'])->name('panel-2');
        Route::post('panel-detallado-banco', [AfipController::class, 'extractoDiarioPanel2InsertUpdateBanco'])->name('panel-2-banco');
        Route::get('archivos', [AfipController::class, 'extractoDiarioArchivos'])->name('archivos');
        Route::post('importar', [AfipController::class, 'extractoDiarioImportar'])->name('importar');
        Route::get('codigo', [AfipController::class, 'extractoDiarioCodigoView'])->name('codigo');
        Route::post('codigo', [AfipController::class, 'extractoDiarioCodigoPost'])->name('codigo-post');
        Route::post('update', [AfipController::class, 'extractoDiarioUpdate'])->name('update');
        Route::get('panel-codigos', [AfipController::class, 'extractoDiarioAbm'])->name('abm');
    });
});


Route::prefix('mail')->name('mail.')->group(function () {

    Route::post('enviar', [MailController::class, 'send'])->name('send');
    Route::get('lista', [MailController::class, 'list'])->name('list');
});

Route::get('check-activo-afiliado-sistema/{afiliado_id}', [HelperAltaBajaAfiliado::class, 'checkActivoAfiliadoSistema'])->name('check-activo-afiliado-sistema');

Route::prefix('afiliado/{afiliado_id}')->name('afiliado.')->group(function () {

    Route::get('', [AfiliadoController::class, 'show'])->name('show');

    Route::get('historial', [AfiliadoController::class, 'historial'])->name('historial');

    Route::prefix('alta-baja-afiliado-sistema')->name('alta-baja-afiliado-sistema.')->group(function () {
        Route::get('panel/{tipo}', [AltaBajaAfiliadoSistemaController::class, 'panel'])->name('panel');
    });
    Route::prefix('alta-baja-afiliado-sss')->name('alta-baja-afiliado-sss.')->group(function () {
        Route::get('panel/{tipo}', [AltaBajaAfiliadoSSSController::class, 'panel'])->name('panel');
    });
    Route::prefix('alta-baja-afiliado-sss-recive')->name('alta-baja-afiliado-sss-recive.')->group(function () {
        Route::get('panel/{tipo}', [AltaBajaAfiliadoSSSReciveController::class, 'panel'])->name('panel');
    });
    Route::prefix('formularios')->name('formularios.')->group(function () {
        Route::get('reintegro/ver/{reintegro_id}', [FormularioReintegro::class, 'viewShow'])->name('reintegro.show');
    });

    Route::get('expediente/{orden}', [AfiliadoFilesController::class, 'afiliadoExpediente'])->name('expediente');
    Route::get('expediente/{orden}/{archivo}', [AfiliadoFilesController::class, 'afiliadoExpediente'])->name('expediente-archivo');

    Route::get('generate-pdf', [AfiliadoController::class, 'generatePDF'])->name('generate-pdf');

    Route::get('datos-complementarios', [DatosComplementariosController::class, 'index'])->name('datos-complementarios.index');
    Route::post('datos-complementarios/store', [DatosComplementariosController::class, 'store'])->name('datos-complementarios.store');
});

Route::prefix('consulta')->name('consulta.')->group(function () {
    Route::post('', [ConsultaController::class, 'store'])->name('store');
});

Route::get('search-afiliado-view', [AfiliadoController::class, 'afiliadoSearchView'])->name('afiliado.search-view');
Route::get('search-afiliado-result', [AfiliadoController::class, 'afiliadoSearchResult'])->name('afiliado.search-result');
Route::get('search/entidad/{search}', [Helper::class, 'searchEntidad'])->name('entidad.search');
Route::get('get/entidad-contacto/{entidad_id}', [Helper::class, 'getEntidadContacto'])->name('entidad-contacto.get');

Route::get('check-numero-expediente/{numero_expediente}', [Helper::class, 'checkRepeatedNumeroExpediente'])->name('check-numero-expediente');

Route::get('get-empresa', [HelperEmpresa::class, 'getEmpresa'])->name('get-empresa');
Route::get('get-afiliado', [HelperAfiliado::class, 'getAfiliado'])->name('get-afiliado');
Route::get('search-afiliado', [HelperAfiliado::class, 'searchAfiliado'])->name('search-afiliado');
Route::get('search-afiliado-empresa', [HelperAfiliado::class, 'searchAfiliadoEmpresa'])->name('search-afiliado-empresa');

Route::prefix('novedades')->name('novedades.')->group(function () {
    //Route::get('/afiliaciones',[NovedadesControllerL01020::class, 'afiliaciones'])->name('afiliaciones');
    //Route::get('/consultas',[NovedadesControllerL01020::class, 'consultas'])->name('consultas');
    Route::get('/test-email', [NovedadesController::class, 'testEmail'])->name('test-email');
    Route::get('/abm', [NovedadesController::class, 'indexAbm'])->name('get-index-abm');
    Route::get('/{sub_page}', [NovedadesController::class, 'index'])->name('get-index');
    Route::post('/{sub_page}', [NovedadesController::class, 'index'])->name('post-index');
    Route::get('/ok/{id}', [NovedadesController::class, 'novedadOk'])->name('ok');
    Route::get('/restore/{id}', [NovedadesController::class, 'novedadUp'])->name('up');
});

Route::get('/search-afiliado-discapacidad', [Helper::class, 'searchAfiliadoDiscapacitado'])->name('search-afiliado-discapacidad');


Route::prefix('sistema')->name('sistema.')->group(function () {
    Route::get('hash/{aux}', [SistemaController::class, 'hash'])->name('hash');
    Route::get('download/{folderPath}', [SistemaController::class, 'downloadFolderZip'])->name('download');
    Route::get('test', [SistemaController::class, 'test'])->name('test');
    //Route::get('baja-adherentes',[SistemaController::class, 'bajaAdherente'])->name('hash');
});

Route::prefix('afiliado-seguimiento')->name('afiliado-seguimiento.')->group(function () {
    Route::post('/update-store', [AfiliadoSeguimientoController::class, 'updateStore'])->name('update-store');
});


Route::middleware(['auth'])->prefix('empresa-acta')->name('empresa-acta.')->group(function () {
    Route::get('/nueva-acta', [EmpresaActaController::class, 'nuevaActa'])->name('nueva-acta');
    //Route::post('/nueva-acta', [EmpresaActaController::class, 'nuevaActa'])->name('nueva-acta');
});


// Level - Public-------------------------------------

Route::get('test', [SistemaController::class, 'test'])->name('test');

/*
Route::get('/documento/{img}', function ($img) {
    $image = \Intervention\Image\ImageManagerStatic::make(storage_path('app\documentos\\'.$img));
    return Response::make($image->encode('jpg'), 200, ['Content-Type' => 'image/jpeg']);
})->name('show-documento');
*/

Route::prefix('public')->name('public.')->group(function () {

    Route::get('check-documento', [Helper::class, 'checkDocumento'])->name('helper.check-documento');
    Route::get('factura/{token}', [FacturaController::class, 'showHospital'])->name('factura-show');
});

Route::prefix('open-file')->name('open-file.')->group(function () {

    Route::get('documentos/{path}', [OpenFileController::class, 'index'])->name('index');
    Route::get('documentos', [OpenFileController::class, 'index2'])->name('index-2');
    Route::get('importSSS/{path}', [OpenFileController::class, 'index'])->name('sss-index');
});

Route::prefix('scis')->name('scis.')->group(function () {
    Route::get('/panel', [ScisController::class, 'panel'] )->name('panel');

    Route::get('/divergencias-scis', [ScisController::class, 'divergenciasScis'] )->name('divergencias-scis');
    Route::get('/divergencias-scis-general', [ScisController::class, 'divergenciasScisGeneral'] )->name('divergencias-scis-general');

    Route::get('/afiliados', [ScisController::class, 'afiliados'] )->name('afiliados');
    Route::get('/descargar-archivo-scis', [ScisController::class, 'descargarArchivoScis'] )->name('descargar-archivo-scis');

    Route::get('/panel-general', [ScisController::class, 'panelGeneral'] )->name('panel-general');
    Route::post('/importar-scis-desregulados', [ScisController::class, 'importarScisDesregulados'] )->name('importar-scis-desregulados');
    Route::post('/importar-scis-encuadre', [ScisController::class, 'importarScisEncuadre'] )->name('importar-scis-encuadre');

    Route::post('/importar-numero-scis', [ScisController::class, 'importarNumeroScis'] )->name('importar-numero-scis');
});

// -------------------------------------
Route::middleware(['auth'])->get('/dashboard', function () {
    if (Auth::user()->email == 'mesaentrada') {
        //return redirect()->route('cuenta-corriente.panel');
        return view('App.FacturaHospital.home');
    } else {
        return redirect(route('novedades.get-index', ['sub_page' => 'recibidas']));
    }
})->name('dashboard');

// routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::get(
        '/delegacion-localidad',
        [PadronController::class, 'delegacionLocalidadView']
    )->name('delegacion.localidad.view');

    Route::post(
        '/delegacion-localidad/asignar',
        [PadronController::class, 'delegacionLocalidadAsignar']
    )->name('delegacion.localidad.asignar');
});

