@extends('layouts.app')

@section('title', 'Registered Students')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Registered Students') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Registered Students</h4>
                    <a href="{{ route('students.create') }}" class="btn btn-success">+ Register New</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Matric Number</th>
                                <th>Registered At</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $i => $s)
                                <tr>
                                    <td>{{ $students->firstItem() + $i }}</td>
                                    <td>{{ $s->full_name }}</td>
                                    <td>{{ $s->email }}</td>
                                    <td>{{ $s->department }}</td>
                                    <td>{{ $s->matric_number }}</td>
                                    <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('students.destroy', $s) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this student? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-4">No records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($students->hasPages())
                    <div class="mt-3">
                        {{ $students->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
