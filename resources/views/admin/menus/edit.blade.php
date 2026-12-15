@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('heading', 'Edit Menu')
@section('subheading', 'Perbarui informasi sajian pilihan Anda.')

@section('content')
<div class="admin-card">
    <div class="admin-card-header"><h2 class="h6 fw-bold mb-0">Edit: {{ $menu->nama_menu }}</h2></div>
    <div class="admin-card-body">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.menus._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
</div>
@endsection
