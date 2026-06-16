@extends('admin.layouts.app')
@section('title', 'Tambah Kategori')
@section('heading', 'Tambah Kategori')
@section('content')
<div class="content-card p-4"><form action="{{ route('admin.categories.store') }}" method="POST">@csrf @include('admin.categories.partials.form', ['category' => $category])</form></div>
@endsection
