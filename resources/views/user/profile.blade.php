@extends('layout.main')

@section('styles')
<style>
    .nav-tabs .nav-link.active {
        background-color: #002147; /* ORPP primary */
        color: #fff;
        font-weight: 600;
        border-radius: 0.25rem 0.25rem 0 0;
    }

    .nav-tabs .nav-link {
        color: #002147; /* ORPP primary */
        font-weight: 500;
    }

    .nav-tabs .nav-link:hover {
        color: #00152f; /* darker navy on hover */
    }

    .card {
        border-radius: 0.5rem;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
    }

    .profile-info p {
        margin-bottom: 0.5rem;
    }

    .profile-navigation {
        display: flex;
        justify-content: space-between;
        margin-top: 1.5rem;
    }

    .btn-primary {
        background-color: #002147; /* ORPP primary */
        border-color: #002147;
    }
    .btn-primary:hover {
        background-color: #00152f; /* ORPP darker hover */
        border-color: #00152f;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">My Profile</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="profileTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Biodata</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('academic_records.index') ? 'active' : '' }}" href="{{ route('academic_records.index') }}">Academic Records</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('professional_qualifications.index') ? 'active' : '' }}" href="{{ route('professional_qualifications.index') }}">Professional Qualifications</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('professional_memberships.index') ? 'active' : '' }}" href="{{ route('professional_memberships.index') }}">Professional Memberships</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('employment_history.index') ? 'active' : '' }}" href="{{ route('employment_history.index') }}">Work Experience</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('cover_letter.index') ? 'active' : '' }}" href="{{ route('cover_letter.index') }}">Cover Letter</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('referees.index') ? 'active' : '' }}" href="{{ route('referees.index') }}">Referees</a>
        </li>
    </ul>

    <!-- Biodata Section -->
    <div class="card mb-4">
        <div class="card-body profile-info">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Surname:</strong> {{ $user->surname }}</p>
                    <p><strong>First Name:</strong> {{ $user->first_name }}</p>
                    <p><strong>Other Name:</strong> {{ $user->other_name }}</p>
                    <p><strong>Title:</strong> {{ $user->title }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone }}</p>
                    <p><strong>ID/Passport:</strong> {{ $user->id_passport }}</p>
                    <p><strong>KRA PIN:</strong> {{ $user->kra_pin }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>County:</strong> {{ $user->county }}</p>
                    <p><strong>Sub-County:</strong> {{ $user->sub_county }}</p>
                    <p><strong>Ward:</strong> {{ $user->ward }}</p>
                    <p><strong>Ethnicity:</strong> {{ $user->ethnicity }}</p>
                    <p><strong>Gender:</strong> {{ $user->gender }}</p>
                    <p><strong>Nationality:</strong> {{ $user->nationality }}</p>
                    <p><strong>Disability Certificate Number:</strong> {{ $user->disability_certificate_number }}</p>
                    <p><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($user->dob)->format('F d, Y') }}</p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="btn btn-primary mt-3">Update Biodata</a>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="profile-navigation">
        {{-- No Previous here because this is the first step --}}
        <div></div>
        <a href="{{ route('academic_records.index') }}" class="btn btn-primary">Next</a>
    </div>
</div>
{{-- Footer --}}
<footer class="mt-5 text-center text-muted" style="font-size: 13px;">
    © {{ date('Y') }} Office of the Registrar of Political Parties (ORPP) — All Rights Reserved.
</footer>
@endsection
