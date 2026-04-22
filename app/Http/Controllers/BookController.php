<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return response()->json([
            'status'  => true,
            'message' => 'Data berhasil diambil',
            'data'    => $books
        ], 200);
    }

    public function show($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data'    => null
            ], 404);
        }
        return response()->json([
            'status'  => true,
            'message' => 'Data berhasil diambil',
            'data'    => $book
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'  => 'required|string',
            'author' => 'required|string',
            'year'   => 'required|integer|min:1900',
            'stock'  => 'required|integer|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'data'    => null
            ], 422);
        }
        $book = Book::create($request->only(['title', 'author', 'year', 'stock']));
        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil ditambahkan',
            'data'    => $book
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data'    => null
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'title'  => 'required|string',
            'author' => 'required|string',
            'year'   => 'required|integer|min:1900',
            'stock'  => 'required|integer|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'data'    => null
            ], 422);
        }
        $book->update($request->only(['title', 'author', 'year', 'stock']));
        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil diperbarui',
            'data'    => $book
        ], 200);
    }

    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data'    => null
            ], 404);
        }
        $book->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil dihapus',
            'data'    => null
        ], 200);
    }
}