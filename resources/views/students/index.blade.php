@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-5">
    <div class="col-md-6">
        <h1 class="text-white fw-bold mb-0">Student Registry</h1>
        <p class="text-ghost mt-2">Manage encrypted records and QR identities</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('students.create') }}" class="btn btn-neon px-4 py-2">Add New Student</a>
    </div>
</div>

<div class="card p-2 shadow-lg border-0 mb-4">
    <form action="{{ route('students.index') }}" method="GET" class="p-2">
        <div class="input-group">
            <span class="input-group-text bg-transparent border-0"><span style="color: var(--neon-teal);">🔍</span></span>
            <input type="text" name="search" class="form-control form-control-lg border-0" 
                   placeholder="Search Student ID or Full Name..." 
                   value="{{ request('search') }}" style="background: transparent !important;">
            <button class="btn btn-outline-neon px-5" type="submit">Filter Vault</button>
        </div>
    </form>
</div>

<div class="card overflow-hidden shadow-lg border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="table-light-header">
                    <th class="ps-4 py-3">QR Identity</th>
                    <th class="py-3">Student ID</th>
                    <th class="py-3">Full Name</th>
                    <th class="py-3">Course & Year</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="qr-container">
                            {!! $student->qr !!}
                        </div>
                    </td>
                    <td class="fw-bold" style="color: var(--neon-teal) !important;">
                        {{ $student->student_id }}
                    </td>
                    <td class="text-white fw-medium">
                        {{ $student->name }}
                    </td>
                    <td class="text-ghost">
                        {{ $student->course }} - {{ $student->year_level }}
                    </td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(0, 242, 255, 0.1); border: 1px solid var(--border-muted); color: var(--neon-teal);">
                            {{ $student->status }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="btn-group">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-neon">Profile</a>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-warning mx-1">Edit</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive record?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-ghost">
                        Vault empty. No records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection