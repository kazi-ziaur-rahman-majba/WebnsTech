@extends('admin.master')

@section('title')
    Blog Preview
@endsection

@section('content')

    <section class="py-5">
        <!--breadcrumb-->
        <div class="d-flex justify-content-between">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">
                    <a href="{{ route('admin-blog.index') }}">Blog</a>
                </div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Blog Preview Page</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @php
                $permissionData = json_decode(Auth::user()->permission, true);
            @endphp
            @if($permissionData && isset($permissionData['blogs_all']['blogs']['blog_create']) && $permissionData['blogs_all']['blogs']['blog_create'] == 'blog_create')
                <div class="">
                    <a class="btn all-btn-same rounded-3" href="{{ route('admin-blog.create') }}">Add Blog</a>
                </div>
            @endif
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-muted">{{session('message')}}</p>

        <hr/>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-lg-12 py-3">
                            <div class="card p-4 border custom-left-shadow-light h-translatey-sm all-ts overflow-hidden" style="border-radius: 10px;">
                                <h3 class="pt-3 black-text">{{ $blog->title }}</h3>
                                <span class="d-flex">
                                            <hr style="width: 15px; margin-top: 13px !important;" />
                                            <p class="ps-2 text-color">{{ $blog->category->name }}</p>
                                        </span>
                                <img class="py-3 img-fluid" src="{{ asset( $blog->image) }}" alt="{{ $blog->alt }}" style="height: 400px; width: auto;" />
                                <span class="py-3">
                                            {!! $blog->description !!}
                                        </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

