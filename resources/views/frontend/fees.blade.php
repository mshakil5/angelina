@extends('frontend.layouts.master')

@section('content')



@php
    $bgImage = $banner && $banner->feature_image
        ? asset('images/banner/' . $banner->feature_image)
        : asset('resources/frontend/images/page-banner2.jpg');
@endphp


@if(isset($banner) && $banner?->status == 1)
<section class="breadcrumb-section text-center text-white d-flex align-items-center justify-content-center"
    style="background-image: url('{{ $bgImage }}');">
  <div class="container d-none">
    <h1 class="breadcrumb-title mb-3">Fees and Terms</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{route('home')}}" class="text-white text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Fees and Terms</li>
      </ol>
    </nav>
  </div>
</section>
@endif



<!-- Main content -->
<main class="content-wrap">
  <div class="container">

    {!! $fees->long_description !!}

    

    
    @if ($fees->image)
        <a href="{{ asset('images/master/' . $fees->image) }}"
           download
           class="btn btn-primary">
          <i class="fas fa-download"></i> Download Funding Policy
        </a>

        @else

        <a href="{{ asset('Funding policy ADC.pdf') }}" 
          download 
          class="btn btn-primary">
          <i class="fas fa-download"></i> Download Funding Policy
        </a>



    @endif


  </div>
</main>



@endsection

@section('script')

<script>
    $(document).ready(function() {
        let num1 = Math.floor(Math.random() * 10) + 1;
        let num2 = Math.floor(Math.random() * 10) + 1;
        let correctAnswer = num1 + num2;
        $('#captcha-question').text(`What is ${num1} + ${num2}? *`);

        $('.php-email-form').on('submit', function(e) {
            let userAnswer = parseInt($('#captcha-answer').val());
            if(userAnswer !== correctAnswer) {
                e.preventDefault();
                $('#captcha-error').removeClass('d-none').text('Incorrect answer');
            } else {
                $('#captcha-error').addClass('d-none');
                $('#sending-text').removeClass('d-none');
            }
        });
    });
</script>
@endsection