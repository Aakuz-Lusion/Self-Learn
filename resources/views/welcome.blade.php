<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Learn - Laravel Basics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Self-Learn</h1>
        <p class="text-center">Store and display user names</p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Enter your name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Name</button>
                </form>
            </div>
        </div>

        <h3>Saved Names</h3>
        @if($names->count() > 0)
            <ul class="list-group">
                @foreach($names as $name)
                <form action="{{ route('delete', $name->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $name->name }}
                        <div>
                            <a href="{{ route('edit', $name->id) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </div>
                    </li>
                </form>
                @endforeach
            </ul>
        @else
            <p>No names saved yet.</p>
        @endif
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>