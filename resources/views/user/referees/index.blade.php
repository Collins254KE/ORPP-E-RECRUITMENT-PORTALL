@extends('layout.main')

@section('styles')
<style>
    /* Nav tabs */
    .nav-tabs .nav-link.active {
        background-color: #002147; /* ORPP navy */
        color: white;
        font-weight: 600;
        border-radius: 0.25rem 0.25rem 0 0;
    }
    .nav-tabs .nav-link {
        color: #002147;
        font-weight: 500;
    }

    /* Card */
    .card {
        border-radius: 0.5rem;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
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

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    /* Table */
    table {
        border: 2px solid #002147;
    }
    table th, table td {
        border-left: 1px solid #002147;
        vertical-align: middle;
    }
    table thead tr:first-child {
        background-color: #e6f0ff;
        color: #002147;
        font-size: 18px;
    }
    table tbody tr:hover {
        background-color: #f0f4ff;
    }

    /* Alert warning */
    .alert-warning {
        background-color: #fff3cd;
        color: #856404;
        border-color: #ffeeba;
    }
</style>
@endsection

@section('content')
<div class="container">
    <h1>User Profile</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Biodata</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('academic_records.index') ? 'active' : '' }}" href="{{ route('academic_records.index') }}">Academic Records</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('professional_qualifications.index') ? 'active' : '' }}" href="{{ route('professional_qualifications.index') }}">Professional Qualifications</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('professional_memberships.index') ? 'active' : '' }}" href="{{ route('professional_memberships.index') }}">Professional Memberships</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employment_history.index') ? 'active' : '' }}" href="{{ route('employment_history.index') }}">Work Experience</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('cover_letter.index') ? 'active' : '' }}" href="{{ route('cover_letter.index') }}">Cover Letter</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('referees.index') ? 'active' : '' }}" href="{{ route('referees.index') }}">Referees</a>
        </li>
    </ul>

    <div class="card mb-4">
        <div class="card-body">
            <a href="{{ route('referees.create') }}" class="btn btn-primary mb-3">Add New</a>

            @if($referees->count() < 2)
                <div class="alert alert-warning">
                    ⚠️ You currently have {{ $referees->count() }} referee(s). Please add at least <b>2 referees</b> to complete your profile.
                </div>
            @endif

            @if($referees->isEmpty())
                <p>No referees found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th colspan="9" class="p-3">Referee Details</th>
                        </tr>
                        <tr>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Other Name</th>
                            <th>Organization</th>
                            <th>Designation</th>
                            <th>Referee Type</th>
                            <th>Email</th>
                            <th>Mobile Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referees as $referee)
                            <tr>
                                <td>{{ $referee->first_name }}</td>
                                <td>{{ $referee->middle_name }}</td>
                                <td>{{ $referee->other_name }}</td>
                                <td>{{ $referee->organization }}</td>
                                <td>{{ $referee->designation }}</td>
                                <td>{{ ucfirst($referee->referee_type) }}</td>
                                <td>{{ $referee->email }}</td>
                                <td>{{ $referee->mobile_phone }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('referees.edit', $referee->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('referees.destroy', $referee->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('cover_letter.index') }}" class="btn btn-secondary">Previous</a>

        @if($referees->count() >= 2)
            <a href="{{ route('dashboard') }}" class="btn btn-success">Finish & Go to Dashboard</a>
        @else
            <button class="btn btn-success" disabled>Finish & Go to Dashboard</button>
        @endif
    </div>
</div>
@endsection
