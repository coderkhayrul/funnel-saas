@extends('layouts.dashboard')

@section('title', 'Add Product')
@section('page-title', 'নতুন প্রোডাক্ট যোগ করুন')

@section('content')
    <form method="POST" action="{{ route('dashboard.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('dashboard.products._form', ['submitLabel' => 'Create Product'])
    </form>
@endsection
