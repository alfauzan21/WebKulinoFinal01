@extends('layouts.app')

@section('title', 'Kulino House - Crypto & Gaming')
@section('description', 'Kulino House - Crypto & Gaming Ecosystem with Kulino House Coin and stylish gaming merchandise.')

@section('content')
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

  <!-- MODALS -->
  @include('modals.wallet')
  @include('modals.buy-product')
  @include('modals.kulino-merch')
@endsection