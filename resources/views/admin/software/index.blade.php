@extends('admin.master')

@section('title', 'Add Software')

@section('content')
    @include('admin.software.form', ['software' => null, 'seo' => new \App\Models\Admin\PageSeo()])
@endsection
