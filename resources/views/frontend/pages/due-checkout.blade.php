@extends('frontend.layouts.master')

@section('content')
<div class="py-5 checkout-page">
    <div class="container">
        <h2 class="mb-4 text-center">Checkout</h2>

        <div class="card">
            <div class="card-body">
                <h4 class="mb-2">Appointment Details</h4>
                <p><strong>Doctor:</strong> {{ $doctor->fullName() }}</p>
                <p><strong>Speciality:</strong> {{ $doctor->doctorInfo->speciality }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointmentData['appoinment_date'])->format('D, d M Y H:i A') }}</p>

                <form action="{{ route('appointments.update-payment',$appointmentData['id']) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="amount" id="amount" value="{{ $doctor->doctorInfo->fee }}">
                    <b>Amount</b>  
                    <p>{{ $doctor->doctorInfo->fee }}</p>
                    <div class="mb-2 form-group col-md-4">
                        <label for="phone">Phone:</label>
                        <input type="number" name="phone" id="phone" class="form-control" required>
                    </div>
                    <div class="mb-2 form-group col-md-4">
                        <label for="transaction_id">Transaction ID:</label>
                        <input type="text" name="transaction_id" id="transaction_id" class="form-control">
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">Paid</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
