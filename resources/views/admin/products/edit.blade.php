@extends('admin.layouts.app')
@section('title', 'Edit Produk')
@section('heading', 'Edit Produk')
@section('content')
<div class="content-card p-4">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.products.partials.form', ['product' => $product, 'categories' => $categories])
    </form>
</div>
@endsection
