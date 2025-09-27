@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <i class="fas fa-home"></i>
    <span>Home</span>
    <i class="fas fa-chevron-right"></i>
    <span>Dashboard</span>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h1>Admin Dashboard Test</h1>
                <p>If you can see this, the admin dashboard is working correctly!</p>
                <p>User: {{ Auth::user()->name }}</p>
                <p>Role: {{ Auth::user()->role }}</p>
            </div>
        </div>
    </div>
</div>
@endsection