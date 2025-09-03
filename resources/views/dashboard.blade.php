@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Dashboard') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p class="mb-4">{{ __("You're logged in!") }}</p>

                <div class="d-flex gap-3">
                    {{-- Redirect to Registration Form --}}
                    <a href="{{ route('students.create') }}" class="btn btn-primary">
                        Register Student
                    </a>

                    {{-- Redirect to Registered Students List --}}
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                        View All Students
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
