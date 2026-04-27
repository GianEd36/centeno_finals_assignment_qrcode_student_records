@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-5 text-center shadow-lg border-0" style="background: var(--card-dark); border-radius: 20px;">
            
            <div class="mb-2">
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(0, 242, 255, 0.1); color: var(--neon-teal); border: 1px solid var(--neon-teal); font-size: 0.7rem;">
                    RECORD VERIFIED
                </span>
            </div>

            <h1 class="h2 text-white fw-bold mb-1">{{ $student->name }}</h1>
            <p class="text-ghost">{{ $student->student_id }}</p>
            
            <div class="my-4">
                <div class="qr-container shadow">
                    {!! $qr !!}
                </div>
                <p class="mt-3 small text-uppercase fw-bold text-ghost" style="letter-spacing: 2px;">
                    Encoded Registry Data
                </p>
            </div>

            <div class="text-start p-4 mt-2" style="background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid #30363d;">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-ghost small">Program</span>
                    <span class="text-white fw-bold">{{ $student->course }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-ghost small">Year Level</span>
                    <span class="text-white fw-bold">{{ $student->year_level }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-ghost small">Status</span>
                    <span class="text-success fw-bold">● {{ $student->status }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-ghost small">Network Email</span>
                    <span class="text-white fw-bold small">{{ $student->email }}</span>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="{{ route('students.index') }}" class="btn btn-neon py-2">Back to Vault</a>
            </div>
        </div>
    </div>
</div>
@endsection