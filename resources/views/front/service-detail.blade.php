@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.dynamic_page_meta_tag')
@endpush
@section('main-section')
<!-- Breadcrumb -->
<div class="image-cover ed_detail_head lg" style="background:url({{ url('/front/') }}/assets/img/ub.jpg);"
  data-overlay="8">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12 col-md-12">
        <div class="ed_detail_wrap light">
          <ul class="cources_facts_list">
            <li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
            <li class="facts-1"><a href="{{ url('/services/') }}">Services</a></li>
            <li class="facts-1">{{ $row->title }}</li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">{{ $row->title }}</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->
<!-- Content -->
<section class="bg-light pt-5 pb-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-md-8">
        <div class="card">
          <div class="card-body p-4">
            <div class="sec-heading">
              <h2>{{ $row->title }}</h2>
            </div>
            <hr>
            <img src="{{ asset($row->thumbnail_path) }}" class="img-fluid w-100 mb-3" alt="{{ $row->title }}">
          </div>
        </div>

        @foreach($servicecontent as $cont)
        <div class="card show-more-box-country">
          <div class="card-body p-4">
            @if($cont->title !=null)
            <h3>{{ $cont->title }}</h3>
            @endif
            {!! $cont->description !!}
          </div>
        </div>
        @endforeach
      </div>
      <!-- Sidebar -->
      <div class="col-lg-4 col-md-4">
        <div class="single_widgets widget_category">
          <h4 class="title">Related Services</h4>
          <ul>
            @foreach($services as $ser)
            <li><a href="{{ url($ser->slug) }}">{{ $ser->title }}<span><i class="ti-arrow-right"></i></span></a></li>
            @endforeach
          </ul>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- Content -->
@endsection