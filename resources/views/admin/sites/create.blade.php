@extends('layouts.admin')

@section('title', 'Tambah Site')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Site')

@section('content')
    @include('admin.sites.form', ['site' => new \App\Models\Site(['is_active' => true])])
@endsection
