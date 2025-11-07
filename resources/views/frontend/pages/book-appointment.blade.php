@extends('frontend.layouts.master')

@section('content')
<div class="py-5 book-appointment-page card">
    <div class="container">
        <h2 class="mb-4 text-center card-header">Book Appointment with {{ $doctor->fullName() }}</h2>

        <form action="{{ route('appointments.store-session') }}" method="POST">
            @csrf
            <div class="py-3 card-body">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="row">
                            {{-- doctor_id --}}
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            <input type="hidden" name="patient_id" value="{{ auth()->user()->id }}">
                            <div class="mb-2 form-group col-md-6">
                                <label for="appoinment_date">Appointment Date and Time:</label>
                                <input type="datetime-local" name="appoinment_date" id="appoinment_date" class="form-control" required>
                            </div>
                            <div class="mb-2 form-group col-md-6">
                                <label for="duration">Duration (in minutes):</label>
                                {{-- <input type="number" name="duration" id="duration" class="form-control" value="30" required readonly> --}}
                                <select name="duration" id="duration" class="form-select" required>
                                    <option value="30">30 minutes</option>
                                    <option value="60">60 minutes</option>
                                </select>
                            </div>
                            <div class="mb-2 form-group">
                                <label for="appoinment_note">Appointment Note:</label>
                                <textarea name="appoinment_note" id="appoinment_note" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="py-3 text-center card-footer">
                <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
            </div>
        </form>

    </div>
</div>
@endsection
