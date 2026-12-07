@extends('layouts.admin')

@section('title', 'Edit Site')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Site')

@section('content')
    @include('admin.sites.form', ['site' => $site])
@endsection
