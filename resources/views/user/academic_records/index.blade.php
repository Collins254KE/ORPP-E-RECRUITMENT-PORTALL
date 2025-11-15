@extends('layout.main')

@section('styles')
<style>
    /* Nav tabs */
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
        color: #00152f; /* darker navy hover */
    }

    /* Table */
    .table th, .table td {
        border-left: 1px solid #002147;
    }

    .table thead tr:first-child {
        background-color: #e6f0ff; /* light blue */
        color: #002147;
        font-size: 18px;
    }

    .table thead tr:first-child th {
        border-bottom: 2px solid #002147;
        text-align: left;
        padding: 12px;
    }

    /* Buttons */
    .btn-primary {
        background-color: #002147; /* ORPP primary */
        border-color: #002147;
    }
    .btn-primary:hover {
        background-color: #00152f; /* darker hover */
        border-color: #00152f;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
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
</style>
@endsection

@section('content')
<div class="container">
    <h1>User Profile</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" id="biodata-tab"
                href="{{ route('profile') }}" role="tab">Biodata</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('academic_records.index') ? 'active' : '' }}" id="academic-tab"
                href="{{ route('academic_records.index') }}" role="tab">Academic Qualifications</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('professional_qualifications.index') ? 'active' : '' }}"
                id="qualifications-tab" href="{{ route('professional_qualifications.index') }}" role="tab">Professional Qualifications</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('professional_memberships.index') ? 'active' : '' }}"
                id="bodies-tab" href="{{ route('professional_memberships.index') }}" role="tab">Professional Memberships</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('employment_history.index') ? 'active' : '' }}" id="employment-tab"
                href="{{ route('employment_history.index') }}" role="tab">Work Experience</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('cover_letter.index') ? 'active' : '' }}" 
               id="cover-letter-tab" 
               href="{{ route('cover_letter.index') }}" 
               role="tab">Cover Letter</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ request()->routeIs('referees.index') ? 'active' : '' }}" id="referees-tab"
                href="{{ route('referees.index') }}" role="tab">Referees</a>
        </li>
    </ul>

    <div class="card mb-4">
        <div class="card-body">
            <a href="{{ route('academic_records.create') }}" class="btn btn-primary mb-3">Add New</a>

            @if($records->isEmpty())
                <p>No academic records found.</p>
            @else
                <table class="table" style="margin-bottom: 20px;">
                    <thead>
                        <tr>
                            <th colspan="6">Academic Qualifications</th>
                        </tr>
                        <tr>
                            <th>Qualification</th>
                            <th>Course Name</th>
                            <th>Graduation Date</th>
                            <th>Institution Name</th>
                            <th>File</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                            <tr>
                                <td>{{ $record->levelDescription() }}</td>
                                <td>{{ $record->qualification_name }}</td>
                                <td>{{ $record->graduation_date ? \Carbon\Carbon::parse($record->graduation_date)->format('d M Y') : 'N/A' }}</td>
                                <td>{{ $record->institution_name }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('files.academic_record.view', $record->id) }}" target="_blank" class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('files.academic_record.download', $record->id) }}" class="btn btn-success btn-sm">Download</a>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('academic_records.edit', $record->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('academic_records.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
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

    {{-- Navigation buttons --}}
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('profile') }}" class="btn btn-secondary">Previous</a>
        <a href="{{ route('professional_qualifications.index') }}" class="btn btn-primary">Next</a>
    </div>
</div>
@endsection
