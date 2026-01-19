<?php

namespace App\Imports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BooksImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if(Book::where('book_name',$row['book_name'])->where('author',$row['author'])->exists()){
            return null;
        }

        return new Book([
            'book_name' => $row['book_name'],
            'author' => $row['author'],
            'book_cover' => $row['book_cover'] ?? null,
        ]);
    }
}
