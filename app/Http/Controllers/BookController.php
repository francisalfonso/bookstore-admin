<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\BooksExport;
use App\Imports\BooksImport;
use Maatwebsite\Excel\Facades\Excel;

class BookController extends Controller
{
    // List books
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->search) {
            $query->where('book_name','like','%'.$request->search.'%')
                  ->orWhere('author','like','%'.$request->search.'%');
        }

        if ($request->sort) {
            $query->orderBy($request->sort, 'asc');
        } else {
            $query->orderBy('book_name','asc');
        }

        $books = $query->get();
        return view('books.index', compact('books'));
    }

    // Show create form
    public function create()
    {
        return view('books.create');
    }

    // Store book
    public function store(Request $request)
    {
        $request->validate([
            'book_name' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if (Book::where('book_name', $value)
                            ->where('author', $request->author)
                            ->exists()) {
                        $fail('A book with the same name and author already exists.');
                    }
                }
            ],
            'author' => 'required',
            'book_cover' => 'nullable|image',
        ]);

        $book_cover = $request->hasFile('book_cover') 
            ? $request->file('book_cover')->store('covers','public') 
            : null;

        Book::create([
            'book_name' => $request->book_name,
            'author' => $request->author,
            'book_cover' => $book_cover
        ]);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    // Show edit form
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update book
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'book_name' => [
                'required',
                function ($attribute, $value, $fail) use ($request, $book) {
                    if (Book::where('book_name', $value)
                            ->where('author', $request->author)
                            ->where('id', '!=', $book->id)
                            ->exists()) {
                        $fail('A book with the same name and author already exists.');
                    }
                }
            ],
            'author' => 'required',
            'book_cover' => 'nullable|image',
        ]);

        $bookCoverPath = $book->book_cover;

        if ($request->hasFile('book_cover')) {
            if ($book->book_cover) {
                Storage::disk('public')->delete($book->book_cover);
            }
            $bookCoverPath = $request->file('book_cover')->store('covers', 'public');
        }

        $book->update([
            'book_name' => $request->book_name,
            'author' => $request->author,
            'book_cover' => $bookCoverPath
        ]);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    // Delete book
    public function destroy(Book $book)
    {
        if($book->book_cover){
            Storage::disk('public')->delete($book->book_cover);
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    // Export books to CSV
    public function export()
    {
        return Excel::download(new BooksExport, 'books.csv');
    }

    // Import books from CSV
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        Excel::import(new BooksImport, $request->file('file'));

        return redirect()->route('books.index')->with('success', 'Books imported successfully!');
    }
}
