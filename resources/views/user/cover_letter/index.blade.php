@extends('layout.main')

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
                    <h5 style="color:#004085;">Your Cover Letter</h5>
                    <div>
                        <a href="{{ route('cover_letters.edit', $coverLetter->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('cover_letters.destroy', $coverLetter->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete your cover letter?');">Delete</button>
                        </form>
                    </div>
                </div>
                <div class="p-3" style="border: 2px solid #007bff; background-color:#f8faff; border-radius:6px; white-space: pre-line;">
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
