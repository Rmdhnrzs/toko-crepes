@extends('admin.layouts.app')
@section('title', 'Edit Kategori')
@section('heading', 'Edit Kategori')
@section('content')
<div class="content-card p-4"><form action="{{ route('admin.categories.update', $category) }}" method="POST">@csrf @method('PUT') @include('admin.categories.partials.form', ['category' => $category])</form></div>
@endsection
