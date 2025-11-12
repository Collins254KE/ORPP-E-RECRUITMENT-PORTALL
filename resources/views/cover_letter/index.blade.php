@extends('layout.main')

@section('content')
<div class="container">
    <h1>Cover Letter</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
           @if($coverLetter && $coverLetter->cover_letter)
    <h5>Your Cover Letter:</h5>
    <div class="border p-3 mb-3" style="white-space: pre-line;">
        {{ $coverLetter->cover_letter }}
    </div>
    <a href="{{ route('cover_letter.edit') }}" class="btn btn-warning">Edit Cover Letter</a>
@else
    <p>You have not written a cover letter yet.</p>
    <a href="{{ route('cover_letter.create') }}" class="btn btn-primary">Add Cover Letter</a>
@endif

        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('employment_history.index') }}" class="btn btn-secondary">Previous</a>
        <a href="{{ route('referees.index') }}" class="btn btn-primary">Next</a>
    </div>
</div>
@endsection
