
<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('produto.index');
   /*  return route('produto.index'); */
});


Route::resource('/produto', ProdutoController::class);
