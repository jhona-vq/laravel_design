
@extends('layouts.apps') {{-- or use 'layouts.app' if that's your main layout --}}

@section('content')
  <section class="container py-5">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="fw-bold">
  Great software is built with <span style="color: #FF00A1;">amazing developers</span>
</h1>

        <p class="mt-3 text-muted">
          We help build and manage a team of world-class developers to bring your vision to life.
        </p>
        <a href="#" class="btn btn-primary mt-3">Get Started</a>
      </div>
      
      <div class="col-md-6 text-center">
        <img src="{{ asset('image.png') }}" alt="Developer Illustration" class="img-fluid rounded">
      </div> {{-- ✅ This closing div was missing --}}
      
    </div>
  </section> {{-- ✅ This closing section tag was also missing --}}
@endsection
