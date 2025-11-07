@extends('frontend.layouts.master')

@section('content')
<div class="py-5 checkout-page">
    <div class="container">
        <div class="card">
            <h2 class="mb-4 text-center card-header">Checkout</h2>

            <form action="{{ route('appointments.process-payment') }}" method="POST">
                @csrf

                <div class="card-body">
                    <h4 class="mb-2">Appointment Details</h4>
                    <p><strong>Doctor:</strong> {{ $doctor->fullName() }}</p>
                    <p><strong>Speciality:</strong> {{ $doctor->doctorInfo->speciality }}</p>
                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointmentData['appoinment_date'])->format('D,
                        d M
                        Y H:i A') }}</p>
                    <input type="hidden" name="doctor_id" value="{{ $appointmentData['doctor_id'] }}">
                    <input type="hidden" name="patient_id" value="{{ $appointmentData['patient_id'] }}">
                    <input type="hidden" name="appoinment_date" value="{{ $appointmentData['appoinment_date'] }}">
                    <input type="hidden" name="duration" value="{{ $appointmentData['duration'] }}">
                    <input type="hidden" name="appoinment_note" value="{{ $appointmentData['appoinment_note'] }}">
                    <input type="hidden" name="amount" id="amount" value="{{ $doctor->doctorInfo->fee }}">

                    <b>Amount</b>
                    <p>{{ $doctor->doctorInfo->fee }}</p>
                    {{-- <div class="row paid">
                        <div class="mb-2 form-group col-md-4">
                            <label for="phone">Phone:</label>
                            <input type="number" name="phone" id="phone" class="form-control" required>
                        </div>
                        <div class="mb-2 form-group col-md-4">
                            <label for="transaction_id">Transaction ID:</label>
                            <input type="text" name="transaction_id" id="transaction_id" class="form-control">
                        </div>
                    </div> --}}
                    <!-- Toggle Buttons -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-primary" id="btnAlreadyPaid">Already Paid</button>
                        <button type="button" class="btn btn-secondary" id="btnPayLater">Pay Later</button>
                    </div>

                    <!-- Input Fields -->
                    <div class="row">
                        <div class="mb-2 form-group col-md-4">
                            <label for="phone">Phone:</label>
                            <input type="number" name="phone" id="phone" class="form-control" required>
                        </div>
                        <div class="mb-2 form-group col-md-4 transaction-field" style="display: none;">
                            <label for="transaction_id">Transaction ID:</label>
                            <input type="text" name="transaction_id" id="transaction_id" class="form-control">
                        </div>
                    </div>

                </div>

                <div class="py-3 text-center card-footer">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.pay_later').click(function() {
            $('#amount').val($(this).data('amount'));
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnAlreadyPaid = document.getElementById('btnAlreadyPaid');
        const btnPayLater = document.getElementById('btnPayLater');
        const transactionField = document.querySelector('.transaction-field');
        const transactionInput = document.getElementById('transaction_id');

        // Show transaction input for "Already Paid"
        btnAlreadyPaid.addEventListener('click', function () {
            transactionField.style.display = 'block';
            transactionInput.setAttribute('required', 'required');
            btnAlreadyPaid.classList.add('btn-success');
            btnPayLater.classList.remove('btn-success');
        });

        // Hide transaction input for "Pay Later"
        btnPayLater.addEventListener('click', function () {
            transactionField.style.display = 'none';
            transactionInput.removeAttribute('required');
            transactionInput.value = ''; // Clear the value
            btnPayLater.classList.add('btn-success');
            btnAlreadyPaid.classList.remove('btn-success');
        });
    });
</script>

@endpush