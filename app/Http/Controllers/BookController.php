<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(){
        $books = Book::paginate(10);
        return BookResource::collection($books);
    }

    public function show($book){
        $book = Book::find($book);
        return response()->json($book, 200);
    }

    public function store(StoreBookRequest $request){
        $book = Book::create($request->validated());
        return new BookResource($book);
    }

    public function update(UpdateBookRequest $request, Book $book){
        $book->update($request->validated());
        return new BookResource($book);
    }

    public function destroy($book){
        $task = Book::findOrFail($book);
        $task->delete();
        return response()->json(['message' => 'book deleted successfully']);
    }    
}
