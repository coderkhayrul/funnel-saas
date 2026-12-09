@extends('layouts.dashboard')

@section('title', 'Edit Product')
@section('page-title', 'প্রোডাক্ট এডিট করুন')

@section('content')
    <form method="POST" action="{{ route('dashboard.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('dashboard.products._form', ['submitLabel' => 'Update Product'])
    </form>
@endsection
