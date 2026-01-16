@extends('layouts.app')

@section('title', 'Kulino House - Crypto & Gaming')
@section('meta_description', 'Kulino House - Crypto & Gaming Ecosystem with Kulino House Coin and stylish gaming merchandise.')

@push('styles')
<style>
    /* Partnership marquee animation */
    @keyframes marquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .marquee-track {
      animation: marquee 28s linear infinite;
    }
    /* Card video aspect ratio similar to YouTube thumbnail */
    .video-thumb {
      aspect-ratio: 16 / 9;
    }
    /* Product card image aspect ratios - configurable via CRUD */
    .product-img-ratio-default {
      aspect-ratio: 4 / 5;
    }
    .product-img-ratio-square {
      aspect-ratio: 1 / 1;
    }
    .product-img-ratio-portrait {
      aspect-ratio: 9 / 16;
    }
    .product-img-ratio-landscape {
      aspect-ratio: 16 / 9;
    }
    .product-img-ratio-4-5 {
      aspect-ratio: 4 / 5;
    }
</style>
@endpush

@section('content')
  <!-- Global gradient overlay -->
  <div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-40 right-0 h-80 w-80 rounded-full bg-indigo-500/20 blur-3xl"></div>
    <div class="absolute -bottom-40 left-0 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>
  </div>

  <!-- NAVBAR -->
  @include('partials.navbar')

  <main class="mx-auto max-w-6xl px-4 pb-16 pt-6 lg:px-6 lg:pt-10">
    <!-- HERO SECTION -->
    @include('sections.hero')

    <!-- GAME LIST SECTION -->
    @include('sections.games')

    <!-- PRODUCT & MERCH SECTION -->
    @include('sections.products')

    <!-- NEWS / BLOG SECTION -->
    @include('sections.news')
  </main>

  <!-- FOOTER -->
  @include('partials.footer')

  <!-- CONNECT WALLET MODAL -->
  @include('modals.wallet')

  <!-- BUY PRODUCT MODAL -->
  @include('modals.buy-product')

  <!-- SPECIAL KULINO MERCH MODAL -->
  @include('modals.kulino-merch')
@endsection

@push('scripts')
<script src="{{ asset('js/alpine-app.js') }}"></script>
@endpush