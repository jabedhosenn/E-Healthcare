@extends('frontend.layouts.master')

@section('content')
<div class="py-5 doctor-profile-page">
    <div class="container">
        <div class="card">
            <div class="row g-0">
                <!-- Doctor's Profile Picture -->
                <div class="text-center col-md-4">
                    <div class="p-3">
                        @if($doctor->image)
                            <img src="{{ asset('backend/assets/images/users/'.$doctor->image) }}" alt="{{ $doctor->fullName() }}" class="rounded-circle img-fluid doctor-profile-img">
                        @else
                            <img src="{{ asset('uploads/user.png') }}" alt="{{ $doctor->fullName() }}" class="rounded-circle img-fluid doctor-profile-img">
                        @endif
                    </div>
                </div>
                <!-- Doctor's Details -->
                <div class="col-md-8">
                    <div class="card-body">
                        <h3 class="card-title">{{ $doctor->fullName() }}</h3>
                        <p class="card-text"><strong>Email:</strong> {{ $doctor->email }}</p>
                        <p class="card-text"><strong>Phone:</strong> {{ $doctor->phone }}</p>
                        <p class="card-text"><strong>Department:</strong> {{ $doctor->doctorInfo->department->name ?? 'N/A' }}</p>
                        <p class="card-text"><strong>Designation:</strong> {{ $doctor->doctorInfo->designation->name ?? 'N/A' }}</p>
                        <p class="card-text"><strong>Speciality:</strong> {{ $doctor->doctorInfo->speciality ?? 'N/A' }}</p>
                        <p class="card-text"><strong>Consultation Fee:</strong> {{ number_format($doctor->doctorInfo->fee) }}Tk</p>
                        <p class="card-text">
                            <strong>About:</strong>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus luctus urna sed urna ultricies ac tempor dui sagittis.
                        </p>
                        <a href="{{ route('front.book-appointment', $doctor->id) }}" class="btn btn-success">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .doctor-profile-img {
        max-width: 200px;
        border: 5px solid #ddd;
    }
</style>
@endpush
