@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card bg-base-900 shadow-2xl">
        <div class="card-body">
            <h2 class="card-title text-3xl mb-6">Add New Student</h2>

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text text-gray-300">Full Name</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                           class="input input-bordered bg-base-800 w-full text-black">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text text-gray-300">Email Address</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                           class="input input-bordered bg-base-800 w-full text-black" >
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text text-gray-300">Course</span></label>
                    <input type="text" name="course" value="{{ old('course')}}" 
                           class="input input-bordered bg-base-800 w-full text-black">
                    @error('course') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text text-gray-300">Enrollment Date</span></label>
                    <input type="date" name="enrollment_date" value="{{ old('enrollment_date') }}" 
                           class="input input-bordered bg-base-800 w-full text-black">
                    @error('enrollment_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary flex-1">Save Student</button>
                    <a href="{{ route('students.index') }}" class="btn btn-ghost flex-1">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection