<?php

use App\Http\Controllers\avisosController;
use App\Http\Controllers\cefireController;
use App\Http\Controllers\centresController;
use App\Http\Controllers\compensaController;
use App\Http\Controllers\ControlController;
use App\Http\Controllers\cursController;
use App\Http\Controllers\DeutesmesController;
use App\Http\Controllers\guardiaController;
use App\Http\Controllers\IncidenciesController;
use App\Http\Controllers\lectura_rfidController;
use App\Http\Controllers\notificacionsController;
use App\Http\Controllers\permisController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VacancesOficialsController;
use App\Http\Controllers\visitaController;
use App\Models\control;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Comprovem si el registre està habilitat per a mostrar-se o no, comprovem
| també si la taula existeix ja que quan corres l'artisan per primera vegada
| llig el web.php i dona un error si control no existeix.
|
*/

try {
    if (Schema::hasTable('control') && control::where('registra', '=', 1)->exists()) {
        Auth::routes();
    } else {
        Auth::routes(['register' => false]);
    }
} catch (\Throwable $e) {
    Auth::routes(['register' => false]);
}

Route::get('/', function () {
    return view('welcome');
})->name('entrada');

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');

    return 'Cache is cleared';
});

Route::view('/consultacentres', 'centres')->name('centresconsulta');

Route::get('/home', [UserController::class, 'home'])->name('casa')->middleware('auth');

Route::get('/logat', [UserController::class, 'logat'])->middleware('auth');
Route::get('/logat_id', [UserController::class, 'logat_id'])->middleware('auth');

Route::get('/user_cefire/{num}/{any}/{mes}', [UserController::class, 'get_cefire'])->middleware('auth');
Route::get('/user_compensa/{num}/{any}/{mes}', [UserController::class, 'get_compensa'])->middleware('auth');
Route::get('/user_curs/{num}/{any}/{mes}', [UserController::class, 'get_curs'])->middleware('auth');
Route::get('/user_guardia/{num}/{any}/{mes}', [UserController::class, 'get_guardia'])->middleware('auth');
Route::get('/user_permis/{num}/{any}/{mes}', [UserController::class, 'get_permis'])->middleware('auth');
Route::get('/user_visita/{num}/{any}/{mes}', [UserController::class, 'get_visita'])->middleware('auth');
Route::get('/user_all/{de}/{fins}', [UserController::class, 'get_all'])->middleware('auth');
Route::get('/user_get', [UserController::class, 'get_user'])->middleware('auth');
Route::post('/get_usuaris_ldap', [UserController::class, 'get_usuaris_ldap'])->middleware('auth');
Route::get('/user_statistics', [UserController::class, 'get_statistics'])->middleware('auth');
Route::get('/ultims_dies_estadistica', [cefireController::class, 'ultims_dies_estadistica'])->middleware('auth');

Route::prefix('complet')->group(function () {
    Route::get('/cefire/{any}/{mes}', [cefireController::class, 'get_data_index'])->middleware('auth');
    Route::get('/compensa/{any}/{mes}', [compensaController::class, 'get_data_index'])->middleware('auth');
    Route::get('/curs/{any}/{mes}', [cursController::class, 'get_data_index'])->middleware('auth');
    Route::get('/guardia/{any}/{mes}', [guardiaController::class, 'get_data_index'])->middleware('auth');
    Route::get('/permis/{any}/{mes}', [permisController::class, 'get_data_index'])->middleware('auth');
    Route::get('/visita/{any}/{mes}', [visitaController::class, 'get_data_index'])->middleware('auth');
    Route::get('/incidencies/{any}/{mes}', [IncidenciesController::class, 'get_data_index'])->middleware('auth');
});

Route::get('/dia_cefire/{dia}/{mati}', [UserController::class, 'dia_cefire'])->name('dia_cefire')->middleware('auth');
Route::get('/dia_compensa/{dia}/{mati}', [UserController::class, 'dia_compensa'])->name('dia_compensa')->middleware('auth');
Route::get('/dia_curs/{dia}/{mati}', [UserController::class, 'dia_curs'])->name('dia_curs')->middleware('auth');
Route::get('/dia_visita/{dia}/{mati}', [UserController::class, 'dia_visita'])->name('dia_vista')->middleware('auth');
Route::get('/dia_guardia/{dia}/{mati}', [UserController::class, 'dia_guardia'])->name('dia_guardia')->middleware('auth');
Route::get('/dia_permis/{dia}/{mati}', [UserController::class, 'dia_permis'])->name('dia_permis')->middleware('auth');
Route::get('/dia_incidencies/{dia}/{mati}', [UserController::class, 'dia_incidencies'])->name('dia_incidencies')->middleware('auth');
Route::get('/dia_tot/{dia}/{mati}', [UserController::class, 'dia_tot'])->name('dia_tot')->middleware('auth');
Route::get('/dia_mes/{any}/{mes}', [UserController::class, 'dia_mes'])->name('dia_mes')->middleware('auth');
Route::get('/guardia/totes/{mes}/{any}', [guardiaController::class, 'get_data_index2'])->name('guardia_totes')->middleware('auth');
Route::get('/guardia/totes_les_guardies', [guardiaController::class, 'get_numero_de_guardies'])->name('guardia_totals')->middleware('auth');
Route::get('/tots_els_dies_mes/{any}/{mes}', [UserController::class, 'tots_els_dies_mes'])->name('tots_els_dies_mes')->middleware('can:esAdmin');
Route::get('/guardia/entre_setmana/{mes}/{any}', [guardiaController::class, 'entre_setmana'])->name('guardia_entresetmana')->middleware('auth');
Route::get('/guardia/vesprades/{mes}/{any}', [guardiaController::class, 'vesprades'])->name('guardia_vesprades')->middleware('auth');
Route::get('/guardia/divendres/{mes}/{any}', [guardiaController::class, 'divendres'])->name('guardia_divendres')->middleware('auth');

Route::get('/contar/{desde}/{fins}', [cefireController::class, 'contar_cefires'])->name('guardia_totes_conta')->middleware('auth');

Route::get('/contar_tot/{desde}/{fins}', [UserController::class, 'contar'])->name('contar_tot')->middleware('auth');

Route::post('guardia/insert', [guardiaController::class, 'put_guardia_id'])->name('put_guardia_id')->middleware('auth');

Route::post('upload_permis', [permisController::class, 'upload'])->middleware('auth');
Route::post('download_permis', [permisController::class, 'download'])->middleware('auth');
Route::post('permis_desde', [permisController::class, 'permis_desde'])->middleware('can:esAdmin');
Route::post('permis_sense_arxiu', [permisController::class, 'permis_sense_arxiu'])->middleware('can:esAdmin');
Route::post('permisllarg', [permisController::class, 'permisllarg'])->middleware('auth');

Route::post('compensacions_no_validades', [compensaController::class, 'compensacionsnovalidades'])->middleware('can:esAdmin');
Route::post('validacompensacio', [compensaController::class, 'validacompensacio'])->middleware('can:esAdmin');
Route::post('solapaments', [UserController::class, 'detecta_solapaments'])->middleware('can:esAdmin');
Route::post('solapaments_tots', [UserController::class, 'detecta_solapaments_tots'])->middleware('can:esAdmin');
Route::post('borra_borsa_hores', [UserController::class, 'borra_borsa_hores'])->middleware('can:esAdmin');

Route::post('cefire_fitxa_oblit', [cefireController::class, 'cefire_fitxa_oblit'])->middleware('can:esAdmin');
Route::get('/usuaris_oblit_fitxatge', [cefireController::class, 'usuaris_oblit_fitxatge'])->name('usuaris_oblit_fitxatge')->middleware('can:esAdmin');

Route::post('afegix_minuts_admin', [DeutesmesController::class, 'afegix_minuts_admin'])->middleware('can:esAdmin');

Route::get('dia_setmana', [avisosController::class, 'avis_dia_setmana'])->middleware('auth');

Route::post('/avisdiasetmana', [UserController::class, 'avisdiasetmana'])->middleware('auth');

Route::resource('control', ControlController::class)->middleware('can:esAdmin');

Route::resource('centres', centresController::class);

Route::group(['middleware' => 'auth'], function () {
    Route::resources([
        'cefire' => cefireController::class,
        'compensa' => compensaController::class,
        'curs' => cursController::class,
        'guardia' => guardiaController::class,
        'lectura_rfid' => lectura_rfidController::class,
        'notificacions' => notificacionsController::class,
        'permis' => permisController::class,
        'user' => UserController::class,
        'visita' => visitaController::class,
        'avisos' => avisosController::class,
        'incidencies' => IncidenciesController::class,
        'vacancesoficials' => VacancesOficialsController::class,
    ]);
});
