<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Image;

class ArticleController extends Controller
{
    // Listar artículos
    public function index()
    {
        return Article::with('images', 'user')->get();
    }

    // Crear artículo
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'sometimes|boolean',
            'images.*' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Crear artículo y asociar usuario logueado
        $article = new Article($request->only(['name', 'description', 'price', 'status']));
        $article->user()->associate(auth()->user());
        $article->save();

        // Guardar imágenes si vienen
        if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
        $path = $file->store('articles', 'public');
        $article->images()->create([
            'url' => $path, // <-- aquí debes pasar la columna url
        ]);
    }
}


        return response()->json([
            'message' => 'Artículo creado correctamente',
            'article' => $article->load('images', 'user'),
        ], 201);
    }

    // Mostrar un artículo
    public function show(Article $article)
    {
        return $article->load('images', 'user');
    }

    // Actualizar artículo
   
    public function update(Request $request, Article $article)
{
    // Solo permitir que el dueño actualice
    if ($article->user_id !== auth()->id()) {
        return response()->json(['message' => 'No autorizado'], 403);
    }

    // Validación de campos
    $request->validate([
        'name' => 'sometimes|string|max:255',
        'description' => 'nullable|string',
        'price' => 'sometimes|numeric',
        'status' => 'sometimes|boolean',
        'images.*' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Obtener datos del request
    $data = $request->only(['name', 'description', 'price', 'status']);

    // Convertir tipos para que Laravel detecte cambios
    if (isset($data['price'])) $data['price'] = (float) $data['price'];
    if (isset($data['status'])) $data['status'] = (bool) $data['status'];

    // Asignar y guardar los cambios forzando el update en DB
    $article->fill($data);
    $article->save(); // fuerza guardar aunque los valores sean iguales
    $article->refresh(); // recarga datos desde la DB

    // Guardar nuevas imágenes si vienen
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store('articles', 'public');
            $article->images()->create(['url' => $path]);
        }
    }

    // Responder con el artículo actualizado
    return response()->json([
        'message' => 'Artículo actualizado correctamente',
        'article' => $article->load('images', 'user')
    ], 200);
}


// En App/Http/Controllers/Api/ArticleController.php

public function destroy(Article $article)
{
    // Verificar dueño
    if ($article->user_id !== auth()->id()) {
        return response()->json([
            'success' => false,
            'message' => 'No autorizado: no eres el dueño del artículo'
        ], 403);
    }

    // Desactivar artículo
    $article->status = false;
    $article->save();

    return response()->json([
        'success' => true,
        'message' => 'Artículo Eliminado correctamente',
        'article' => $article->fresh()
    ], 200);
}


public function deactivate(Article $article)
{
    // Verificar dueño
    if ($article->user_id !== auth()->id()) {
        return response()->json([
            'success' => false,
            'message' => 'No autorizado: no eres el dueño del artículo'
        ], 403);
    }

    $article->status = false;
    $article->save();

    return response()->json([
        'success' => true,
        'message' => 'Artículo desactivado correctamente',
        'article' => $article->fresh()
    ], 200);
}




   

public function activate(Article $article)
{
    $this->authorize('restore', $article); // Usa la policy
    
    $article->status = true;
    $article->save();
    
    return response()->json([
        'message' => 'Artículo reactivado correctamente',
        'article' => $article->fresh()
    ], 200);
}



}





