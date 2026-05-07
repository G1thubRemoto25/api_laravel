<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
   public function store(Request $request)
{
    $favorite = Favorite::create([
        'user_id' => auth()->id(),
        'movie_id' => $request->movie_id
    ]);

    return response()->json([
        'message' => 'Agregado a favoritos',
        'data' => $favorite
    ]);
}

    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
            ->with('movie')
            ->get();

        return response()->json($favorites);
    }

    public function destroy($id)
    {
        // Verificar que el ID sea numérico
        if (!is_numeric($id)) {
            return response()->json([
                'message' => 'ID de favorito inválido',
                'received_id' => $id
            ], 400);
        }

        $favorite = Favorite::find($id);

        if (!$favorite) {
            // Soporta también eliminar por movie_id cuando el frontend pasa el ID de la película
            $favorite = Favorite::where('movie_id', $id)
                ->where('user_id', auth()->id())
                ->first();
        }

        if (!$favorite) {
            // Log para debugging
           
            return response()->json([
                'message' => 'Favorito no encontrado',
                'debug_info' => [
                    'requested_id' => $id,
                    'total_favorites' => Favorite::count(),
                    'user_id' => auth()->id()
                ]
            ], 404);
        }

        if ($favorite->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'No autorizado para eliminar este favorito'
            ], 403);
        }

        $favorite->delete();

        return response()->json([
            'message' => 'Favorito eliminado exitosamente'
        ], 200);
    }
}