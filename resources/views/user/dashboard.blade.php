@extends('layout.main')
@section('content')

@if(session('login_success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('login_success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('fraud_warning'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        alert("ORPP does not ask you to pay a fee to apply for or secure a job/interview. If you receive such communications in the name of the Office, it could be a fraud. Kindly report it to us.\n\nClick OK to proceed.");
    });
</script>
@endif

<div class="container">
    @if(auth()->user()->is_staff)
        <h1>Welcome to Admin Dashboard</h1>
        <p>Hello, {{ Auth::user()->name }}! Here you can manage applications, view job applications and more.</p>
    @else
        <h1>Welcome to Application Dashboard</h1>
        <p>Hello, {{ Auth::user()->name }}! Here you can make job applications, track applications and more.</p>
    @endif

    @if(!auth()->user()->is_staff)
        @php
            $user = auth()->user();

            // Basic required fields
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

            // Missing basic info
            $missingFields = [];
            foreach ($requiredFields as $field => $label) {
                if (empty($user->$field)) {
                    $missingFields[] = $label;
                }
            }

            // Disability certificate
            if ($user->disability_status === 'yes' && empty($user->disability_certificate_number)) {
                $missingFields[] = 'Disability Certificate Number';
            }

            // Missing records (relations)
            $relations = [
                'academicRecords' => 'Academic Records',
                'professionalQualifications' => 'Professional Qualifications',
                'employmentHistory' => 'Employment History',
                'referees' => 'Referees',
            ];

            $missingRecords = [];
            foreach ($relations as $relation => $label) {
                if ($user->$relation->isEmpty()) {
                    $missingRecords[] = $label;
                }
            }

            // Cover letter
            if (empty(optional($user->coverLetter)->cover_letter)) {
                $missingRecords[] = 'Cover Letter';
            }
        @endphp

        @if(!auth()->user()->isProfileComplete())
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h5 class="alert-heading">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Complete Your Profile
                        </h5>
                        <p class="mb-2">Your profile is incomplete. Please complete all required information to apply for jobs.</p>

                        <!-- Progress Bar -->
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ auth()->user()->profileCompleteness() }}%"
                                 aria-valuenow="{{ auth()->user()->profileCompleteness() }}" 
                                 aria-valuemin="0" aria-valuemax="100">
                                {{ auth()->user()->profileCompleteness() }}% Complete
                            </div>
                        </div>

                        <!-- Missing Items -->
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">Missing Information:</h6>
                                <ul class="list-unstyled small">
                                    @forelse($missingFields as $field)
                                        <li><i class="fas fa-times text-danger me-1"></i>{{ $field }}</li>
                                    @empty
                                        <li><i class="fas fa-check text-success me-1"></i>None</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Missing Records:</h6>
                                <ul class="list-unstyled small">
                                    @forelse($missingRecords as $record)
                                        <li><i class="fas fa-times text-danger me-1"></i>{{ $record }}</li>
                                    @empty
                                        <li><i class="fas fa-check text-success me-1"></i>None</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <a href="/profile" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Complete Profile Now
                        </a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @else
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Great!</strong> Your profile is complete and you can apply for jobs.
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
    @endif

    @if(auth()->user()->is_staff)
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Job Vacancies</h5>
                    <p class="card-text">Check the applications.</p>
                    <a href="admin/job-listings" class="btn btn-primary">View Jobs</a>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Profile</h5>
                        <p class="card-text">View and edit your profile information.</p>
                        <a href="/profile" class="btn btn-primary">Go to Profile</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Job Vacancies</h5>
                        <p class="card-text">Check the status of your job applications.</p>
                        <a href="/applications" class="btn btn-primary">View Applications</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">My Applications</h5>
                        <p class="card-text">See the jobs you have applied for.</p>
                        <a href="/my-applications" class="btn btn-primary">View My Applications</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
