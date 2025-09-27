@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Course Enrollment</h4>
                    <p class="mb-0 text-muted">Welcome {{ auth()->user()->name }}! Select a course to enroll.</p>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('enrollment.store') }}" id="enrollmentForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="course_name" class="form-label">Select Course</label>
                            <select class="form-control @error('course_name') is-invalid @enderror" 
                                    id="course_name" name="course_name" required>
                                <option value="">Choose a course...</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->title }}" data-price="{{ $course->price ?? 50 }}">
                                        {{ $course->title }} - ${{ number_format($course->price ?? 50, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Course Fee</label>
                            <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                   id="amount" name="amount" step="0.01" readonly required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select class="form-control @error('payment_method') is-invalid @enderror" 
                                    id="payment_method" name="payment_method" required>
                                <option value="">Select payment method...</option>
                                <option value="stripe">Credit/Debit Card (Stripe)</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="paypal">PayPal</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="transaction_id" class="form-label">Transaction ID</label>
                            <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" 
                                   id="transaction_id" name="transaction_id" 
                                   placeholder="Enter payment transaction ID" required>
                            @error('transaction_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <strong>Note:</strong> After payment, your enrollment will be reviewed by admin and you'll be assigned a teacher within 24-48 hours.
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Complete Enrollment & Payment
                        </button>
                        
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary ms-2">
                            Back to Dashboard
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('course_name').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || 0;
    document.getElementById('amount').value = price;
});
</script>
@endsection