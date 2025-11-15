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

    .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }
    .btn-info:hover {
        background-color: #138496;
        border-color: #117a8b;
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

    /* Table styling */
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
</style>
@endsection

@section('content')
<div class="container">
    <h1>User Profile</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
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

    <div class="card mb-4">
        <div class="card-body">
            <a href="{{ route('professional_memberships.create') }}" class="btn btn-primary mb-3">Add New</a>

            @if($professional_memberships->isEmpty())
                <p>No professional membership found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th colspan="3" class="p-3">Professional Memberships</th>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <th>File</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($professional_memberships as $membership)
                            <tr>
                                <td>{{ $membership->description ?? 'N/A' }}</td>
                                <td>
                                    @if ($membership->file_path)
                                        <a href="{{ route('files.professional_membership.view', $membership->id) }}" target="_blank" class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('files.professional_membership.download', $membership->id) }}" class="btn btn-success btn-sm">Download</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('professional_memberships.edit', $membership->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('professional_memberships.destroy', $membership->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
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

    {{-- Navigation buttons --}}
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('professional_qualifications.index') }}" class="btn btn-secondary">Previous</a>
        <a href="{{ route('employment_history.index') }}" class="btn btn-primary">Next</a>
    </div>
</div>
@endsection
