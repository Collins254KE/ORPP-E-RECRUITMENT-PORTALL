@extends('layout.main')

@section('styles')
<style>
    /* Card header and table headers */
    h5 {
        color: #002147; /* ORPP navy */
        font-weight: 600;
    }

    /* Buttons */
    .btn-primary {
        background-color: #002147;
        border-color: #002147;
    }
    .btn-primary:hover {
        background-color: #00152f;
        border-color: #00152f;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }

    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: black;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    /* Cover letter box */
    .cover-letter-box {
        border: 2px solid #002147; /* ORPP navy */
        background-color: #f0f4ff; /* light blue */
        border-radius: 6px;
        padding: 1rem;
        white-space: pre-line;
    }
</style>
@endsection

@section('content')
<div class="container">
    <h1>User Profile - Cover Letter</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            @if(!$coverLetter)
                <a href="{{ route('cover_letters.create') }}" class="btn btn-primary mb-3">Add Cover Letter</a>
                <p>No cover letter found.</p>
            @else
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Your Cover Letter</h5>
                    <div>
                        <a href="{{ route('cover_letters.edit', $coverLetter->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('cover_letters.destroy', $coverLetter->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete your cover letter?');">Delete</button>
                        </form>
                    </div>
                </div>
                <div class="cover-letter-box">
                    {{ $coverLetter->content }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Navigation Buttons -->
<div class="d-flex justify-content-between mt-4">
    <a href="{{ route('employment_history.index') }}" class="btn btn-secondary">Previous</a>
    <a href="{{ route('referees.index') }}" class="btn btn-primary">Next</a>
</div>
@endsection
