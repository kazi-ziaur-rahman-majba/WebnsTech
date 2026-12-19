@extends('admin.master')

@section('title', 'Edit client')

@section('content')
    @include('admin.client.client._form', ['heading' => 'Edit client'])
@endsection
