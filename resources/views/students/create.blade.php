@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-lg">
            <h3 class="mb-4" style="color: var(--neon-teal);">🌘 New Student Registry</h3>
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Student ID</label>
                    <input type="text" name="student_id" class="form-control form-control-lg" placeholder="e.g. 2024-0001" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course</label>
                        <input type="text" name="course" class="form-control form-control-lg" placeholder="BSIT" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Year Level</label>
                        <select name="year_level" class="form-control form-control-lg" required>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control form-control-lg" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Graduated">Graduated</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg" required>
                </div>
                
                <div class="d-flex justify-content-between align-items-center border-top pt-4">
                    <a href="{{ route('students.index') }}" class="btn btn-link text-ghost text-decoration-none p-0">Cancel</a>
                    <button type="submit" class="btn btn-neon px-5 py-2 shadow">Authorize ✨</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection