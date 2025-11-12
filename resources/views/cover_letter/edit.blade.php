@extends('layout.main')

@section('content')
<div class="container">
    <h1>Edit Cover Letter</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('cover_letter.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="cover_letter" class="form-label">Your Cover Letter</label>
                    <textarea class="form-control @error('cover_letter') is-invalid @enderror" 
                              name="cover_letter" rows="10">{{ old('cover_letter', $coverLetter->cover_letter ?? '') }}</textarea>
                    @error('cover_letter')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Update Cover Letter</button>
                <a href="{{ route('cover_letter.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<script>
    const textarea = document.getElementById('cover_letter');
    const wordCountDisplay = document.getElementById('wordCount');
    const form = document.getElementById('coverLetterForm');

    function countWords(text) {
        return text.trim().split(/\s+/).filter(word => word.length > 0).length;
    }

    textarea.addEventListener('input', function () {
        let words = countWords(this.value);
        wordCountDisplay.textContent = words;

        if (words > 500) {
            alert("⚠️ Your cover letter exceeds the 500-word limit. Please shorten it.");
            // Trim extra words
            let trimmed = this.value.split(/\s+/).slice(0, 500).join(" ");
            this.value = trimmed;
            wordCountDisplay.textContent = 500;
        }
    });

    form.addEventListener('submit', function (e) {
        let words = countWords(textarea.value);
        if (words > 500) {
            e.preventDefault();
            alert("⚠️ Your cover letter exceeds the 500-word limit. Please shorten it before submitting.");
        }
    });
</script>
@endsection
