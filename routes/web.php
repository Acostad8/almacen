<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\OrdenCompraController;
use App\Http\Controllers\HomeController;





route::get('/', function() {
    return view('welcome');
})->name('welcome');

Auth::routes();

Route::middleware(['auth'])->group(function () {

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//-----------------CATEGORIAS-------------------------------------------
Route::resource('categorias', CategoriaController::class); 
Route::get('cambioestadocategoria', [CategoriaController::class, 'cambioestadocategoria'])->name('cambioestadocategoria');

//----------------PRODUCTOS-------------------------------------------
Route::resource('productos', ProductoController::class); 
Route::get('/cambioestadoproducto', [ProductoController::class, 'cambioestadoproducto'])->name('cambioestadoproducto');

//----------------PROVEEDOR-------------------------------------------
Route::resource('proveedores', ProveedorController::class);
Route::get('/cambioestadoproveedor', [ProveedorController::class, 'cambioestadoproveedor'])->name('cambioestadoproveedor');

//----------------CLIENTES-------------------------------------------
Route::resource('clientes', ClienteController::class);
Route::get('/cambioestadocliente', [ClienteController::class, 'cambioestadocliente'])->name('cambioestadocliente');

//----------------EMPLEADOS-------------------------------------------
Route::resource('empleados', EmpleadoController::class); 

Route::resource('facturas', FacturaController::class); 

Route::resource('pagos', PagoController::class);

Route::resource('metodopagos', MetodoPagoController::class);  
Route::resource('ordencompras', OrdenCompraController::class); 



});

//::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*route::get('/welcome', function() {
    return view('welcome');
})->name('welcome');*/

/*Route::get('/', function () {
return view('welcome');
}); */

/*Route::get('/about', function () {
return 'Acerca de nosotros';
}); */
/*Route::get('/user/{id}', function ($id) {
return 'ID de usuario: ' . $id;
}); */
/*Route::get('/contacto', function () {
return 'Página de contacto';
})->name('contacto');*/
/*Route::get('/user/{id}', function ($id) {
 return 'ID de usuario: ' . $id;
})->where('id', '[0-9]{3}');*/

/*Route::prefix('admin')->group(function () {
Route::get('/', function () {
return 'Panel de administración';
});
Route::get('/users', function () {
return 'Lista de usuarios';
});
}); */

