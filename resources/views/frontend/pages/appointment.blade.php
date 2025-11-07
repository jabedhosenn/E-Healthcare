@extends('frontend.layouts.master')

@section('content')
<div class="py-5 appointments-page">
    <div class="container">
        <h2 class="mb-4 text-center">My Appointments</h2>

        @if($appointments->isEmpty())
        <div class="text-center alert alert-info">You don't have any appointments yet.</div>
        @else
        <div class="card">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Doctor Name</th>
                        <th>Appointment Date</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Payment Status</th>
                        <th>Join Meeting</th>
                        <th>Copy Link</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $data)
                    <tr class="{{ $data->status == 3 ? 'table-danger text-white' : '' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->doctor->fullName() }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->appoinment_date)->format('F d, Y h:i A') }}</td>
                        <td>{{ $data->duration }} minutes</td>
                        <td>
                            @if($data->status == 0)
                            <span class="badge bg-warning">Pending</span>
                            @elseif($data->status == 1)
                            <span class="badge bg-success">Started</span>
                            @elseif($data->status == 3)
                            <span class="badge bg-danger">Cancelled</span>
                            @else
                            <span class="badge bg-danger">Ended</span>
                            @endif
                        </td>

                        <td>
                            @if($data->status == 3)
                            <span class="badge bg-danger">Cancelled</span>
                            @else
                            @if($data->payment_status == 0)
                            <span class="badge bg-warning">Pending</span>
                            @elseif($data->payment_status == 1)
                            <span class="badge bg-success">Paid</span>
                            @else
                            <span class="badge bg-danger">Due</span>
                            @endif
                            @endif
                        </td>

                        <td>
                            @if($data->status == 2)
                            <button class="btn btn-secondary btn-sm disabled" title="Meeting Ended">
                                <i class="bi bi-camera-video"></i> Ended
                            </button>
                            @elseif($data->status == 0)
                            <button class="btn btn-secondary btn-sm disabled" title="Meeting Not Started">
                                <i class="bi bi-camera-video"></i> Pending
                            </button>
                            @elseif($data->status == 3)
                            <span class="badge bg-danger">Cancelled</span>
                            @else
                            <a href="{{ $data->join_url }}" target="_blank" class="btn btn-primary btn-sm"
                                title="Join Meeting">
                                <i class="bi bi-camera-video"></i> Join Meeting
                            </a>
                            @endif
                        </td>

                        <td>
                            <button 
                                class="btn btn-outline-primary btn-sm" 
                                {{ $data->status == 3 ||$data->status == 2 || $data->payment_status != 1 ? 'disabled' : '' }} 
                                onclick="copyLink('{{ auth()->user()->hasRole('Patient') ? $data->join_url : $data->start_url }}', '{{ $data->id }}')">
                                <i class="bi bi-link"></i> Copy Link
                            </button>   
                            <span id="copy-msg-{{ $data->id }}" class="text-success ms-2" style="display: none;">Copied!</span>
                        </td>

                        
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button"
                                    id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="actionsDropdown">
                                    @if($data->prescriptions->count() > 0)
                                    <li><a href="{{ route('appointments.prescription', $data->id)}}"
                                            class="dropdown-item">See Prescription</a></li>
                                    @endif
                                    @if($data->tests->count() > 0)
                                    <li><a href="{{ route('appointments.test', $data->id) }}" class="dropdown-item">See
                                            Test Report</a></li>
                                    @endif

                                    @if($data->payment_status == 2)
                                    <li>
                                        <a href="{{ route('appointments.due-checkout', ['id' => $data->id]) }}"
                                            class="dropdown-item text-success">Pay Now</a>
                                    </li>
                                    @endif

                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection


@push('scripts')
<script>
    function copyLink(link, id) {
        navigator.clipboard.writeText(link).then(() => {
            const copyMsg = document.getElementById(`copy-msg-${id}`);
            if (copyMsg) {
                copyMsg.style.display = 'inline';
                setTimeout(() => {
                    copyMsg.style.display = 'none';
                }, 2000);
            }
        }).catch(err => {
            console.error('Failed to copy link: ', err);
        });
    }
</script>
@endpush