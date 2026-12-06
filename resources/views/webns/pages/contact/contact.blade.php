@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    Contact Us
@endsection

@section('content')

    {{--   contact Form--}}
    <section >
        @include('webns.pages.contact.include.index')
    </section>

@endsection

