@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('heading', 'Tambah Menu')
@section('subheading', 'Lengkapi informasi menu baru yang akan ditampilkan.')

@section('content')
<div class="admin-card">
    <div class="admin-card-header"><h2 class="h6 fw-bold mb-0">Informasi menu</h2></div>
    <div class="admin-card-body">
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.menus._form', ['submitLabel' => 'Simpan Menu'])
        </form>
    </div>
</div>
@endsection
