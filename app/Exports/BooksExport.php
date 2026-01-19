<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BooksExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Book::select('book_name','author','book_cover')->get();
    }

    public function headings(): array
    {
        return ['Book Name','Author','Book Cover'];
    }
}
