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


<section class="min-sec">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12">
        <div class="sec-heading">
          <h2>IELTS Exam FAQs</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 p-0">
        <div class="container">
          <div id="accordionExample" class="accordion circullum">
                  <div class="card mb-0 shadow-0">
                    <div id="headingOne" class="card-header bg-white border-0 b-b pl-0 pr-4">
                      <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseOne"
                          aria-expanded="false" aria-controls="collapseOne"
                          class="d-block position-relative collapsible-link py-1">Ques. What Are The Graduate Admission
                          Requirements To Study In Canada?</a></div>
                    </div>
                    <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse">
                      <div class="card-body pt-3 pl-0 pr-0">
                        <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad
                          squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa
                          nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                          single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer
                          labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo.
                          Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably
                          haven't heard of them accusamus labore sustainable VHS.</p>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-0 shadow-0">
                    <div id="headingTwo" class="card-header bg-white border-0 b-b pl-0 pr-4">
                      <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseTwo"
                          aria-expanded="false" aria-controls="collapseTwo"
                          class="d-block position-relative collapsible-link py-1">Ques. What Are The Undergraduate
                          Admission Requirements To Study In Canada?</a></div>
                    </div>
                    <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample" class="collapse">
                      <div class="card-body pt-3 pl-0 pr-0">
                        <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad
                          squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa
                          nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                          single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer
                          labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo.
                          Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably
                          haven't heard of them accusamus labore sustainable VHS.</p>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-0 shadow-0">
                    <div id="headingThree" class="card-header bg-white border-0 b-b pl-0 pr-4">
                      <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseThree"
                          aria-expanded="false" aria-controls="collapseThree"
                          class="d-block position-relative collapsible-link py-1">Ques. What Are The Supporting
                          Documents Required For Admission To The Graduate Programs In Canada?</a></div>
                    </div>
                    <div id="collapseThree" aria-labelledby="headingThree" data-parent="#accordionExample"
                      class="collapse">
                      <div class="card-body pt-3 pl-0 pr-0">
                        <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad
                          squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa
                          nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                          single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer
                          labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo.
                          Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably
                          haven't heard of them accusamus labore sustainable VHS.</p>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-0 shadow-0">
                    <div id="headingFour" class="card-header bg-white border-0 b-b pl-0 pr-4">
                      <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseFour"
                          aria-expanded="false" aria-controls="collapseFour"
                          class="d-block position-relative collapsible-link py-1">Ques. What Is The Minimum GPA For
                          Admissions In Canada?</a></div>
                    </div>
                    <div id="collapseFour" aria-labelledby="headingFour" data-parent="#accordionExample"
                      class="collapse">
                      <div class="card-body pt-3 pl-0 pr-0">
                        <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad
                          squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa
                          nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                          single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer
                          labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo.
                          Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably
                          haven't heard of them accusamus labore sustainable VHS.</p>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-0 shadow-0">
                    <div id="headingFive" class="card-header bg-white border-0 b-b pl-0 pr-4">
                      <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseFive"
                          aria-expanded="false" aria-controls="collapseFive"
                          class="d-block position-relative collapsible-link py-1">Ques. Is IELTS Required To Study In
                          Canada?</a></div>
                    </div>
                    <div id="collapseFive" aria-labelledby="headingFive" data-parent="#accordionExample"
                      class="collapse">
                      <div class="card-body pt-3 pl-0 pr-0">
                        <p>Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad
                          squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa
                          nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                          single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer
                          labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo.
                          Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably
                          haven't heard of them accusamus labore sustainable VHS.</p>
                      </div>
                    </div>
                  </div>
                </div>
        </div>
      </div>
    </div>
  </div>
</section>




<section class="min-sec">
<div class="container">
<div class="row">
<div class="col-lg-12 col-md-12">
<div class="sec-heading">
<h2>Browse universities abroad</h2>
</div>
</div>

<div class="col-lg-4">
<div class="edu_cat_2 d-flex">
<a href="#">
<div class="edu_cat_icons">
<span class="pic-main"><img src="assets/img/content.png" class="img-fluid" alt=""></span>
</div>
<div class="edu_cat_data">
<h4 class="title">Universities in Canada</h4>
<ul class="meta">
<li class="video"><i class="ti-video-clapper"></i>150 Universities</li>
</ul>
</div>
</a>
</div>
</div>

</div>
</div>
</section>

<!-- Content -->
@endsection