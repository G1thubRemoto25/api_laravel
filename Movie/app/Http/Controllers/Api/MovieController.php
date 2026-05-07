<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // LISTAR TODAS LAS PELÍCULAS
    public function index()
    {
        $movies = Movie::all();
        return response()->json($movies);
    }

    // GUARDAR NUEVA PELÍCULA
       public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'genre' => 'required|string',
            'year' => 'nullable|integer'
        ]);

        $movie = Movie::create($request->all());

        return response()->json([
            'message' => 'Película creada correctamente',
            'data' => $movie
        ], 201);
    }

    // MOSTRAR UNA PELÍCULA
   public function show($id)
{
    $movie = Movie::with(['reviews.user:id,name'])->findOrFail($id);

    $average = round($movie->reviews->avg('rating'), 1);

   return response()->json([
    'id' => $movie->id,
    'title' => $movie->title,
    'description' => $movie->description,
    'genre' => $movie->genre,
    'year' => $movie->year,
    'average_rating' => $average,
    'reviews' => $movie->reviews->map(function ($review) {
        return [
            'comment' => $review->comment,
            'rating' => $review->rating,
            'user' => [
                'name' => $review->user->name
            ]
        ];
    })
]);
}
    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        $movie->update($request->all());
        return response()->json($movie);
    }

    // ELIMINAR
    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();
        return response()->json(['message' => 'Película eliminada']);
    }
}