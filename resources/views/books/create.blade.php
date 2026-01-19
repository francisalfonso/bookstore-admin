@extends('layouts.app')

@section('content')
<h1>Add New Book</h1>

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Book Name</label>
        <input type="text" name="book_name" class="form-control" value="{{ old('book_name') }}" required>
    </div>
    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
    </div>
    <div class="mb-3">
        <label>Cover Image</label>
        <input type="file" name="book_cover" class="form-control">
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
