@extends('admin.master')

@section('title', 'Add client')

@section('content')
    @include('admin.client.client._form', ['heading' => 'Add client'])
@endsection
