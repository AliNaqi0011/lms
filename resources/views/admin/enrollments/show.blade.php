@extends('layouts.app')

@section('title', 'Enrollment Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Enrollment #{{ $enrollment->id }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Student Information</h6>
                        <p><strong>Name:</strong> {{ $enrollment->user->name }}</p>
                        <p><strong>Email:</strong> {{ $enrollment->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Course Information</h6>
                        <p><strong>Course:</strong> {{ $enrollment->course->title }}</p>
                        <p><strong>Amount:</strong> ${{ number_format($enrollment->amount, 2) }}</p>
                        <p><strong>Paid:</strong> ${{ number_format($enrollment->paid_amount, 2) }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-label-warning">{{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection