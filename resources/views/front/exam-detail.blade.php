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
            <li class="facts-1"><a href="{{ url('/exams/') }}">Exams</a></li>
            <li class="facts-1">{{ $row->exam_name }}</li>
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
        <div class="sec-heading">
          <h2>{{ $row->title }}</h2>
        </div>
        <!-- Overview -->
        <div class="edu_wraper">
          <div class="show-more-box">
            <div class="text show-more-height">
              {!! $row->description !!}
            </div>
            <div class="show-more">(Show More)</div>
          </div>
        </div>
        <div id="accordionExample" class="accordion shadow circullum">
          @foreach($examcontent as $ec)
          <div class="card">
            <div id="headingOne{{ $ec->id }}" class="card-header bg-white shadow-sm border-0 pl-4 pr-4">
              <h6 class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                  data-target="#collapseOne{{ $ec->id }}" aria-expanded="true" aria-controls="collapseOne{{ $ec->id }}"
                  class="d-block position-relative text-dark collapsible-link py-2">{{ $ec->title }}</a></h6>
            </div>
            <div id="collapseOne{{ $ec->id }}" aria-labelledby="headingOne{{ $ec->id }}" data-parent="#accordionExample"
              class="collapse show">
              <div class="card-body pl-4 pr-4">
                {!! $ec->description !!}
              </div>
            </div>
          </div>
          @endforeach
        </div>

      </div>
      <!-- Sidebar -->
      <div class="col-lg-4 col-md-4">
        <div class="ed_view_box style_2">
          <div class="ed_author">
            <div class="ed_author_box">
              <h4>Related Exams</h4>
            </div>
          </div>
          @foreach($exams as $exam)
          <div class="learnup-list align-items-center">
            <div class="learnup-list-thumb"><a href="{{ $exam->exam_slug }}"><img
                  src="{{ asset($exam->thumbnail_path) }}" class="img-fluid" alt=""></a></div>
            <div class="learnup-list-caption ml-2">
              <h6><a href="{{ $exam->exam_slug }}">{{ $exam->exam_name }}</a></h6>
              <p class="mb-0" style="line-height:normal">{{ $exam->title }}</p>
            </div>
          </div>
          @endforeach
        </div>


      </div>
    </div>
  </div>
</section>
<!-- Content -->
@endsection