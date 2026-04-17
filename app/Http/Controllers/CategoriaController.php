<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest; 
use App\Http\Requests\UpdateCategoriaRequest; 
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        return response()->json($categorias, 200);
    }

    public function store(StoreCategoriaRequest $request) 
    {
        $categoria = Categoria::create($request->validated()); 
        return response()->json($categoria, 201);
    }

    public function show(Categoria $categoria)
    {
        return response()->json($categoria, 200);
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated()); 
        return response()->json($categoria, 200);
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return response()->json(null, 204);
    }

    public function activasConEventos()
    {
        // Filtramos por estado = true y cargamos la relación 'events'
        $categorias = Categoria::where('estado', true)->with('events')->get();
        
        return response()->json($categorias, 200);
    }
    
}