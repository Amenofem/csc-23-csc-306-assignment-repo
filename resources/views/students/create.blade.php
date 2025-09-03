@extends('layouts.app')

@section('title', 'Register Student')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Register Student') }}
    </h2>
@endsection

@section('content')

<style>
/* Narrower form container */
.custom-form-container {
    max-width: 500px;
    margin: 0 auto;
}

/* Centered logo above form */
.form-logo {
    max-width: 120px;
    height: auto;
    margin-bottom: 20px;
    margin: auto;
}

</style>

<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8"> {{-- made narrower --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg custom-form-container">

            {{-- Logo at top center --}}
            <div class="text-center mt-6">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="form-logo">
            </div>

            <div class="p-6 text-gray-900">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('students.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
                        <div class="invalid-feedback">Full name is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        <div class="invalid-feedback">A valid email is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department') }}" required>
                        <div class="invalid-feedback">Department is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Matric Number</label>
                        <input type="text" name="matric_number" class="form-control" value="{{ old('matric_number') }}" required>
                        <div class="invalid-feedback">Matric number is required.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Register Student</button>
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">View All</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
