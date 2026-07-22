<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Learn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center">Self-Learn</h1>
    <p class="text-center">Store and display user names</p>

    <!-- Show user info if logged in -->
    @auth
        <div class="alert alert-info">
            Welcome back, <strong>{{ Auth::user()->name }}</strong>!
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-link p-0">Logout</button>
            </form>
        </div>
    @else
        <div class="alert alert-secondary">
            <a href="{{ route('login') }}">Login</a> or
            <a href="{{ route('register') }}">Register</a> to save your names.
        </div>
    @endauth

    <!-- Flash message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form to submit a name -->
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

    <!-- Display all saved names with Edit & Delete buttons -->
    <h3>Saved Names</h3>
    @if($names->count() > 0)
        <ul class="list-group">
            @foreach($names as $name)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $name->name }}
                    <div>
                        <!-- Edit Button -->
                        <a href="{{ route('edit', $name->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <!-- Delete Form -->
                        <form action="{{ route('delete', $name->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p>No names saved yet.</p>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>