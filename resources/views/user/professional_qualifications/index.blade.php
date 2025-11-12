@extends('layout.main')

@section('content')
<div class="container">
    <h1>User Profile</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-tabs" id="myTab" role="tablist">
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
            <a class="nav-link {{ request()->routeIs('professional_memberships.index') ? 'active' : '' }}" href="{{ route('professional_memberships.index') }}">Professional Membership</a>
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
            <a href="{{ route('professional_qualifications.create') }}" class="btn btn-primary mb-3">Add New</a>

            @if($qualifications->isEmpty())
                <p>No professional qualifications found.</p>
            @else
                <table class="table" style="border: 2px solid #007bff; margin-bottom: 20px;">
                    <thead>
                        <tr style="background-color: #e6f0ff;">
                            <th colspan="4" style="text-align: left; padding: 12px; border-bottom: 2px solid #007bff; color: #004085; font-size: 18px;">
                                Professional Qualifications
                            </th>
                        </tr>
                        <tr>
                            <th style="border-left: 1px solid #007bff;"><div>Level</div></th>
                            <th style="border-left: 1px solid #007bff;"><div>Description</div></th>
                            <th style="border-left: 1px solid #007bff;"><div>File</div></th>
                            <th style="border-left: 1px solid #007bff;"><div>Actions</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($qualifications as $qualification)
                        <tr>
                            <td style="border-left: 1px solid #007bff;">{{ $qualification->levelDescription() }}</td>
                            <td style="border-left: 1px solid #007bff;">{{ $qualification->description }}</td>
                            <td style="border-left: 1px solid #007bff;">
                                <a href="{{ route('files.professional_qualification.view', $qualification->id) }}" target="_blank" class="btn btn-info btn-sm">View</a>
                                <a href="{{ route('files.professional_qualification.download', $qualification->id) }}" class="btn btn-success btn-sm">Download</a>
                            </td>
                            <td style="border-left: 1px solid #007bff;">
                                <a href="{{ route('professional_qualifications.edit', $qualification->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('professional_qualifications.destroy', $qualification->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this qualification?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
    </div>
</div>
        {{-- Previous & Next Buttons --}}
            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('academic_records.index') }}" class="btn btn-secondary"> Previous</a>
                <a href="{{ route('professional_memberships.index') }}" class="btn btn-primary">Next</a>
            </div>
        </div>
    </div>
</div>
@endsection
