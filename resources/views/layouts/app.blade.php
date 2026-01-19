<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore Library Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('books.index') }}">Bookstore Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Books</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('books.create') }}">Add Book</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Toast Notifications --}}
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Success toast
        const successToastEl = document.getElementById('successToast');
        if (successToastEl) {
            const toast = new bootstrap.Toast(successToastEl, { delay: 2000, autohide: true });
            toast.show();
        }

        // Error toast
        const errorToastEl = document.getElementById('errorToast');
        if (errorToastEl) {
            const toast = new bootstrap.Toast(errorToastEl, { delay: 2000, autohide: true });
            toast.show();
        }
    });
    </script>

    {{-- Success Toast --}}
    @if(session('success'))
    <div class="position-fixed top-25 start-50 translate-middle-x p-3" style="z-index: 1055; min-width: 250px;">
        <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body text-center">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    @endif

    {{-- Error Toast --}}
    @if($errors->any())
    <div class="position-fixed top-25 start-50 translate-middle-x p-3" style="z-index: 1055; min-width: 250px;">
        <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body text-center">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                        @break
                    @endforeach
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    @endif
</body>
</html>
