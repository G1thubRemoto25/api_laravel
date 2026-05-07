<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\MovieList;
use Illuminate\Http\Request;

class MovieListController extends Controller
{
    public function index()
    {
        $lists = MovieList::where('user_id', auth()->id())
            ->with('movies')
            ->get();

        return response()->json($lists);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $list = MovieList::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'Lista creada correctamente',
            'data' => $list
        ], 201);
    }

    public function show($id)
    {
        $list = MovieList::where('id', $id)
            ->where('user_id', auth()->id())
            ->with('movies')
            ->firstOrFail();

        return response()->json($list);
    }

    public function update(Request $request, $id)
    {
        $list = MovieList::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $list->update($request->only(['name', 'description']));

        return response()->json([
            'message' => 'Lista actualizada correctamente',
            'data' => $list
        ]);
    }

    public function destroy($id)
    {
        $list = MovieList::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $list->movies()->detach();
        $list->delete();

        return response()->json([
            'message' => 'Lista eliminada correctamente'
        ]);
    }

    public function addMovie(Request $request, $id)
    {
        $request->validate([
            'movie_id' => 'required|integer|exists:movies,id'
        ]);

        $list = MovieList::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $movie = Movie::findOrFail($request->movie_id);
        $list->movies()->syncWithoutDetaching([$movie->id]);

        return response()->json([
            'message' => 'Película agregada a la lista',
            'data' => $list->load('movies')
        ]);
    }

    public function removeMovie($id, $movieId)
    {
        $list = MovieList::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $list->movies()->detach($movieId);

        return response()->json([
            'message' => 'Película eliminada de la lista',
            'data' => $list->load('movies')
        ]);
    }
}
