@php
    $title = 'Page not found | '.config('firm.short_name');
    $description = 'The page you requested could not be found on the website of R.M. Amenya & Company Advocates.';
    $robots = 'noindex, follow';
    $canonical = rtrim(config('firm.public_url'), '/').request()->getPathInfo();
    $nav = '';
    $crumbs = [['Page not found']];
    $schemas = ['organization', 'web_page'];
@endphp
@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <h1>This page is not here.</h1>
      <p>The link may be outdated. Please use the menu, or go home and start again.</p>
    </div>
  </section>
  <section class="section">
    <div class="container center">
      <div class="btn-row" style="justify-content:center">
        <a class="btn btn--primary" href="{{ route('home') }}">Back to home</a>
        <a class="btn btn--ghost" href="{{ route('contact') }}">Contact us</a>
      </div>
    </div>
  </section>
@endsection
