<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\VenueController;
use App\Models\Event;
use App\Models\Categoria;
use App\Models\Venue;
use Illuminate\Http\Request;



Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

Route::get('/venues-web', function () {
    return Inertia::render('Venues/Index', [
        'venues' => Venue::orderBy('id_venue', 'asc')->get()
    ]);
})->name('venues-web.index');


Route::get('/venues-web/crear', function () {
    return Inertia::render('Venues/Create');
})->name('venues-web.create');


Route::post('/venues-web', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'venue_name' => 'required|string|max:255',
        'venue_address' => 'required|string|max:255',
        'venue_max_capacity' => 'required|integer|min:1',
    ]);
    Venue::create($validated);
    return redirect()->route('venues-web.index');
})->name('venues-web.store');


Route::get('/venues-web/{venue}/editar', function (Venue $venue) {
    return Inertia::render('Venues/Edit', [
        'venue' => $venue
    ]);
})->name('venues-web.edit');


Route::put('/venues-web/{venue}', function (Illuminate\Http\Request $request, Venue $venue) {
    $validated = $request->validate([
        'venue_name' => 'required|string|max:255',
        'venue_address' => 'required|string|max:255',
        'venue_max_capacity' => 'required|integer|min:1',
    ]);
    $venue->update($validated);
    return redirect()->route('venues-web.index');
})->name('venues-web.update');


Route::delete('/venues-web/{venue}', function (Venue $venue) {
    $venue->delete();
    return redirect()->route('venues-web.index');
})->name('venues-web.destroy');


Route::get('/eventos', function () {
    // Obtenemos los eventos con sus relaciones
    $eventos = Event::with(['categoria', 'venue'])->latest()->get();
    
    // Renderizamos el componente Vue y le pasamos los datos
    return Inertia::render('Events/Index', [
        'eventos' => $eventos
    ]);
})->name('eventos.index');

Route::get('/eventos/crear', function () {
    return Inertia::render('Events/Create', [
        'categorias' => Categoria::all(),
        'sedes' => Venue::all()
    ]);
})->name('eventos.create');

Route::post('/eventos', function (Request $request) {
    $validated = $request->validate([
        'event_name' => 'required|string|max:255',
        'event_date' => 'required|date',
        'event_max_capacity' => 'required|integer|min:2',
        'event_speaker_name' => 'required|string|max:255',
        'categoria_id' => 'required|exists:categorias,id',
        'fk_venue_event' => 'required|exists:venues,id_venue',
        'codigo_barras' => 'required|string',
        'event_is_virtual' => 'boolean'
    ]);

    $validated['event_is_virtual'] = $request->event_is_virtual ?? false;

    Event::create($validated);

    return redirect()->route('eventos.index');
})->name('eventos.store');


Route::get('/eventos/{event}/editar', function (Event $event) {
    return Inertia::render('Events/Edit', [
        'evento' => $event, // Pasamos el evento a editar
        'categorias' => Categoria::all(),
        'sedes' => Venue::all()
    ]);
})->name('eventos.edit');

Route::put('/eventos/{event}', function (Request $request, Event $event) {
    $validated = $request->validate([
        'event_name' => 'required|string|max:255',
        'event_date' => 'required|date',
        'event_max_capacity' => 'required|integer|min:2',
        'event_speaker_name' => 'required|string|max:255',
        'categoria_id' => 'required|exists:categorias,id',
        'fk_venue_event' => 'required|exists:venues,id_venue',
        'codigo_barras' => 'required|string',
        'event_is_virtual' => 'boolean'
    ]);

    $validated['event_is_virtual'] = $request->event_is_virtual ?? false;

    $event->update($validated);

    return redirect()->route('eventos.index');
})->name('eventos.update');

Route::delete('/eventos/{event}', function (Event $event) {
    $event->delete();
    return redirect()->route('eventos.index');
})->name('eventos.destroy');


Route::get('/categorias-web', function () {
    return Inertia::render('Categorias/Index', [
        'categorias' => Categoria::orderBy('prioridad', 'asc')->get()
    ]);
})->name('categorias-web.index');

Route::delete('/categorias-web/{categoria}', function (Categoria $categoria) {
    $categoria->delete();
    return redirect()->route('categorias-web.index');
})->name('categorias-web.destroy');

Route::get('/categorias-web/crear', function () {
    return Inertia::render('Categorias/Create');
})->name('categorias-web.create');

Route::post('/categorias-web', function (Request $request) {
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'prioridad' => 'required|integer',
        'estado' => 'boolean'
    ]);
    $validated['estado'] = $request->estado ?? false;
    
    Categoria::create($validated);
    return redirect()->route('categorias-web.index');
})->name('categorias-web.store');

Route::get('/categorias-web/{categoria}/editar', function (Categoria $categoria) {
    return Inertia::render('Categorias/Edit', [
        'categoria' => $categoria
    ]);
})->name('categorias-web.edit');

Route::put('/categorias-web/{categoria}', function (Request $request, Categoria $categoria) {
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'prioridad' => 'required|integer',
        'estado' => 'boolean'
    ]);
    $validated['estado'] = $request->estado ?? false;
    
    $categoria->update($validated);
    return redirect()->route('categorias-web.index');
})->name('categorias-web.update');