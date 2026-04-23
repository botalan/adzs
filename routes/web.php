<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;
use App\Models\Car;

Route::get('/display-car', function () {

    $car = Car::create('BMW', 'M5', 2022, 'Melna');

    echo "
        <h1>Auto informācija</h1>
        <ul>
            <li><strong>Marka:</strong> {$car->brand}</li>
            <li><strong>Modelis:</strong> {$car->model}</li>
            <li><strong>Gads:</strong> {$car->year}</li>
            <li><strong>Krāsa:</strong> {$car->color}</li>
        </ul>
    ";
});


Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/new', function () {
    $colors = ['red', 'blue', 'green', 'yellow'];
    echo ("<h1>Colors:</h1>");
    foreach($colors as $color){
    echo ("<h2>$color</h2> ");
    }
});

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{post}/destroy', [PostController::class, 'destroy'])->name('posts.destroy');
Route::get('/posts/{post}/show', [PostController::class, 'show'])->name('posts.show');
Route::put('/posts/{post}/status', [PostController::class, "status"])->name('posts.status');

Route::get('/contact/create', [ContactController::class, 'create'])->name('contact.create');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

