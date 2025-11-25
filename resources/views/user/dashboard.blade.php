@extends('layout.main')
@section('content')

<div class="container mt-4">

    {{-- Login Success Alert --}}
    @if(session('login_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('login_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Fraud Warning Alert --}}
    @if(session('fraud_warning'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                alert("ORPP does not ask you to pay a fee to apply for or secure a job/interview. If you receive such communications in the name of the Office, it could be a fraud. Kindly report it to us.\n\nClick OK to proceed.");
            });
        </script>
    @endif

    {{-- Dashboard Header --}}
    <div class="mb-4">
        @if(auth()->user()->is_staff)
            <h1 class="h3 text-primary">Welcome to Admin Dashboard</h1>
            <p class="text-muted">Hello, {{ Auth::user()->name }}! Here you can manage applications, view job applications and more.</p>
        @else
            <h1 class="h3 text-primary">Welcome to Application Dashboard</h1>
            <p class="text-muted">Hello, {{ Auth::user()->name }}! Here you can make job applications, track applications and more.</p>
        @endif
    </div>

    {{-- Profile Completeness Alert --}}
    @if(!auth()->user()->is_staff)
        @php
            $user = auth()->user();

            // Required fields
            $requiredFields = [
                'name' => 'Full Name',
                'surname' => 'Surname',
                'first_name' => 'First Name',
                'other_name' => 'Other Name',
                'dob' => 'Date of Birth',
                'gender' => 'Gender',
                'nationality' => 'Nationality',
                'ethnicity' => 'Ethnicity',
                'county' => 'County',
                'sub_county' => 'Sub County',
                'ward' => 'Ward',
                'id_passport' => 'ID/Passport Number',
                'kra_pin' => 'KRA PIN',
                'phone' => 'Phone Number',
                'disability_status' => 'Disability Status',
            ];

            $missingFields = [];
            foreach ($requiredFields as $field => $label) {
                if (empty($user->$field)) $missingFields[] = $label;
            }

            if ($user->disability_status === 'yes' && empty($user->disability_certificate_number)) {
                $missingFields[] = 'Disability Certificate Number';
            }

            $relations = [
                'academicRecords' => 'Academic Records',
                'professionalQualifications' => 'Professional Qualifications',
                'employmentHistory' => 'Employment History',
                'referees' => 'Referees',
            ];

            $missingRecords = [];
            foreach ($relations as $relation => $label) {
                if ($user->$relation->isEmpty()) $missingRecords[] = $label;
            }

            if (empty(optional($user->coverLetter)->cover_letter)) {
                $missingRecords[] = 'Cover Letter';
            }
        @endphp

        @if(!auth()->user()->isProfileComplete())
            <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h5 class="alert-heading mb-2"><i class="fas fa-exclamation-triangle me-2"></i>Complete Your Profile</h5>
                        <p class="mb-2 small">Your profile is incomplete. Please complete all required information to apply for jobs.</p>

                        {{-- Progress Bar --}}
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ auth()->user()->profileCompleteness() }}%" 
                                 aria-valuenow="{{ auth()->user()->profileCompleteness() }}" 
                                 aria-valuemin="0" aria-valuemax="100">
                                {{ auth()->user()->profileCompleteness() }}% Complete
                            </div>
                        </div>

                        {{-- Missing Information --}}
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">Missing Information:</h6>
                                <ul class="list-unstyled small mb-0">
                                    @forelse($missingFields as $field)
                                        <li><i class="fas fa-times text-danger me-1"></i>{{ $field }}</li>
                                    @empty
                                        <li><i class="fas fa-check text-success me-1"></i>None</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Missing Records:</h6>
                                <ul class="list-unstyled small mb-0">
                                    @forelse($missingRecords as $record)
                                        <li><i class="fas fa-times text-danger me-1"></i>{{ $record }}</li>
                                    @empty
                                        <li><i class="fas fa-check text-success me-1"></i>None</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <a href="/profile" class="btn btn-warning mt-3"><i class="fas fa-edit me-1"></i>Complete Profile Now</a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @else
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-check-circle me-2"></i><strong>Great!</strong> Your profile is complete and you can apply for jobs.</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
    @endif

    {{-- Dashboard Cards --}}
    <div class="row g-4">
        @if(auth()->user()->is_staff)
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Job Vacancies</h5>
                        <p class="card-text">Check the applications.</p>
                        <a href="admin/job-listings" class="btn btn-primary">View Jobs</a>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Profile</h5>
                        <p class="card-text">View and edit your profile information.</p>
                        <a href="/profile" class="btn btn-primary">Go to Profile</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Job Vacancies</h5>
                        <p class="card-text">Check the status of your job applications.</p>
                        <a href="/applications" class="btn btn-primary">View Applications</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">My Applications</h5>
                        <p class="card-text">See the jobs you have applied for.</p>
                        <a href="/my-applications" class="btn btn-primary">View My Applications</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
{{-- Footer --}}
<footer class="mt-5 text-center text-muted" style="font-size: 13px;">
    © {{ date('Y') }} Office of the Registrar of Political Parties (ORPP) — All Rights Reserved.
</footer>
@endsection
