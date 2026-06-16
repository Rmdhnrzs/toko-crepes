@extends('admin.layouts.app')
@section('title', 'Tambah Produk')
@section('heading', 'Tambah Produk')
@section('content')
<div class="content-card p-4">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.products.partials.form', ['product' => $product, 'categories' => $categories])
    </form>
</div>
@endsection
