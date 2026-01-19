@extends('layouts.app')

@section('content')
<h1>Book List</h1>

{{-- Search & Sort --}}
<form method="GET" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control" placeholder="Search Book or Author" value="{{ request('search') }}">
    <select name="sort" class="form-select">
        <option value="">Sort By</option>
        <option value="book_name" @if(request('sort')=='book_name') selected @endif>Book Name</option>
        <option value="author" @if(request('sort')=='author') selected @endif>Author</option>
    </select>
    <button class="btn btn-primary">Apply</button>
</form>

{{-- Export / Import --}}
<div class="mb-3 d-flex gap-2">
    <form action="{{ route('books.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" class="form-control d-inline-block" style="width: auto;" required>
        <button type="submit" class="btn btn-primary">Import CSV</button>
    </form>
    <a href="{{ route('books.export') }}" class="btn btn-success">Export CSV</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Cover</th>
            <th>Book Name</th>
            <th>Author</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>
                @if($book->book_cover)
                    <img src="{{ asset('storage/' . $book->book_cover) }}" width="50">
                @endif
            </td>
            <td>{{ $book->book_name }}</td>
            <td>{{ $book->author }}</td>
            <td>
                {{-- View Modal --}}
                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewBookModal{{ $book->id }}">View</button>
                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>

        {{-- Modal --}}
        <div class="modal fade" id="viewBookModal{{ $book->id }}" tabindex="-1" aria-labelledby="viewBookLabel{{ $book->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewBookLabel{{ $book->id }}">{{ $book->book_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        @if($book->book_cover)
                            <img src="{{ asset('storage/' . $book->book_cover) }}" class="img-fluid mb-3">
                        @endif
                        <p><strong>Book Name:</strong> {{ $book->book_name }}</p>
                        <p><strong>Author:</strong> {{ $book->author }}</p>
                        <p><strong>Cover File:</strong> {{ $book->book_cover ?? 'N/A' }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        @endforeach
    </tbody>
</table>
@endsection
