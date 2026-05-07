<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // guardar reseña
    public function store(Request $request)
    {
        // Validar entrada
        $request->validate([
            'movie_id' => 'required|integer|exists:movies,id',
            'comment' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5'
        ], [
            'movie_id.required' => 'El ID de la película es obligatorio',
            'movie_id.exists' => 'La película no existe',
            'comment.required' => 'El comentario es obligatorio',
            'comment.min' => 'El comentario debe tener al menos 10 caracteres',
            'comment.max' => 'El comentario no puede exceder 1000 caracteres',
            'rating.required' => 'La calificación es obligatoria',
            'rating.min' => 'La calificación debe ser entre 1 y 5',
            'rating.max' => 'La calificación debe ser entre 1 y 5'
        ]);

        // Verificar si ya existe una reseña del mismo usuario para la misma película
        $existingReview = Review::where('user_id', auth()->id())
            ->where('movie_id', $request->movie_id)
            ->first();

        if ($existingReview) {
            return response()->json([
                'message' => 'Ya has hecho una reseña de esta película',
                'existing_review' => $existingReview
            ], 409);
        }

        $review = Review::create([
            'user_id' => auth()->id(),
            'movie_id' => $request->movie_id,
            'comment' => $request->comment,
            'rating' => $request->rating
        ]);

        return response()->json([
            'message' => 'Reseña creada correctamente',
            'data' => $review->load('user')
        ], 201);
    }

    // ver todas las reseñas públicas
    public function index()
    {
        return Review::with('user')->orderBy('created_at', 'desc')->get();
    }

    // ver solo mis reseñas
    public function myReviews()
    {
        $reviews = Review::where('user_id', auth()->id())
            ->with('movie')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($reviews);
    }

    // eliminar mi reseña
    public function destroy($id)
    {
        $review = Review::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->delete();

        return response()->json([
            'message' => 'Reseña eliminada correctamente'
        ]);
    }
}