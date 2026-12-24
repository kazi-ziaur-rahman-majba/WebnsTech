@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    Site Map
@endsection

@section('content')

    <section>
        <div class="container-fluid mb-3">
            <div class="row">
                <div class="col-md-12 p-0 text-center">
                    <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                        <p class="fw-900 text-uppercase heading-down-style">Get Link</p>
                        <p class="fw-900 top-contact text-capitalize heading-top-style">Sitemap</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a></li>
                                <li class="breadcrumb-item active">
                                    <span style="font-size: 14px; position: relative; z-index: 3;">
                                       Sitemap
                                    </span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <ul class="tree mx-auto">
                        <li>
                            <a class="btn btn-warning border-0" href="{{ route('home') }}">
                                Home
                            </a>
                            <ul>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('home') }}">
                                        Softwares
                                    </a>
                                </li>

                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('about') }}">
                                        About
                                    </a>
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('contact') }}">
                                        Contact
                                    </a>
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('career') }}">
                                        Career
                                    </a>
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('demo.request') }}">
                                        Get Demo
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    <ul class="tree mx-auto">
                        <li>
                            <a class="btn btn-warning border-0" href="#footer">
                                Footer
                            </a>
                            <ul>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('home.blog') }}">
                                        Blog
                                    </a>
{{--                                    <ul>--}}
{{--                                        <li>--}}
{{--                                            <a class="btn btn-warning border-0" href="#">--}}
{{--                                                Our history--}}
{{--                                            </a>--}}
{{--                                            <ul>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Founder--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                            </ul>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <a class="btn btn-warning border-0" href="#">--}}
{{--                                                Our board--}}
{{--                                            </a>--}}
{{--                                            <ul>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Brad Whiteman--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Cynthia Tolken--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                            </ul>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('events') }}">
                                        Events
                                    </a>
{{--                                    <ul>--}}
{{--                                        <li>--}}
{{--                                            <a class="btn btn-warning border-0" href="#">--}}
{{--                                                The Widget 2000™--}}
{{--                                            </a>--}}
{{--                                            <ul>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Order form--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                            </ul>--}}
{{--                                        </li>--}}
{{--                                        <li>--}}
{{--                                            <a class="btn btn-warning border-0" href="#">--}}
{{--                                                The McGuffin V2--}}
{{--                                            </a>--}}
{{--                                            <ul>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Order form--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                            </ul>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('gallery') }}">
                                        Gallery
                                    </a>
{{--                                    <ul>--}}
{{--                                        <li>--}}
{{--                                            <a class="btn btn-warning border-0" href="#">--}}
{{--                                                Social media--}}
{{--                                            </a>--}}
{{--                                            <ul>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Facebook--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                            </ul>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('home.support') }}">
                                        Support
                                    </a>
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('faq') }}">
                                        FAQ
                                    </a>
{{--                                    <ul>--}}
{{--                                        <li>--}}
{{--                                            <a class="btn btn-warning border-0" href="#">--}}
{{--                                                Social media--}}
{{--                                            </a>--}}
{{--                                            <ul>--}}
{{--                                                <li>--}}
{{--                                                    <a class="btn btn-warning border-0" href="#">--}}
{{--                                                        Facebook--}}
{{--                                                    </a>--}}
{{--                                                </li>--}}
{{--                                            </ul>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('home.sitemap') }}">
                                        Sitemap
                                    </a>
                                </li>
                                <li>
                                    <a class="btn btn-warning border-0" href="{{ route('home.error') }}">
                                        404 Error
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <style>

        /* It's supposed to look like a tree diagram */
        .tree, .tree ul, .tree li {
            list-style: none;
            margin: 0;
            padding: 0;
            position: relative;
        }

        .tree {
            margin: 0 0 1em;
            text-align: center;
        }
        .tree, .tree ul {
            display: table;
        }
        .tree ul {
            width: 100%;
        }
        .tree li {
            display: table-cell;
            padding: .5em 0;
            vertical-align: top;
        }
        /* _________ */
        .tree li:before {
            outline: solid 1px #666;
            content: "";
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
        }
        .tree li:first-child:before {left: 50%;}
        .tree li:last-child:before {right: 50%;}

        .tree code, .tree a {
            border: solid .1em #666;
            border-radius: .2em;
            display: inline-block;
            margin: 0 .2em .5em;
            padding: .15em .4em;
            position: relative;
            color: #515151;
        }

        /* | */
        .tree ul:before,
        .tree code:before,
        .tree a:before {
            outline: solid 1px #666;
            content: "";
            height: .5em;
            left: 50%;
            position: absolute;
        }
        .tree ul:before {
            top: -.5em;
        }
        .tree code:before,
        .tree a:before {
            top: -.50em;
        }

        /* The root node doesn't connect upwards */
        .tree > li {margin-top: 0;}
        .tree > li:before,
        .tree > li:after,
        .tree > li > code:before,
        .tree > li > a:before {
            outline: none;
        }

        @media (max-width: 620px) {
            .tree, .tree li { display: block; }
            .tree ul { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px; }
            .tree ul li { padding: 0; }
            .tree ul a { margin: 0; }
            .tree :is(ul, li, a)::before { content: none; }
        }
    </style>

@endsection
