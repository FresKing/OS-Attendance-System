@extends('layouts.admin')

@section('title', 'Tambah Karyawan')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Karyawan')

@section('content')
    @include('admin.employees.form', ['employee' => new \App\Models\Employee(['is_active' => true])])
@endsection
