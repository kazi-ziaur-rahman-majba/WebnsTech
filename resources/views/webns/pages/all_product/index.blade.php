@extends('webns.master')

@section('title', 'Software catalog | WEBNS Technology Ltd.')

@section('content')
    <main class="pl-page">
        @include('webns.pages.all_product.include.hero-section')
        <section class="pl-section pl-section-alt" id="catalog">
            <div class="container">
                @include('webns.pages.all_product.include.heading')
                @include('webns.pages.all_product.include.products')
            </div>
        </section>
        @include('webns.pages.all_product.include.contact')
    </main>
@endsection
