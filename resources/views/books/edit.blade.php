@extends('layouts.app')

@section('content')
<h1>Edit Book</h1>

<form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Book Name</label>
        <input type="text" name="book_name" class="form-control" value="{{ old('book_name', $book->book_name) }}" required>
    </div>
    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
    </div>
    <div class="mb-3">
        <label>Cover Image</label>
        @if($book->book_cover)
            <img src="{{ asset('storage/' . $book->book_cover) }}" width="100" class="mb-2">
        @endif
        <input type="file" name="book_cover" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
