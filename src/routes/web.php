<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
//このコードが何を表現しているのかは、何となくわかる。しかし、この phpが何を担うディレクトリなのかが分かっていないので、何を記述すれば良いのか分からなかった。//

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [ContactController::class, 'index']);

Route::post('/contacts/confirm', [ContactController::class, 'confirm']);

Route::post('/contacts', [ContactController::class, 'store']);

//このコードについては、何をしているのかも分からなかった。要復習//

//storeのルートコードは、見ないで書くことができた。しかし、上記を参考にしただけになった。//

