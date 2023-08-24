@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.dynamic_page_meta_tag')
@endpush
@section('main-section')
<!-- Breadcrumb -->
<!-- Breadcrumb -->
<div class="image-cover ed_detail_head lg" style="background:url(assets/img/ub.jpg);" data-overlay="8">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12 col-md-12">
        <div class="ed_detail_wrap light">
          <ul class="cources_facts_list">
            <li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
            <li class="facts-1"><a href="{{ url('exam/'.$exam->exam_slug.'/overview') }}">{{ $exam->exam_name }}</a>
            </li>
            <li class="facts-1">{{ $examtab->heading }}</>
            </li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">{{ $examtab->heading }}</h1>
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

        <div class="new-exam-page">

          <div class="new-exam-links arrow_middle">
            @foreach ($exam->getAllMasterTabs as $row)
            <div class="item singles_item">
              <a href="{{ url('exam/'.$exam->exam_slug.'/'.$row->tab_slug) }}">
                {{ $row->tab_name }}
                @if ($row->getAllChild->count()>0)
                <i class="fa fa-angle-down"></i>
                @endif
              </a>
              <ul>
                @if ($row->getAllChild->count()>0)
                @foreach ($row->getAllChild as $ct)
                <li><a href="{{ url('exam/'.$exam->exam_slug.'/'.$ct->tab_slug) }}">{{ $ct->tab_name }}</a></li>
                @endforeach
                @endif
              </ul>
            </div>
            @endforeach
          </div>

          <div class="sec-heading">
            <h2>{{ $examtab->heading }}</h2>
          </div>

          <div class="row align-items-center mb-3">
            @if ($examtab->author_id != null)
            <div class="col-8">
              <div class="new-author">
                <div class="img-div">
                  <img src="{{ userIcon($examtab->getUser->profile_picture??null) }}"
                    alt="{{ $examtab->getUser->name }}"><i class="fa fa-check-circle"></i>
                </div>
                <div class="cont-div">
                  <a href="#">{{ $examtab->getUser->name }} </a><span> Updated on - {{
                    getFormattedDate($examtab->updated_at,'M d, Y') }}</span>
                </div>
              </div>
            </div>
            @endif
            <div class="col-4">
              <!--a href="#" class="new-share">Share <i class="fa fa-share-alt"></i></a-->
              <div class="share-button">
                <div class="share-button__back">
                  <a class="share__link" href="#"><i class="ti-facebook share__icon"></i></a>
                  <a class="share__link" href="#"><i class="ti-twitter share__icon"></i></a>
                  <a class="share__link" href="#"><i class="ti-instagram share__icon"></i></a>
                  <a class="share__link" href="#"><i class="ti-linkedin share__icon"></i></a>
                </div>
                <div class="share-button__front">
                  <p class="share-button__text">Share <i class="fa fa-share-alt"></i></p>
                </div>
              </div>
            </div>
          </div>

          @if ($examtab->image_path!=null)
          <img src="{{ asset($examtab->image_path) }}">
          @endif

          <a href="#" class="big-center-btn">{{ $exam->exam_name }} Exam Pattern Guide</a>

          <div class="edu_wraper">

            {!! $examtab->description !!}

            <div id="accordionExample" class="accordion circullum">
              <div class="card mt-4 mb-4 shadow-0">
                <div id="headingOne" class="card-header border-0 pl-4 pr-4 bg-light">
                  <h3 class="mb-0"><a href="#" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false"
                      aria-controls="collapseOne" class="d-block position-relative text-dark collapsible-link ">Table of
                      Content</a></h3>
                </div>

                <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse">
                  <div class="card-body pl-4 pr-4 bg-light">

                    <div class="table-of-content">
                      <ul>

                        @foreach ($examtab->getAllMasterContent as $row)
                        <li><a href="#content{{ $row->id }}">{{ $row->heading }}</a>
                          @if ($row->getAllChild->count()>0)
                          <ul>
                            @foreach ($row->getAllChild as $ch)
                            <li><a href="#content{{ $ch->id }}">{{ $ch->heading }}</a></li>
                            @endforeach
                          </ul>
                          @endif
                        </li>
                        @endforeach

                      </ul>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            {!! $examtab->description2 !!}

            @foreach ($examtab->getAllMasterContent as $row)
            <div id="content{{ $row->id }}">
              <h2>{{ $row->heading }}</h2>
              {!! $row->description !!}
            </div>
            @if ($row->getAllChild->count()>0)
            @foreach ($row->getAllChild as $ch)
            <div id="content{{ $ch->id }}">
              <h3>{{ $ch->heading }}</h3>
              {!! $ch->description !!}
            </div>
            @endforeach
            @endif
            @endforeach

            <div id="Frequently-Asked-Questions" class="mt-3 card shadow-0 bg-light pt-4 pr-4 pl-4">
              <h3>Frequently Asked Questions</h3>
              <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 p-0">
                  <div class="container">
                    <div id="accordionExample" class="accordion circullum">
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne1" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne1" aria-expanded="false" aria-controls="faqcollapseOne1"
                              class="d-block position-relative collapsible-link py-1">What is the PTE exam?</a>
                          </div>
                        </div>
                        <div id="faqcollapseOne1" aria-labelledby="faqheadingOne1" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dfsdfsdfdsfsdf
                          </div>
                        </div>
                      </div>
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne2" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne2" aria-expanded="false" aria-controls="faqcollapseOne2"
                              class="d-block position-relative collapsible-link py-1">What is the full form of PTE
                              exam?</a></div>
                        </div>
                        <div id="faqcollapseOne2" aria-labelledby="faqheadingOne2" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dsfsdfsdfdsfdfs
                          </div>
                        </div>
                      </div>
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne3" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne3" aria-expanded="false" aria-controls="faqcollapseOne3"
                              class="d-block position-relative collapsible-link py-1">How to book the PTE exam with
                              a voucher?</a></div>
                        </div>
                        <div id="faqcollapseOne3" aria-labelledby="faqheadingOne2" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dsfsdfsdfdsfdfs
                          </div>
                        </div>
                      </div>
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne4" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne4" aria-expanded="false" aria-controls="faqcollapseOne4"
                              class="d-block position-relative collapsible-link py-1">How to clear the PTE exam?</a>
                          </div>
                        </div>
                        <div id="faqcollapseOne4" aria-labelledby="faqheadingOne2" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dsfsdfsdfdsfdfs
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div id="Popular-Study-Abroad-Destinations" class="mt-3">
              <h3>Popular Study Abroad Destinations</h3>

              <div class="row mt-3 arrow_slide three_slide arrow_middle">
                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in Canada</h4>
                      <a href="#" class="btn btn_apply w-100">Study in Canada</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in USA</h4>
                      <a href="#" class="btn btn_apply w-100">Study in USA</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in UK</h4>
                      <a href="#" class="btn btn_apply w-100">Study in UK</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in Malaysia</h4>
                      <a href="#" class="btn btn_apply w-100">Study in Malaysia</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in Russia</h4>
                      <a href="#" class="btn btn_apply w-100">Study in Russia</a>
                    </div>
                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-4">

        <div class="single_widgets widget_category">
          <h5 class="title">Important Exams</h5>
          <ul>
            @foreach ($exams as $row)
            <li>
              <a href="{{ url('exam/'.$row->exam_slug.'/overview') }}">
                {{ $row->exam_name }}<span><i class="ti-arrow-right"></i></span>
              </a>
            </li>
            @endforeach
          </ul>
        </div>

        <div class="single_widgets widget_category">
          <h5 class="title">Important Resources for {{ $exam->exam_name }} Exam</h5>
          <ul>
            @foreach ($exam->getAllTabsForSide as $row)
            <li><a href="{{ url('exam/'.$exam->exam_slug.'/'.$row->tab_slug) }}">{{ $row->tab_name }}<span><i
                    class="ti-arrow-right"></i></span></a></li>
            @endforeach
          </ul>
        </div>


      </div>

    </div>

  </div>
</section>
<!-- Content -->
<!-- Content -->
@endsection