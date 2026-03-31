@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-4xl font-bold text-white">All Students</h2>
            <p class="text-gray-400 mt-1">Manage students' records</p>
        </div>
        <a href="{{ route('students.create') }}" 
           class="btn btn-primary btn-lg gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Student
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="card bg-base-900 shadow-xl border border-gray-800">
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr class="text-gray-400">
                        <th class="bg-base-800">Name</th>
                        <th class="bg-base-800">Email</th>
                        <th class="bg-base-800">Course</th>
                        <th class="bg-base-800">Enrollment Date</th>
                        <th class="bg-base-800 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr class="hover:bg-base-800">
                        <td class="font-medium">{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->course }}</td>
                        <td>{{ $student->enrollment_date }}</td>
                        <td class="text-center">
                            <a href="{{ route('students.edit', $student) }}" 
                               class="btn btn-sm btn-warning text-white">Edit</a>
                            
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Are you sure you want to delete this student?')"
                                        class="btn btn-sm btn-error text-white">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-500">
                            No students found. Add your first student!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection