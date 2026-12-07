@extends('layouts.admin')

@section('title', 'Edit Karyawan')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Karyawan')

@section('content')
    @include('admin.employees.form', ['employee' => $employee])
@endsection
