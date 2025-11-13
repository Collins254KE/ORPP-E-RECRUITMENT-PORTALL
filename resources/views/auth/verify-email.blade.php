@extends('layouts.app')

@section('content')
<div class="d-flex flex-column min-vh-100">
    {{-- Main content --}}
    <div class="container d-flex justify-content-center align-items-center flex-grow-1">
        <div class="card shadow-lg" style="max-width: 500px; width: 100%;">
            <div class="card-header bg-primary text-white text-center">
                <h4>Email Verification Required</h4>
            </div>

            <div class="card-body p-4">
                @if (session('message'))
                    <div class="alert alert-success" role="alert">
                        {{ session('message') }}
                    </div>
                @endif

                <p class="text-center mb-2">
                    Thanks for signing up! Before proceeding, please check your email for a verification link.
                </p>
                <p class="text-center mb-3">
                    If you did not receive the email, we will gladly send you another.
                </p>

                <div class="d-grid gap-2 mb-3">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">
                            Resend Verification Email
                        </button>
                    </form>
                </div>

                <div class="text-center">
                    <a href="{{ route('back.to.register') }}" class="text-decoration-none text-primary">
                        &larr; Back to Registration
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="text-center text-muted py-3 mt-auto" style="background-color:#f7f9fb;">
        <small>© {{ date('Y') }} Office of the Registrar of Political Parties (ORPP)</small>
    </footer>
</div>
@endsection
