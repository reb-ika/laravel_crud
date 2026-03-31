@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card bg-base-900 shadow-2xl">
        <div class="card-body">
            <h2 class="card-title text-3xl mb-6">Edit Student</h2>

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT') {{-- Important for update --}}

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text text-gray-300">Full Name</span></label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" 
                           class="input input-bordered bg-base-800 w-full text-black">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text text-gray-300">Email Address</span></label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" 
                           class="input input-bordered bg-base-800 w-full text-black">
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text text-gray-300">Course</span></label>
                    <input type="text" name="course" value="{{ old('course', $student->course) }}" 
                           class="input input-bordered bg-base-800 w-full text-black">
                    @error('course') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text text-gray-300">Enrollment Date</span></label>
                    <input type="date" name="enrollment_date" value="{{ old('enrollment_date', $student->enrollment_date) }}" 
                           class="input input-bordered bg-base-800 w-full">
                    @error('enrollment_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary flex-1">Update Student</button>
                    <a href="{{ route('students.index') }}" class="btn btn-ghost flex-1">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection