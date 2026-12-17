<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // LISTAR TODOS LOS LIBROS
    public function index()
    {
        $books = Book::all();

        return response()->json($books, 200);
    }

    // MOSTRAR UN LIBRO
    public function show(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Libro no encontrado'
            ], 404);
        }

        return response()->json($book, 200);
    }

    // CREAR UN LIBRO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'genre' => 'required|string|max:255'
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'Libro creado correctamente',
            'book' => $book
        ], 201);
    }

    // ACTUALIZAR UN LIBRO
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Libro no encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'genre' => 'sometimes|required|string|max:255'
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Libro actualizado correctamente',
            'book' => $book
        ], 200);
    }

    // ELIMINAR UN LIBRO
    public function destroy(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Libro no encontrado'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Libro eliminado correctamente'
        ], 200);
    }

    public function search(Request $request)
{
    $request->validate([
        'author' => 'sometimes|required|string|max:255',
    ]);

    $author = $request->query('author');

    $books = Book::where('author', 'LIKE', '%' . $author . '%')->get();

    return response()->json([
        'message' => 'Resultados de la búsqueda',
        'books' => $books
    ], 200);
}

    public function genre(Request $request)
{
    $request->validate([
        'name' => 'sometimes|required|string|max:255',
    ]);

    $name = $request->query('name');

    $books = Book::where('genre', 'LIKE', '%' . $name . '%')->get();

    return response()->json([
        'message' => 'Resultados de la búsqueda',
        'books' => $books
    ], 200);
}

public function available()
{
    $books = Book::where('stock', '>', 0)->get();

    return response()->json([
        'message' => 'Libros disponibles',
        'books' => $books
    ], 200);
}
}
