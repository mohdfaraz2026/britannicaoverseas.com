@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.dynamic_page_meta_tag')
@endpush
@section('main-section')
<style>
  .sItems {
    width: 100%;
    height: 118px;
    overflow: auto;
    top: 0px;
  }

  .sItems ul {}

  .sItems ul li {
    border-bottom: 1px solid #eee;
    text-align: left
  }

  .sItems ul li.active {
    font-size: 15px;
    text-align: left;
    padding: 8px 15px;
    display: block;
    background: #ff57221c;
    color: #da0b4e;
    text-transform: uppercase;
    font-weight: 600;
  }

  .sItems ul li a {
    padding: 8px 15px;
    display: block
  }

  .sItems ul li a:hover {
    background: #da0b4e;
    color: #fff
  }
</style>
<!-- Content -->
<!-- ============================ Hero Banner  Start================================== -->
<div class="image-cover hero_banner hero-inner-2 shadow rlt" data-overlay="7">
  <div id="main-banner" class="arrow_slide one_slide-dots arrow_middle">
    <div class="singles_items" style="background:url({{ url('/front/') }}/assets/img/banner-2.jpg) no-repeat;"
      data-overlay="7"></div>
    <div class="singles_items" style="background:url({{ url('/front/') }}/assets/img/banner-3.jpg) no-repeat;"
      data-overlay="7"></div>
  </div>
  <div class="container text-center" style="position:absolute">
    <div class="hero-caption mb-2">
      <h1 class="big-header-capt cl_2 mb-0">Study in Canada</h1>
      <p>Study any topic, anytime. Explore thousands of courses for the lowest price ever!</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-9 col-md-12 col-sm-12">
        <div class="banner-search shadow_high">
          <div class="search_hero_wrapping">
            <div class="row">
              <div class="col-lg-10 col-md-10 col-sm-9 col-9 pr-0">
                <div class="form-group">
                  <div class="input-with-icon">
                    <input type="text" id="search" class="form-control"
                      placeholder="Search Universities and programs" />
                    <img src="{{ url('front/') }}/assets/img/search.svg" class="search-icon" alt="" />
                  </div>
                </div>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-3 pl-0 col-9">
                <div class="form-group none">
                  <a onclick="check()" href="javascript:void()" class="btn search-btn full-width">Search</a>
                </div>
              </div>
            </div>
            <div class="sItems" style="display:none">
              <ul class="sItemsUl">
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center mt-3">
      <div class="col-lg-7 col-md-12 col-sm-12">
        <div class="row align-items-center justify-content-center">
          <div class="col-lg-3 col-md-3 col-sm-3 text-white text-right d-none d-sm-inline-block pb-2 pr-0">Other
            Countries:</div>
          <div class="col-lg-7 col-md-6 col-sm-9 mini-btns pl-0">
            @foreach($destinations as $row)
            <a href="{{ url($row->destination_slug) }}">{{ $row->destination_name }}</a>
            @endforeach
            <a href="#" class="b-0 mb-0">10+ More</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center mt-3 mb-3">
      <div class="col-lg-9 col-md-12 col-sm-12">
        <a href="{{ url('/sign-up/?return_to=') }}" class="banner-center-btn">Need Help? Get 1 on 1 counselling</a>
      </div>
    </div>
  </div>
</div>
<!-- ============================ Hero Banner End ================================== -->
<section class="bg-light">
  <div class="container">
    <div class="edu_wraper mb-0">
      <div class="show-more-box-country">
        <div class="text show-more-height">
          <div class="sec-heading mb-2">
            <h2><span class="theme-cl">Study in {{ $destination->country }}:</span> {{ $destination->title }}</h2>
          </div>
          <div class="author">
            <div class="img-div">
              <img src="{{ url('front/') }}/assets/img/user-3.jpg" alt=""><i class="fa fa-check-circle"></i>
            </div>
            <div class="cont-div">
              <a href="author">Mohd Abdul Rafay</a><span>Updated on - Jan 5, 2023</span>
            </div>
          </div>
          {!! $destination->description !!}

<hr />       
          
<div class="row mt-4">
<div class="col-lg-12 col-md-12">
        <div class="sec-heading mb-0">
          <h2>Study In Canada FAQs</h2>
        </div>
      </div>
      
      <div class="col-lg-12 col-md-12 col-sm-12">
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
        <div class="show-more">(Show More)</div>
      </div>
    </div>
  </div>
  <div class="fuc">
    <div class="container">
      <div class="sec-heading mb-4">
        <h2>Top Places To <span class="theme-cl">Study In Canada</span></h2>
      </div>
      <div class="row five_slide arrow_middle">
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box justify-content-center">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>Vancouver <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>Toronto <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>London <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>Halifax <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>Winnipeg <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>Montreal <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
        <div class="item singles_item">
          <a href="all-city-university">
            <div class="fuc-box">
              <span><img src="{{ url('front/') }}/assets/img/city-icon.png"></span>
              <p>Edmonton <i class="fa fa-angle-right float-right"></i></p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<section>
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading">
          <div class="sec-heading">
            <h2>Top <span class="theme-cl">College Collections</span> Of Canada</h2>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 p-0">
        <div class="arrow_slide three_slide arrow_middle">
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d1.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title">Best Colleges for Data Science and Analytics in Canada</h4>
                <p>Check Details of Best colleges for Data Science and Analytics for ranking fees and admission details
                </p>
                <a href="all-city-university" class="btn btn-modern float-left mt-3 mb-4">View Colleges<span><i
                      class="ti-arrow-right"></i></span></a>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d2.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title">Best Colleges for Data Science and Analytics in Canada</h4>
                <p>Check Details of Best colleges for Data Science and Analytics for ranking fees and admission details
                </p>
                <a href="all-city-university" class="btn btn-modern float-left mt-3 mb-4">View Colleges<span><i
                      class="ti-arrow-right"></i></span></a>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d3.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title">Best Colleges for Data Science and Analytics in Canada</h4>
                <p>Check Details of Best colleges for Data Science and Analytics for ranking fees and admission details
                </p>
                <a href="all-city-university" class="btn btn-modern float-left mt-3 mb-4">View Colleges<span><i
                      class="ti-arrow-right"></i></span></a>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d4.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title">Best Colleges for Data Science and Analytics in Canada</h4>
                <p>Check Details of Best colleges for Data Science and Analytics for ranking fees and admission details
                </p>
                <a href="all-city-university" class="btn btn-modern float-left mt-3 mb-4">View Colleges<span><i
                      class="ti-arrow-right"></i></span></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading">
          <h2>Choose <span class="theme-cl">Your Favourite</span> Programme</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="45" viewBox="0 0 49 41" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M3.78 29.053v11.001c0 .39-.293.779-.781.779H1.535a.769.769 0 0 1-.781-.779V29.053c0-.39.293-.779.78-.779H3c.488.097.78.39.78.779Zm8.198-.682h-1.464c-.39 0-.78.292-.78.78v11c0 .39.292.78.78.78h1.464c.39 0 .781-.293.781-.78v-11c-.098-.488-.39-.78-.78-.78Zm8.882-7.983h-1.464c-.39 0-.78.292-.78.78V40.15c0 .39.292.78.78.78h1.464c.39 0 .781-.293.781-.78V21.167a.769.769 0 0 0-.78-.779Zm8.882-6.23h-1.464c-.39 0-.78.292-.78.779V40.15c0 .39.292.78.78.78h1.464c.39 0 .78-.293.78-.78V14.937c0-.487-.292-.78-.78-.78Zm8.98 6.23h-1.464c-.39 0-.781.292-.781.78V40.15c0 .39.292.78.78.78h1.465c.39 0 .78-.293.78-.78V21.167c-.097-.487-.39-.779-.78-.779Zm8.881-9.832H46.14c-.39 0-.78.292-.78.778v28.72c0 .39.292.779.78.779h1.464c.39 0 .781-.292.781-.779v-28.72c0-.389-.39-.778-.78-.778Z"
                  fill="#aaa"></path>
                <path
                  d="M46.823.625c-1.172 0-2.148.974-2.148 2.142 0 .487.098.876.39 1.168l-6.539 9.346c-.195-.097-.39-.097-.683-.097-.488 0-.976.195-1.366.487L31.01 9.679c0-.194.097-.292.097-.486 0-1.169-.976-2.142-2.147-2.142-1.171 0-2.147.973-2.147 2.142 0 .194 0 .389.098.584l-5.954 4.673c-.293-.098-.586-.195-.879-.195-1.17 0-2.147.974-2.147 2.142l-5.368 2.823c-.39-.292-.879-.487-1.367-.487-.78 0-1.464.487-1.854 1.071l-4.978-.779c-.195-.973-1.073-1.655-2.05-1.655-1.17 0-2.147.974-2.147 2.142s.976 2.142 2.147 2.142c.781 0 1.465-.487 1.855-1.07l4.978.778c.195.973 1.073 1.655 2.05 1.655 1.17 0 2.147-.974 2.147-2.142v-.292l5.173-2.726c.39.487.976.682 1.561.682 1.172 0 2.148-.974 2.148-2.142 0-.292-.098-.584-.196-.876l5.759-4.479c.293.195.78.39 1.171.39.488 0 .879-.195 1.27-.39l5.562 3.992v.39c0 1.168.976 2.141 2.148 2.141 1.171 0 2.147-.973 2.147-2.142 0-.39-.098-.779-.293-1.07l6.54-9.347c.195 0 .39.098.488.098 1.17 0 2.147-.974 2.147-2.142 0-1.46-.976-2.337-2.147-2.337Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>BUSINESS</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="40" viewBox="0 0 37 44" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M24.089 14.644V2.2h1.778V.422H11.644V2.2h1.778v12.444S.978 32.422.978 37.756c0 5.333 5.333 5.333 5.333 5.333H31.2s5.333 0 5.333-5.333c0-5.334-12.444-23.112-12.444-23.112ZM31.2 41.311H6.311c-.622 0-3.555-.178-3.555-3.555 0-3.467 7.466-15.378 12.088-22.045l.356-.444V2.289h7.111v12.978l.356.444c4.71 6.667 12.089 18.578 12.089 22.045 0 3.2-2.667 3.466-3.556 3.555Z"
                  fill="#aaa"></path>
                <path
                  d="M13.511 34.556c0 .977-.8 1.777-1.778 1.777-.977 0-1.777-.8-1.777-1.777 0-.978.8-1.778 1.777-1.778.978.089 1.778.8 1.778 1.778Zm8.267.177a2.39 2.39 0 0 0-2.4 2.4 2.39 2.39 0 0 0 2.4 2.4 2.39 2.39 0 0 0 2.4-2.4 2.39 2.39 0 0 0-2.4-2.4Zm-4.09-3.11a2.2 2.2 0 0 0-2.221 2.221 2.2 2.2 0 0 0 2.222 2.223 2.2 2.2 0 0 0 2.222-2.223c0-1.155-.978-2.222-2.222-2.222Zm2.845-3.912a3.281 3.281 0 0 0-3.289-3.289 3.281 3.281 0 0 0-3.288 3.29A3.281 3.281 0 0 0 17.244 31c1.867.089 3.29-1.422 3.29-3.289ZM24 26.2c-.978 0-1.778.8-1.778 1.778s.8 1.778 1.778 1.778 1.778-.8 1.778-1.778S24.978 26.2 24 26.2Zm-.978 4.8c-.622 0-1.155.533-1.155 1.156 0 .622.533 1.155 1.155 1.155s1.156-.533 1.156-1.155c0-.623-.534-1.156-1.156-1.156Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>Sciences</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="-499 921 80 80"
              xml:space="preserve">
              <style>
                .st0sst {
                  fill: #da0b4e
                }

                .st1sst {
                  fill: #aaa
                }
              </style>
              <path class="st0sst"
                d="M-459 980.5c-10.8 0-19.5-8.8-19.5-19.5 0-10.8 8.8-19.5 19.5-19.5 10.8 0 19.5 8.8 19.5 19.5 0 5.2-2 10-5.7 13.8-.1.2-.2.3-.3.4l-.1.1c-3.7 3.3-8.4 5.2-13.4 5.2zm-.1-5.6c.7 0 1.2.5 1.2 1.2v2.2c3.7-.2 7.2-1.6 10-4l-1.4-1.4c-.2-.2-.3-.5-.3-.8 0-.3.1-.6.3-.8.2-.2.5-.3.8-.3.3 0 .6.1.8.3l1.5 1.5c2.6-2.9 4.2-6.7 4.5-10.7h-2.3c-.7 0-1.2-.5-1.2-1.2s.5-1.2 1.2-1.2h2.2c-.3-3.7-1.8-7.2-4.4-10l-1.7 1.7c-.2.2-.5.3-.8.3-.3 0-.6-.1-.8-.3-.2-.2-.3-.5-.3-.8s.1-.6.3-.8l1.7-1.7c-2.8-2.4-6.4-3.9-10-4.1v2.5c0 .7-.5 1.2-1.2 1.2s-1.2-.5-1.2-1.2V944c-3.8.3-7.4 1.8-10.2 4.4l1.8 1.8c.5.5.5 1.2 0 1.7-.2.2-.5.3-.8.3-.3 0-.6-.1-.8-.3l-1.8-1.8c-2.3 2.7-3.7 6-4 9.5h2.4c.7 0 1.2.5 1.2 1.2s-.5 1.2-1.2 1.2h-2.5c.2 3.7 1.6 7.4 4.1 10.3l1.5-1.5c.2-.2.5-.3.8-.3.3 0 .6.1.8.3s.3.5.3.8c0 .3-.1.6-.3.8l-1.6 1.6c2.9 2.6 6.4 4.1 10.2 4.4V976c0-.2 0-.5.2-.7.3-.2.6-.4 1-.4z">
              </path>
              <path class="st0sst"
                d="M-459 980c-10.5 0-19-8.5-19-19s8.5-19 19-19 19 8.5 19 19c0 5.1-2 9.9-5.6 13.5v.1s0 .1-.1.1c0 0-.1.1-.2.1-3.7 3.4-8.3 5.2-13.1 5.2zm-.1-4.6c.3 0 .7.2.7.7v2.7h.2c4.1-.2 8-1.7 11-4.4l.2-.1-1.8-1.8c-.2-.2-.2-.7 0-.9.1-.1.2-.2.4-.2s.3.1.4.2l1.9 1.9.1-.1c3-3.2 4.7-7.4 4.9-11.8v-.2h-2.9c-.3 0-.7-.2-.7-.7 0-.3.2-.7.7-.7h2.8v-.2c-.2-4.1-2-8-4.8-11l-.1-.1-2.1 2.1c-.1.1-.2.2-.4.2s-.3-.1-.4-.2c-.2-.2-.2-.7 0-.9l2.1-2.1-.2-.1c-3-2.7-7-4.3-11-4.5h-.2v3c0 .3-.2.7-.7.7-.3 0-.7-.2-.7-.7v-3h-.2c-4.3.2-8.3 2-11.3 4.8l-.1.1 2.2 2.2c.2.2.2.7 0 .9-.1.1-.2.2-.4.2s-.3-.1-.4-.2l-2.2-2.2-.1.2c-2.6 2.9-4.2 6.6-4.4 10.6v.2h2.9c.3 0 .7.2.7.7 0 .3-.2.7-.7.7h-3v.2c.1 4.2 1.7 8.2 4.5 11.3l.1.2 2-2c.1-.1.2-.2.4-.2s.3.1.4.2.2.2.2.4-.1.3-.2.4l-2 2 .1.1c3.1 2.9 7 4.6 11.3 4.8h.2V976c-.1-.3.3-.6.6-.6z">
              </path>
              <path class="st0sst"
                d="m-452.2 969.7-10.7-4c-.2-.1-.6-.3-.7-.7l-4-10.6c-.1-.4 0-.9.3-1.2.2-.2.5-.3.8-.3h.3l10.7 4c.2.1.6.3.7.7l4 10.6c.1.4 0 .9-.3 1.2-.2.2-.5.3-.8.3h-.3zm-1.6-3.1-2.9-7.8-7.8-2.9 2.9 7.8 7.8 2.9z">
              </path>
              <path class="st0sst"
                d="M-451.8 969.2h-.2l-10.6-4c-.2-.1-.3-.2-.3-.3l-4-10.6c-.1-.2 0-.5.2-.7.1-.1.2-.2.4-.2h.2l10.6 4c.2.1.3.2.3.3l4 10.6c.1.2 0 .5-.2.7-.1.1-.3.2-.4.2zM-462 964l9.1 3.4-3.4-9.1-9.1-3.4 3.4 9.1z">
              </path>
              <path class="st1sst"
                d="M-472.1 992.6v-.2c-.4-.2-.7-.6-.7-1.1v-8c-7.7-4.8-12.5-13.3-12.5-22.4 0-9.1 4.8-17.7 12.6-22.4v-8.1c0-.7.5-1.2 1.2-1.2h24.6c.7 0 1.2.5 1.2 1.2v7.8c8 4.7 12.9 13.3 12.9 22.6 0 9.2-4.9 17.8-12.9 22.6v7.8c0 .7-.5 1.2-1.2 1.2h-25.2zm24.1-2.4v-5.5c-3.4 1.6-7.2 2.4-11 2.4-3.9 0-7.7-.9-11.4-2.6v5.6h22.4zm-11-53c-13.2 0-23.9 10.7-23.9 23.9S-472.2 985-459 985s23.9-10.7 23.9-23.9-10.7-23.9-23.9-23.9zm-11.3.3c3.5-1.7 7.3-2.5 11.3-2.5 3.8 0 7.5.8 11 2.4v-5.5h-22.3v5.6z">
              </path>
              <path class="st1sst"
                d="M-471.6 992c-.3 0-.7-.2-.7-.7v-8.2l-.1-.2c-7.7-4.7-12.4-13.1-12.4-22s4.7-17.4 12.5-22l.1-.1v-8.4c0-.3.2-.7.7-.7h24.6c.3 0 .7.2.7.7v8.1l.1.1c7.9 4.6 12.8 13.1 12.8 22.3 0 9.1-4.9 17.6-12.8 22.3l-.1.1v8.1c0 .3-.2.7-.7.7l-24.7-.1zm.7-1.3h23.4v-6.8l-.2.1c-3.5 1.7-7.4 2.6-11.3 2.6-4.1 0-8-1-11.7-2.8l-.2-.1v7zm11.9-54.1c-13.5 0-24.5 11-24.5 24.5s11 24.5 24.5 24.5 24.5-11 24.5-24.5c-.1-13.5-11-24.5-24.5-24.5zm-11.9 1.7.2-.1c3.7-1.9 7.6-2.8 11.7-2.8 3.9 0 7.8.9 11.3 2.6l.2.1v-6.8h-23.4v7z">
              </path>
            </svg>
            <span>Social Studies</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="45" viewBox="0 0 46 42" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M33.822 25.933c.8 0 1.6-.355 2.222-.889.623-.533.89-1.422.89-2.222s-.356-1.6-.89-2.222c-.622-.622-1.422-.889-2.222-.889s-1.6.356-2.222.889c-.622.622-.889 1.422-.889 2.222s.356 1.6.889 2.222c.533.534 1.333.89 2.222.89Zm-1.244-4.355c.355-.356.8-.534 1.244-.534.445 0 .89.178 1.245.534.355.355.533.8.533 1.244 0 .445-.178.89-.533 1.245-.623.622-1.778.622-2.49 0a1.755 1.755 0 0 1-.533-1.245c0-.533.178-.978.534-1.244ZM29.289 33.844c.8 0 1.6-.355 2.222-.888.622-.623.889-1.423.889-2.223 0-.8-.356-1.6-.889-2.222-.622-.622-1.422-.889-2.222-.889s-1.6.356-2.222.89c-.623.621-.89 1.421-.89 2.221s.356 1.6.89 2.223c.622.533 1.422.888 2.222.888Zm-1.156-4.355c.356-.356.8-.533 1.245-.533.444 0 .889.177 1.244.533.356.355.534.8.534 1.244 0 .445-.178.89-.534 1.245-.622.622-1.778.622-2.489 0a1.755 1.755 0 0 1-.533-1.245c0-.533.178-.977.533-1.244ZM19.244 32.867c-.622.622-.888 1.422-.888 2.222s.355 1.6.888 2.222c.623.622 1.423.889 2.223.889.8 0 1.6-.356 2.222-.889a3.112 3.112 0 0 0 0-4.444c-.622-.623-1.422-.89-2.222-.89-.89 0-1.69.267-2.223.89Zm3.378 3.466c-.622.623-1.778.623-2.489 0a1.755 1.755 0 0 1-.533-1.244c0-.445.178-.889.533-1.245.356-.355.8-.533 1.245-.533.444 0 .889.178 1.244.533.711.712.711 1.778 0 2.49ZM13.644 27.622c-.8 0-1.6.356-2.222.89-.622.621-.889 1.421-.889 2.221s.356 1.6.89 2.223c.621.622 1.421.888 2.221.888s1.6-.355 2.223-.888a3.112 3.112 0 0 0 0-4.445c-.623-.622-1.423-.889-2.223-.889Zm1.156 4.356c-.622.622-1.778.622-2.489 0a1.755 1.755 0 0 1-.533-1.245c0-.444.178-.889.533-1.244.356-.356.8-.533 1.245-.533.444 0 .888.177 1.244.533.711.711.711 1.778 0 2.489ZM11.244 20.422c-.622-.622-1.422-.889-2.222-.889s-1.6.356-2.222.89c-.622.621-.889 1.421-.889 2.221s.356 1.6.889 2.223c.622.622 1.422.889 2.222.889s1.6-.356 2.222-.89a3.112 3.112 0 0 0 0-4.444Zm-1.066 3.467c-.622.622-1.778.622-2.49 0a1.755 1.755 0 0 1-.532-1.245c0-.444.177-.888.533-1.244.355-.356.8-.533 1.244-.533.445 0 .89.177 1.245.533.71.711.71 1.778 0 2.489ZM16.756 9.222c-.8-.8-1.778-1.244-2.845-1.244-.8 0-1.511.266-2.044.8-1.245 1.244-1.067 3.378.444 4.889.8.8 1.778 1.244 2.845 1.244.8 0 1.51-.267 2.044-.8.622-.622.889-1.511.8-2.4-.089-.978-.533-1.778-1.244-2.489Zm-.534 3.911a1.54 1.54 0 0 1-1.066.445c-.623 0-1.334-.267-1.778-.8-.89-.89-1.067-2.222-.445-2.845A1.54 1.54 0 0 1 14 9.49c.622 0 1.333.267 1.778.8.444.444.71 1.067.8 1.6.089.444-.09.889-.356 1.244Z"
                  fill="#da0b4e"></path>
                <path
                  d="M45.467.511c-.178-.178-.445-.267-.623-.178l-3.2.711c-.177.09-1.333.356-1.866.89-.8.8-1.067 2.044-.711 3.11-.178 0-.445 0-.623.09l-5.066 4c-.178.088-.267.355-.267.533-.178 0-.355.089-.533.266l-3.111 3.378c-1.067.445-2.045 1.067-2.845 1.867a3.104 3.104 0 0 1-2.133.889c-.8 0-1.511-.267-2.133-.89-.623-.621-.89-1.421-.89-2.31v-.623c-.088-2.133-.977-4.088-2.488-5.6-1.6-1.6-3.645-2.488-5.956-2.488-1.778 0-3.378.533-4.8 1.51-.444.267-.8.623-1.066.89-.09.088-.178.266-.356.355V7l-.089.089c-7.822 7.822-7.822 20.444 0 28.267 3.733 3.822 8.8 5.866 14.133 5.866 5.334 0 10.4-2.044 14.134-5.866a19.922 19.922 0 0 0 5.866-14.49v-.177c-.088-2.133-.977-4.089-2.488-5.6-.8-.8-1.69-1.422-2.667-1.778l.089-.089c.178-.089.266-.355.266-.533.178 0 .356-.089.534-.267l4.089-5.066c.089-.178.177-.356.177-.534.356.09.623.178.978.178.8 0 1.6-.356 2.134-.889.355-.444.888-2.133 1.6-5.067.177-.088.088-.355-.09-.533ZM33.2 11.533l1.244 1.245-11.91 10.933-.356.089.089-.356 8.266-8.977 2.667-2.934Zm4.444 4.623c1.245 1.244 1.956 2.933 2.045 4.8v.177c0 4.978-1.867 9.69-5.422 13.245C30.8 37.844 26.089 39.8 21.11 39.8s-9.6-1.956-13.155-5.422c-7.2-7.2-7.29-18.934-.09-26.222.09 0 .09-.09.178-.09l.09-.088c.088-.09.177-.178.266-.267.267-.267.533-.533.889-.8a7.096 7.096 0 0 1 4-1.244c1.867 0 3.644.71 4.889 2.044 1.244 1.245 1.955 2.933 2.044 4.711v.534c0 1.155.445 2.31 1.245 3.2.8.8 1.955 1.244 3.11 1.244.445 0 .89-.089 1.334-.178l-4.889 5.334c-.089.088-.178.177-.178.355l-.266 1.6c0 .267 0 .445.178.622.088.09.177.09.177.178.09 0 .178.089.267.089h.089l1.6-.267c.089 0 .267-.089.355-.177l11.378-10.4c1.245.266 2.222.888 3.022 1.6ZM36.134 11l-1.245-1.244L38.8 6.644l.444.445L36.134 11Zm6.933-5.778c-.623.622-1.69.622-2.223 0-.622-.622-.622-1.689 0-2.31.178-.179.712-.356 1.156-.534l2.044-.445c-.355 1.6-.8 3.023-.977 3.29Z"
                  fill="#aaa"></path>
              </g>
            </svg>
            <span>ARTS</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="40" viewBox="0 0 41 49" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M26.359 23.594c2.966-1.844 4.97-5.13 4.97-8.896 0-.321 0-.642-.08-1.042h4.09a.89.89 0 0 0 .881-.882.89.89 0 0 0-.881-.881h-4.41l-2.165-8.897c-.24-.881-.721-1.603-1.523-2.003-.802-.481-1.684-.561-2.566-.32l-3.848 1.121L16.979.672a3.548 3.548 0 0 0-2.566.24 2.785 2.785 0 0 0-1.523 2.004l-2.245 8.896h-4.49a.89.89 0 0 0-.882.882c0 .48.401.882.882.882h4.089c0 .32-.08.64-.08 1.041 0 5.771 4.73 10.5 10.503 10.5 2.164.08 4.089-.481 5.692-1.523ZM15.455 2.515c.321-.16.722-.24 1.123-.08l4.089 1.203c.16.08.32.08.56 0l4.09-1.203c.4-.08.721-.08 1.122.08.32.16.561.481.642.882l2.004 8.415H12.729l2.165-8.415c0-.32.24-.641.561-.882Zm14.03 12.183c0 4.728-3.848 8.655-8.658 8.655-4.73 0-8.659-3.847-8.659-8.655 0-.321 0-.642.08-1.042h17.158c0 .4.08.721.08 1.042Z"
                  fill="#aaa"></path>
                <path
                  d="M33.495 32.57c-.08-.08-.16-.08-.16-.16-1.604-1.282-3.368-2.324-5.292-3.046-.08 0-.08-.08-.16-.08-2.005-.721-4.09-1.202-6.334-1.282-.16-.24-.401-.4-.722-.4-.32 0-.561.16-.722.4-2.244.08-4.329.56-6.333 1.282-.08 0-.08 0-.16.08-1.925.722-3.689 1.764-5.292 3.046-.08.08-.16.08-.16.16C3.67 36.257.782 41.787.782 48.038c0 .481.401.882.882.882a.89.89 0 0 0 .882-.882c0-4.969 2.005-9.457 5.292-12.743v12.743c.08.401.48.722.882.722.4 0 .801-.321.882-.722V33.692c1.042-.801 2.164-1.523 3.367-2.084v7.694c0 .481.4.882.882.882h13.63a.89.89 0 0 0 .881-.882v-7.694c1.203.561 2.325 1.283 3.368 2.084v14.346c.08.401.48.722.882.722.4 0 .801-.321.882-.722V35.295c3.287 3.286 5.291 7.774 5.291 12.743 0 .481.4.882.882.882a.89.89 0 0 0 .882-.882c.32-6.251-2.566-11.781-7.055-15.468Zm-6.815 5.77H14.894v-7.533a17.094 17.094 0 0 1 4.97-.962v2.405c0 .48.402.881.883.881a.89.89 0 0 0 .882-.881v-2.405c1.764.08 3.367.4 4.97.962v7.534h.08Zm1.844 4.65c0 .48-.401.88-.882.88h-7.537a.89.89 0 0 1-.881-.88c0-.482.4-.883.881-.883h7.537c.48-.08.882.321.882.882Zm-11.144 0c0 .48-.401.88-.882.88h-2.486a.89.89 0 0 1-.882-.88c0-.482.401-.883.882-.883h2.486c.48-.08.882.321.882.882Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>ENGINEERING</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="45" viewBox="0 0 43 44" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M42.279 11.74a.532.532 0 0 0-.485-.296c-.388-.098-.873.198-.873.593-.097.296-.29 1.086-.873 1.975l-.29.494L28.12 2.654l.485-.296c1.164-.691 1.94-.889 2.036-.889.388-.099.68-.494.582-.889a.806.806 0 0 0-.97-.592c-.096 0-11.151 3.061-9.115 19.259l.097.494h-.484c-.873-.099-1.746-.099-2.522-.099C5.333 19.642.388 27.84.194 28.235c-.194.296-.097.69.097.987 0 0 .097.099.194.099.29.198.873 0 1.067-.296.096-.198.581-.988 1.551-1.976l.29-.296 12.8 13.037-.29.296c-1.067.988-1.842 1.482-1.94 1.58-.387.198-.484.692-.29 1.087 0 .099.097.099.097.198.097.098.388.197.582.197.096 0 .29 0 .387-.099.388-.197 9.406-5.926 8.34-20.938v-.494l.485.099c1.357.198 2.618.296 3.878.296 12.8 0 15.128-9.481 15.128-9.481-.194-.395-.194-.593-.291-.79ZM20.267 32.779c-.582 1.778-1.455 3.457-2.425 4.938l-.775.988L4.46 25.864l.872-.691c1.455-1.087 3.103-1.877 4.849-2.568l.776-.296 9.6 9.777-.291.692Zm.872-3.457-.097.79-8.145-8.296.776-.099c2.327-.395 4.848-.494 7.466-.296h.291v.296c.194 2.667.097 5.235-.29 7.605Zm8.34-9.086c-1.94.197-4.17.098-6.497-.198h-.291v-.296c-.291-2.37-.388-4.642-.194-6.618l.097-1.382 8.242 8.395-1.357.099Zm8.63-3.754c-1.357 1.383-3.103 2.37-5.042 2.963l-.485.1-9.503-9.68.194-.494c.582-2.074 1.648-3.753 2.909-5.135l.582-.593 12.024 12.05-.679.79Z"
                  fill="#aaa"></path>
                <path
                  d="m16.97 38.506.29.296-.193.198-.873.889L3.297 26.852l1.067-1.087L16.97 38.506ZM39.66 14.31 27.83 2.358l-1.26 1.284L38.594 15.79l1.067-1.086.194-.198-.194-.197Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>MEDICINE</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="-499 921 80 80"
              xml:space="preserve">
              <style>
                .st0biological {
                  fill: #da0b4e
                }

                .st1biological {
                  fill: #aaa
                }
              </style>
              <path class="st0biological"
                d="M-458.9 970.8c-5.4 0-9.8-4.4-9.8-9.8s4.4-9.8 9.8-9.8 9.8 4.4 9.8 9.8-4.4 9.8-9.8 9.8zm0-17.1c-4 0-7.2 3.2-7.2 7.2s3.2 7.2 7.2 7.2 7.2-3.2 7.2-7.2-3.3-7.2-7.2-7.2z">
              </path>
              <path class="st0biological"
                d="M-458.9 970.3c5.1 0 9.3-4.2 9.3-9.3s-4.2-9.3-9.3-9.3c-5.1 0-9.3 4.2-9.3 9.3s4.2 9.3 9.3 9.3zm0-17.1c4.3 0 7.7 3.4 7.7 7.7 0 4.3-3.4 7.7-7.7 7.7-4.3 0-7.7-3.4-7.7-7.7 0-4.2 3.4-7.7 7.7-7.7z">
              </path>
              <path class="st0biological"
                d="M-458.9 984.8c-3.4 0-6.4-1.9-7.9-5-.9.3-1.9.5-2.9.5-2.3 0-4.6-.9-6.2-2.5-2.3-2.3-3.1-5.9-2-9-3-1.4-5-4.5-5-7.9 0-3.4 1.9-6.4 5-7.9-1.1-3.1-.3-6.7 2-9 1.6-1.6 3.8-2.6 6.1-2.6 1 0 2 .2 2.9.5 1.5-3 4.5-5 7.9-5 3.4 0 6.4 1.9 7.9 5 .9-.3 1.9-.5 2.9-.5 2.3 0 4.6.9 6.2 2.5 2.4 2.3 3.2 5.9 2 9 3 1.5 5 4.5 5 7.9 0 3.5-1.9 6.4-5 7.9 1.1 3.1.3 6.7-2 9-1.6 1.6-3.8 2.6-6.1 2.6-1 0-2-.2-2.9-.5-1.5 3-4.6 5-7.9 5zm-6.7-8.1.1.1c.3.2.6.4.7.8.7 2.7 3.1 4.5 5.8 4.5s5.1-1.8 5.8-4.5c.2-.5.5-.8.8-.9.2-.1.3-.1.5-.1.3 0 .5.1.7.2.9.5 1.9.8 3 .8 1.6 0 3.1-.6 4.2-1.8 1.9-1.9 2.3-4.9.9-7.2-.2-.3-.3-.7-.1-1.2v-.2c.2-.2.4-.6.8-.7 2.7-.7 4.5-3.1 4.5-5.8s-1.8-5.1-4.5-5.8c-.5-.2-.8-.5-.9-.8-.1-.4-.1-.8.1-1.2 1.4-2.3 1-5.3-.9-7.2-1.1-1.1-2.6-1.8-4.2-1.8-1.1 0-2.1.3-3 .8-.2.1-.4.2-.7.2-.2 0-.3 0-.5-.1h-.2c-.2-.2-.6-.4-.7-.8-.7-2.7-3.1-4.5-5.8-4.5s-5.1 1.8-5.8 4.5c-.2.5-.5.8-.8.9-.2.1-.3.1-.5.1-.3 0-.5-.1-.7-.2-.9-.5-1.9-.8-3-.8-1.6 0-3.1.6-4.2 1.8-1.9 1.9-2.3 4.9-.9 7.2.2.3.3.7.1 1.2v.2c-.2.2-.4.6-.8.7-2.7.7-4.5 3.1-4.5 5.8 0 2.8 1.9 5.2 4.4 5.7.5.2.8.5 1 .8.1.4.1.8-.1 1.2-1.4 2.3-1 5.3.9 7.2 1.1 1.1 2.6 1.8 4.2 1.8 1.1 0 2.1-.3 3-.8.3-.2.5-.2.7-.2.3 0 .4.1.6.1z">
              </path>
              <path class="st0biological"
                d="M-475.5 977.5c2.3 2.3 5.9 3 8.9 1.8 1.3 3.1 4.2 5.1 7.6 5.1 3.3 0 6.3-2.1 7.6-5.1 3 1.3 6.6.7 8.9-1.8 2.3-2.3 3-5.9 1.8-8.9 3.1-1.3 5.1-4.2 5.1-7.6 0-3.3-2.1-6.3-5.1-7.6 1.3-3 .7-6.6-1.8-8.9-2.3-2.3-5.9-3-8.9-1.8-1.3-3.1-4.2-5.1-7.6-5.1-3.3 0-6.3 2.1-7.6 5.1-3-1.3-6.6-.7-8.9 1.8-2.3 2.3-3 5.9-1.8 8.9-3.1 1.3-5.1 4.2-5.1 7.6 0 3.3 2.1 6.3 5.1 7.6-1.2 2.9-.5 6.5 1.8 8.9zm-5.2-16.6c0-2.9 2-5.5 4.8-6.3.3-.1.4-.3.6-.5.1-.3.1-.5-.1-.8-1.5-2.6-1.1-5.8 1-7.9 2.1-2.1 5.3-2.5 7.9-1 .3.2.5.2.8.1.3-.1.4-.3.5-.6.8-2.8 3.3-4.8 6.3-4.8s5.5 2 6.3 4.8c.1.3.3.4.5.6.3.1.5.1.8-.1 2.6-1.5 5.8-1.1 7.9 1 2.1 2.1 2.5 5.3 1 7.9-.2.3-.2.5-.1.8.1.3.3.4.6.5 2.8.8 4.8 3.3 4.8 6.3 0 2.9-2 5.5-4.8 6.3-.3.1-.4.3-.6.5-.1.3-.1.5.1.8 1.5 2.6 1.1 5.8-1 7.9-2.1 2.1-5.3 2.5-7.9 1-.3-.2-.5-.2-.8-.1-.3.1-.4.3-.5.6-.8 2.8-3.3 4.8-6.3 4.8s-5.5-2-6.3-4.8c-.1-.3-.3-.4-.5-.6-.1 0-.2-.1-.3-.1s-.3 0-.4.1c-2.6 1.5-5.8 1.1-7.9-1-2.1-2.1-2.5-5.3-1-7.9.2-.3.2-.5.1-.8-.1-.3-.3-.4-.6-.5-2.9-.6-4.9-3.2-4.9-6.2z">
              </path>
              <path class="st0biological"
                d="M-458.9 949.1c-.7 0-1.3-.6-1.3-1.3v-2.2c0-.7.6-1.3 1.3-1.3s1.3.6 1.3 1.3v2.2c0 .7-.6 1.3-1.3 1.3z">
              </path>
              <path class="st0biological"
                d="M-458.9 948.6c.4 0 .8-.3.8-.8v-2.2c0-.4-.3-.8-.8-.8-.4 0-.8.3-.8.8v2.2c-.1.5.4.8.8.8zM-468.2 953.1c-.4 0-.7-.1-.9-.4l-1.5-1.5c-.5-.5-.5-1.4 0-1.9.3-.3.6-.4.9-.4.3 0 .7.1.9.4l1.5 1.5c.3.3.4.6.4.9 0 .3-.1.7-.4.9-.2.3-.6.5-.9.5z">
              </path>
              <path class="st0biological"
                d="M-468.8 952.3c.2.2.3.3.6.3.2 0 .4-.1.6-.3.3-.3.3-.8 0-1.2l-1.5-1.5c-.3-.3-.8-.3-1.2 0-.3.3-.3.8 0 1.2l1.5 1.5zM-474.2 962.3c-.7 0-1.2-.5-1.3-1.3 0-.8.6-1.4 1.3-1.4h2.2c.7 0 1.3.6 1.3 1.3s-.6 1.3-1.3 1.3h-2.2z">
              </path>
              <path class="st0biological"
                d="M-474.2 961.8h2.2c.4 0 .8-.3.8-.8 0-.4-.3-.8-.8-.8h-2.2c-.4 0-.8.3-.8.8 0 .4.4.8.8.8zM-469.7 973c-.4 0-.7-.1-.9-.4-.3-.3-.4-.6-.4-.9 0-.3.1-.7.4-.9l1.5-1.5c.3-.3.6-.4.9-.4.3 0 .7.1.9.4s.4.6.4.9c0 .3-.1.7-.4.9l-1.5 1.5c-.2.3-.6.4-.9.4z">
              </path>
              <path class="st0biological"
                d="M-469.7 972.5c.2 0 .4-.1.6-.3l1.5-1.5c.3-.3.3-.8 0-1.2-.3-.3-.8-.3-1.2 0l-1.5 1.5c-.3.3-.3.8 0 1.2.2.2.4.3.6.3zM-458.9 977.5c-.7 0-1.3-.6-1.3-1.3V974c0-.7.6-1.3 1.3-1.3.7 0 1.3.6 1.3 1.3v2.2c0 .7-.6 1.3-1.3 1.3z">
              </path>
              <path class="st0biological"
                d="M-458.9 973.2c-.4 0-.8.3-.8.8v2.2c0 .4.3.8.8.8.4 0 .8-.3.8-.8V974c0-.4-.4-.8-.8-.8zM-448.1 973c-.4 0-.7-.1-.9-.4l-1.5-1.5c-.3-.3-.4-.6-.4-.9 0-.3.1-.7.4-.9s.6-.4.9-.4.7.1.9.4l1.5 1.5c.3.3.4.6.4.9 0 .3-.1.7-.4.9-.2.3-.6.4-.9.4z">
              </path>
              <path class="st0biological"
                d="M-449.1 969.6c-.3-.3-.8-.3-1.2 0-.3.3-.3.8 0 1.2l1.5 1.5c.2.2.3.3.6.3.2 0 .4-.1.6-.3.3-.3.3-.8 0-1.2l-1.5-1.5zM-445.8 962.3c-.8 0-1.3-.6-1.3-1.3 0-.7.6-1.3 1.3-1.3h2.2c.7 0 1.3.6 1.3 1.3s-.6 1.3-1.3 1.3h-2.2z">
              </path>
              <path class="st0biological"
                d="M-445.8 961.8h2.2c.4 0 .8-.3.8-.8 0-.4-.3-.8-.8-.8h-2.2c-.4 0-.8.3-.8.8 0 .4.3.8.8.8zM-449.6 953c-.4 0-.7-.1-.9-.4-.3-.3-.4-.6-.4-.9 0-.3.1-.7.4-.9l1.5-1.5c.3-.3.6-.4.9-.4.3 0 .7.1.9.4.5.5.5 1.4 0 1.9l-1.5 1.5c-.2.1-.6.3-.9.3z">
              </path>
              <path class="st0biological"
                d="M-449.6 952.5c.2 0 .4-.1.6-.3l1.5-1.5c.3-.3.3-.8 0-1.2-.3-.3-.8-.3-1.2 0l-1.5 1.5c-.3.3-.3.8 0 1.2.1.2.3.3.6.3z">
              </path>
              <path class="st1biological"
                d="M-458.9 994.1c-18.2 0-33.1-14.8-33.1-33.1s14.8-33.1 33.1-33.1c8.9 0 17.2 3.5 23.4 9.8 6.2 6.2 9.5 14.5 9.5 23.2 0 9.4-3.7 17.9-10.4 24.1h2.5c.7 0 1.3.6 1.3 1.3s-.6 1.3-1.3 1.3h-6c-.7 0-1.3-.6-1.3-1.3v-5.8c0-.8.6-1.3 1.3-1.3.7 0 1.3.6 1.3 1.3v3c6.4-5.7 10-13.9 10-22.6 0-16.8-13.6-30.4-30.4-30.4s-30.4 13.6-30.4 30.4 13.6 30.4 30.4 30.4c.7 0 1.3.6 1.3 1.3s-.5 1.5-1.2 1.5z">
              </path>
              <path class="st1biological"
                d="M-458.9 928.4c-18 0-32.6 14.6-32.6 32.6s14.6 32.6 32.6 32.6c.4 0 .8-.3.8-.8 0-.4-.3-.8-.8-.8-17 0-30.9-13.9-30.9-30.9s13.9-30.9 30.9-30.9 30.9 13.9 30.9 30.9c0 9.2-4 17.8-11 23.6v-4.1c0-.4-.3-.8-.8-.8s-.8.3-.8.8v5.8c0 .4.3.8.8.8h6c.4 0 .8-.3.8-.8 0-.4-.3-.8-.8-.8h-3.8c7.2-6.2 11.2-15 11.2-24.6.1-18-14.6-32.6-32.5-32.6z">
              </path>
            </svg>
            <span>BIOLOGY</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <defs>
                <style>
                  .cls-1ac,
                  .cls-2ac {
                    fill: none;
                    stroke-miterlimit: 10;
                    stroke-width: 2px
                  }

                  .cls-1ac {
                    stroke: #aaa
                  }

                  .cls-2ac {
                    stroke: #da0b4e
                  }
                </style>
              </defs>
              <rect class="cls-1ac" x="16.64" y="7.9" width="46.72" height="64.21" rx="3.02" ry="3.02"></rect>
              <path class="cls-1ac" d="M16.64 22.98h46.72"></path>
              <path class="cls-2ac"
                d="M23.93 34.1h12.05v10.1H23.93zM44.02 34.1h12.05v10.1H44.02zM23.93 52.32h12.05v10.1H23.93zM44.02 52.32h12.05v10.1H44.02z">
              </path>
            </svg>
            <span>Accounting</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <path
                d="M37.64 72.05a1.14 1.14 0 0 1-1.13-1.14v-5.23H26a7.3 7.3 0 0 1-7.29-7.3v-9.07h-6.08a1.12 1.12 0 0 1-1-.55 1.1 1.1 0 0 1 0-1.11l7.09-13.25v-1.57a24.88 24.88 0 1 1 42.97 17.08l-.23.24-.05 20.69a1.14 1.14 0 1 1-2.27 0V49.71a1.15 1.15 0 0 1 .45-.9l.1-.09A22.61 22.61 0 1 0 21 32.83v1.81a1.22 1.22 0 0 1-.13.53l-6.35 11.88h5.36A1.14 1.14 0 0 1 21 48.18v10.2a5 5 0 0 0 5 5h11.6a1.14 1.14 0 0 1 1.14 1.14v6.36a1.14 1.14 0 0 1-1.1 1.17Z"
                style="fill: #aaa;"></path>
              <path
                d="M46.09 43.83H45a9.57 9.57 0 0 1-8.64-10.43 8.21 8.21 0 0 1 7.92-7.4h.66a6.79 6.79 0 0 1 4.48 2.15 5.57 5.57 0 0 1 1.47 4.3 5.28 5.28 0 0 1-5.22 4.75h-.25a1.14 1.14 0 0 1-.76-.38 1.13 1.13 0 0 1 .85-1.82h.21a3 3 0 0 0 2.92-2.68c.21-2.34-1.86-3.81-3.91-4a3.55 3.55 0 0 0-.46 0 5.9 5.9 0 0 0-5.65 5.36 7.29 7.29 0 0 0 6.59 7.92h.86a9.39 9.39 0 0 0 6-2.17A9.26 9.26 0 0 0 55.41 33a11 11 0 0 0-2.73-8.43 12.39 12.39 0 0 0-8.2-4c-.41 0-.81-.06-1.21-.06-6.78 0-11.64 5.31-12.4 13.54a1.16 1.16 0 0 1-1.15 1h-.1a1.06 1.06 0 0 1-.74-.4 1.09 1.09 0 0 1-.26-.83c.85-9.33 6.75-15.59 14.67-15.59.46 0 .92 0 1.4.06a14.7 14.7 0 0 1 9.68 4.73 13.29 13.29 0 0 1 3.3 10.15 11.66 11.66 0 0 1-11.58 10.6Z"
                style="fill: #da0b4e;"></path>
            </svg>
            <span>Psychology</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="50" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <path
                d="M28.72 72.65a1.11 1.11 0 1 1 0-2.21H38.9v-13.2l-10.13-9.06-.15.06a12.87 12.87 0 0 1-1.75.12 12 12 0 0 1-8.7-3.64 12.23 12.23 0 0 1-3.06-11 .92.92 0 0 1 .22-.41l.11-.11a.93.93 0 0 1 .42-.23l.41-.08a13.28 13.28 0 0 1 2.18-.19 12 12 0 0 1 8.7 3.65 12.12 12.12 0 0 1 3.22 10v.27l8.57 7.63v-18h-.37a14 14 0 0 1-1.9-.29A14.5 14.5 0 0 1 26 17.61a14.74 14.74 0 0 1 6-8 14.44 14.44 0 0 1 7.87-2.29 15 15 0 0 1 2.68.24 14.36 14.36 0 0 1 8.33 4.83 14.67 14.67 0 0 1 3.47 9.42v1a14.53 14.53 0 0 1-11.12 13.13 16.33 16.33 0 0 1-1.77.3h-.35v25.39l8.59-7.73-.06-.17a12 12 0 0 1 14.51-13.41.91.91 0 0 1 .4.21l.1.1a.94.94 0 0 1 .24.43c0 .15.06.28.08.41a12 12 0 0 1-11.83 14.21 12.9 12.9 0 0 1-1.76-.12h-.23l-10.08 9.1v5.81H51a1.11 1.11 0 1 1 0 2.21Zm23.51-19.19h2.06l.39-.05c.45-.08.85-.17 1.22-.27.22-.07.44-.13.65-.21l.33-.12.15-.07a9.44 9.44 0 0 0 1.15-.58l.6-.38.29-.21.13-.09a11.84 11.84 0 0 0 .93-.84c.17-.17.34-.35.5-.53l.24-.28.12-.15a11 11 0 0 0 .71-1.09c.12-.2.23-.41.33-.62l.2-.43a10.77 10.77 0 0 0 .68-2.47v-1.04a9.66 9.66 0 0 0 0-1.35v-.32h-2.9c-.45.08-.85.17-1.21.27s-.44.13-.66.21l-.32.12-.16.06c-.43.2-.81.39-1.15.59l-.59.38-.29.2-.13.1a10.08 10.08 0 0 0-.94.84c-.17.17-.34.35-.5.53l-.24.28-.11.15a10.71 10.71 0 0 0-.71 1.06c-.12.2-.23.41-.33.61l-.15.32v.1a11.52 11.52 0 0 0-.4 1.15 10.45 10.45 0 0 0-.29 1.34v1.07a11.65 11.65 0 0 0 0 1.35v.33Zm-35.16-18a12.65 12.65 0 0 0 0 1.36v1.07a9.23 9.23 0 0 0 .27 1.22c.06.21.13.43.21.65l.12.32.06.16a11.13 11.13 0 0 0 .59 1.15c.12.2.24.4.38.6l.2.29.09.12a12.35 12.35 0 0 0 .84.94c.18.17.35.34.54.5l.27.23.11.09a11 11 0 0 0 1.14.75c.2.12.4.23.61.33l.32.15.14.06a9.71 9.71 0 0 0 1.11.38 12.24 12.24 0 0 0 1.29.29H26.75a9.47 9.47 0 0 0 1.07 0h.33v-.44a10.6 10.6 0 0 0 0-1.36c0-.22 0-.45-.05-.68v-.39a9.6 9.6 0 0 0-.18-1.25c-.06-.22-.13-.43-.21-.65a2.5 2.5 0 0 0-.12-.32l-.05-.13a11.64 11.64 0 0 0-.6-1.18c-.12-.2-.24-.4-.37-.6l-.2-.28-.12-.15a11.44 11.44 0 0 0-.82-.92l-.53-.5-.28-.23-.15-.12a10.16 10.16 0 0 0-1.09-.72c-.21-.12-.41-.23-.62-.33l-.31-.15-.15-.06a9.09 9.09 0 0 0-1.11-.38 11.1 11.1 0 0 0-1.33-.28h-1.35a9.47 9.47 0 0 0-1.07 0h-.33Zm10.52-14.88v.63a13.68 13.68 0 0 0 0 1.44c0 .25 0 .5.06.75v.1l.05.35a13.86 13.86 0 0 0 .81 2.79l.13.29.15.32c.11.21.22.42.34.63a12.9 12.9 0 0 0 .76 1.19l.28.38.55.64c.39.41.75.76 1.11 1.08l.39.33.17.13c.17.12.34.25.51.36.44.29.84.53 1.23.74s.49.25.75.37l.41.17c.49.19.95.33 1.38.45s1 .23 1.5.3h3.05l.54-.07c.26 0 .52-.09.77-.15a14 14 0 0 0 1.64-.48l.37-.14.18-.08c.22-.09.43-.19.64-.3a12.74 12.74 0 0 0 1.39-.8c.2-.14.39-.27.58-.42l.16-.12.29-.25a12.09 12.09 0 0 0 1.08-1l.45-.5.21-.26A13.48 13.48 0 0 0 51 27l.15-.33.06-.15c.08-.21.16-.42.23-.64a13.38 13.38 0 0 0 .38-1.34c.06-.26.11-.53.15-.8v-.32c.05-.54.08-1 .08-1.53V20.04a14.51 14.51 0 0 0-.47-1.94q-.15-.48-.33-.93l-.1-.17-.24-.52a15.82 15.82 0 0 0-1-1.68l-.28-.39-.11-.15c-.21-.26-.42-.5-.64-.74a13.17 13.17 0 0 0-1.41-1.32l-.15-.12-.39-.29c-.27-.18-.54-.36-.82-.52s-.57-.33-.86-.47l-.44-.22-.2-.09a13.92 13.92 0 0 0-2.35-.71l-.7-.13h-.3c-.41 0-.82-.07-1.23-.07h-.19a13.24 13.24 0 0 0-1.59.09l-.46.07a6 6 0 0 0-.61.12c-.42.1-.85.21-1.26.35l-.57.2-.28.11a13.65 13.65 0 0 0-2.18 1.19c-.19.13-.38.26-.56.4l-.24.19c-.3.25-.59.52-.87.79a11 11 0 0 0-.87.94l-.28.34-.27.37a13.68 13.68 0 0 0-1.23 2.14l-.16.38c-.07.19-.14.37-.2.56-.13.39-.25.78-.34 1.17a9.46 9.46 0 0 0-.23 1.18s-.04.36-.05.41Z"
                style="fill: #aaa;"></path>
              <path
                d="M41.73 30.09a.69.69 0 0 1-.53-.23l-5.7-6.6a.85.85 0 0 1-.22-.56v-.31a.77.77 0 0 1 .76-.76h3a4.35 4.35 0 0 0 .51 0 2.52 2.52 0 0 0 .65-.18 3.16 3.16 0 0 0 .56-.33 2.5 2.5 0 0 0 .46-.46 2.66 2.66 0 0 0 .33-.57.36.36 0 0 0 0-.11H36a.76.76 0 0 1 0-1.52h5.65a3.38 3.38 0 0 0-.11-.34 3.25 3.25 0 0 0-.33-.57 4 4 0 0 0-.46-.46 4 4 0 0 0-.57-.33 2.83 2.83 0 0 0-.65-.17H36a.78.78 0 0 1-.76-.76.73.73 0 0 1 .06-.3.77.77 0 0 1 .7-.53h9a.77.77 0 0 1 0 1.53h-2.59a3.84 3.84 0 0 1 .49.79 4 4 0 0 1 .34 1.1H45A.76.76 0 0 1 45 20h-1.79v.07a4 4 0 0 1-1.3 2.13 4.25 4.25 0 0 1-1.19.72 4 4 0 0 1-1.27.27h-2l4.85 5.61a.77.77 0 0 1 0 1.07.8.8 0 0 1-.57.22Z"
                style="fill: #da0b4e;"></path>
            </svg>
            <span>Finance</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="-387.7 916 80 80"
              xml:space="preserve">
              <style>
                .st0human {
                  fill: #da0b4e
                }

                .st1human {
                  fill: #6c89c2
                }
              </style>
              <path class="st0human"
                d="M-349 993.7c-19.9 0-36.4-15.6-37.6-35.5-1.2-20.7 14.7-38.6 35.4-39.8.8 0 1.5-.1 2.2-.1 19.9 0 36.4 15.6 37.6 35.5v.7l.7-1c.2-.3.5-.5.9-.5.2 0 .4.1.6.2.5.3.6 1 .3 1.4l-2.5 3.8-.3.3c-.2.1-.4.2-.6.2-.3 0-.7-.2-.9-.5l-2.5-3.8c-.3-.5-.2-1.1.3-1.4.2-.1.4-.2.6-.2.3 0 .7.2.9.5l.6.9-.1-.9c-1-14.2-10.4-26.5-23.8-31.2-3.8-1.3-7.8-2-11.8-2-15.1 0-28.7 9.6-33.7 23.9-3.1 9-2.6 18.7 1.5 27.3 4.1 8.6 11.4 15 20.4 18.2 3.8 1.3 7.8 2 11.8 2 15.1 0 28.7-9.6 33.7-23.9.2-.5.6-.7 1-.7.1 0 .3 0 .4.1.5.2.8.8.6 1.3-5.1 14.4-18.1 24.2-33.3 25.1-.9 0-1.6.1-2.4.1z">
              </path>
              <circle class="st0human" cx="-313.3" cy="963.1" r="1"></circle>
              <path class="st1human"
                d="M-349.2 955.7c-5.6 0-10.1-4.5-10.1-10.1s4.5-10.1 10.1-10.1 10.1 4.5 10.1 10.1-4.5 10.1-10.1 10.1zm0-18.4c-4.6 0-8.3 3.7-8.3 8.3 0 4.6 3.7 8.3 8.3 8.3 4.6 0 8.3-3.7 8.3-8.3 0-4.5-3.7-8.3-8.3-8.3z">
              </path>
              <path class="st1human"
                d="M-329.9 974.1h-38.5v-.9c0-10.6 8.6-19.3 19.3-19.3 10.6 0 19.3 8.6 19.3 19.3v.9zm-36.8-1.7h35c-.5-9.3-8.1-16.6-17.5-16.6-9.4-.1-17 7.3-17.5 16.6z">
              </path>
            </svg>
            <span>Humanities</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="55" viewBox="0 0 59 40" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M36.472 37.667c-.47-.824-3.637-6.236-.117-9.765.352-.353.469-.824.234-1.177-.117-.352-.586-.705-1.056-.705H1.976c-.587 0-1.056.47-1.056 1.058v11.295c0 .588.47 1.058 1.056 1.058h33.675c.586 0 1.056-.47 1.056-1.058 0-.236-.118-.471-.235-.706ZM2.445 37.43V28.02h31.68c-.704 1.294-.938 2.588-.938 4H9.25a.803.803 0 0 0-.822.823c0 .47.352.824.822.824h24.053c.235 1.53.704 2.94 1.173 3.882H2.445v-.118ZM1.86 24.137h33.674c.587 0 1.056-.47 1.056-1.059 0-.235-.117-.47-.234-.705-.47-.824-3.52-6.353-.118-9.765.352-.353.352-.824.235-1.177-.117-.353-.587-.706-1.056-.706H1.859c-.587 0-1.056.471-1.056 1.06v11.293c0 .589.469 1.06 1.056 1.06Zm.469-11.412h31.68c-.704 1.295-.939 2.589-.939 4H9.133a.803.803 0 0 0-.821.824c0 .47.352.824.821.824h24.054c.234 1.529.704 2.94 1.173 3.882H2.328v-9.53Z"
                  fill="#aaa"></path>
                <path
                  d="m58.53 33.667-8.917-32.47c-.117-.59-.821-.942-1.408-.824-.234.117-.469.235-.586.47-.587.706-5.163 5.177-9.387 2.706a.9.9 0 0 0-1.173.118c-.352.235-.47.706-.352 1.176l8.917 32.47c.117.589.821.942 1.29.824l10.795-2.94c.587-.236.939-.942.822-1.53Zm-11.146 2.706-8.33-30.589c1.407.353 2.815.236 3.989-.117l6.336 23.176c.117.47.586.706.938.588.47-.117.704-.588.587-.94L44.568 5.313c1.408-.589 2.581-1.53 3.52-2.236l8.448 30.942-9.152 2.353Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>Education</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <defs>
                <style>
                  .cls-2lan {
                    fill: #da0b4e
                  }
                </style>
              </defs>
              <path
                d="M28.74 72.21a1.13 1.13 0 0 1-1-.64 1.66 1.66 0 0 1-.1-.53V60.8H12.7a.86.86 0 0 1-.28-.08 1.14 1.14 0 0 1-.59-.71 2.45 2.45 0 0 1 0-.34V8.88a1.23 1.23 0 0 1 .07-.38 1.07 1.07 0 0 1 .64-.64 1.66 1.66 0 0 1 .44-.07h54.33l.22.06a1.09 1.09 0 0 1 .61.65 1.4 1.4 0 0 1 .07.45v50.76a1.17 1.17 0 0 1-.07.38 1.11 1.11 0 0 1-.64.65 1.66 1.66 0 0 1-.44.07H46L29.33 72l-.14.08a1 1 0 0 1-.38.11ZM13.93 58.63h14.81a1 1 0 0 1 .37.07 1.14 1.14 0 0 1 .64.65 1.62 1.62 0 0 1 .06.44v9.3l15.34-10.35.21-.08h20.71V10H13.93Z"
                style="fill: #aaa;"></path>
              <path class="cls-2lan"
                d="M45.54 51a1.15 1.15 0 0 1-.41-.08 1 1 0 0 1-.33-.2 1.15 1.15 0 0 1-.3-1.26 1.29 1.29 0 0 1 .41-.53l.29-.19.57-.4A23.38 23.38 0 0 0 48 46.51a21.3 21.3 0 0 0 1.86-2L51 43.12 49.63 42a25 25 0 0 1-3.7-4 17.58 17.58 0 0 1-1.12-1.75 3.63 3.63 0 0 1-.36-.78 1.17 1.17 0 0 1 .27-1 1.51 1.51 0 0 1 .28-.22 1.18 1.18 0 0 1 .5-.13h.31a1.13 1.13 0 0 1 .67.52l.39.7a19.71 19.71 0 0 0 3.53 4.33l1.79 1.69 1.06-2.24a28.27 28.27 0 0 0 2.14-6.31 30.25 30.25 0 0 0 .51-3.21l.22-2h-4.77c-2.92 0-5.89 0-8.83-.11a1.18 1.18 0 0 1-.47-.15 1.15 1.15 0 0 1-.47-1.38 1.45 1.45 0 0 1 .18-.32 1.4 1.4 0 0 1 .33-.27 1.33 1.33 0 0 1 .52-.13c1.88-.05 3.85-.08 5.82-.1h1.81V20.4a.92.92 0 0 1 0-.28 1.18 1.18 0 0 1 .59-.67 1.74 1.74 0 0 1 .38-.1h.16a1.3 1.3 0 0 1 .33.07 1.16 1.16 0 0 1 .64.68 1.43 1.43 0 0 1 .07.37v4.67h1.79q3 0 5.91.1a1 1 0 0 1 .41.13 1 1 0 0 1 .33.27 1.12 1.12 0 0 1 .2.33 1.13 1.13 0 0 1 .06.31 1.1 1.1 0 0 1-1.1 1.21h-1.78l-.14 1.63c0 .42-.08.83-.13 1.24s-.13 1-.22 1.46a31 31 0 0 1-3.07 9.24L54 42.57l1.44.89A30.93 30.93 0 0 0 58.23 45c.5.23 1 .45 1.5.64l.51.19.32.12h.09a1.11 1.11 0 0 1 .38.37 1.15 1.15 0 0 1 .14.32 1.17 1.17 0 0 1-.23 1 1 1 0 0 1-.26.23 1.12 1.12 0 0 1-.59.17h-.17a5.14 5.14 0 0 1-.63-.21A28.36 28.36 0 0 1 55.36 46c-.43-.24-.85-.5-1.27-.76l-1.35-.83-1 1.24a25.3 25.3 0 0 1-2.83 3 24.06 24.06 0 0 1-2.78 2.16 1.29 1.29 0 0 1-.57.19ZM37.8 48.09a1.12 1.12 0 0 1-.31-.05 1.14 1.14 0 0 1-.37-.18 1.35 1.35 0 0 1-.35-.45c-.59-1.31-1.21-2.7-1.82-4.1l-.48-1.11H23.56l-.48 1.11-1.75 4.1a1.29 1.29 0 0 1-.36.47 2.23 2.23 0 0 1-.31.15 1 1 0 0 1-.34.06 1.07 1.07 0 0 1-.74-.28 1.12 1.12 0 0 1-.26-.33 1.45 1.45 0 0 1-.11-.4 1.05 1.05 0 0 1 .08-.54c1.7-4.37 3.63-8.83 5.5-13.14l.27-.63c1-2.33 2-4.61 3-6.89a.81.81 0 0 1 .11-.2 1 1 0 0 1 .25-.27l.11-.08h.12a.85.85 0 0 1 .28-.08h.3a.63.63 0 0 1 .21.05l.1.05.15.08a.85.85 0 0 1 .26.24 1.64 1.64 0 0 1 .14.22c2 4.43 3.91 9 5.85 13.72l.73 1.76c.72 1.74 1.44 3.48 2.17 5.2a1.13 1.13 0 0 1-.61 1.43 1.06 1.06 0 0 1-.35.09ZM27.42 33.25l-.64 1.5-1.11 2.58-1.1 2.56h8.92l-4.4-10.61Z">
              </path>
            </svg>
            <span>Language</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <path
                d="M22.58 54.92a1.11 1.11 0 0 1-.78-.33 1.13 1.13 0 0 1 0-1.59l12.86-12.87a4 4 0 0 1 5.66 0l4.43 4.43a1.74 1.74 0 0 0 1.24.51 1.71 1.71 0 0 0 1.24-.52l12.83-12.83h-7a1.13 1.13 0 1 1 0-2.25h9.7a1.12 1.12 0 0 1 .44.09 1.09 1.09 0 0 1 .6.61 1.07 1.07 0 0 1 .09.43v9.71a1.13 1.13 0 0 1-2.25 0v-7L48.81 46.15a4.11 4.11 0 0 1-5.66 0l-4.42-4.43a1.77 1.77 0 0 0-1.24-.51 1.74 1.74 0 0 0-1.24.51L23.38 54.59a1.14 1.14 0 0 1-.8.33Z"
                style="fill: #da0b4e;"></path>
              <path
                d="M16.49 70a4.78 4.78 0 0 1-4.77-4.77V11.15a1.17 1.17 0 0 1 2.33 0v54.09a2.44 2.44 0 0 0 2.44 2.44h50.63a1.17 1.17 0 0 1 0 2.33Z"
                style="fill: #aaa;"></path>
            </svg>
            <span>Economics</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="-499 921 80 80"
              xml:space="preserve">
              <style>
                .st0math {
                  fill: #aaa
                }

                .st1math {
                  fill: #fff
                }

                .st2math {
                  fill: #da0b4e
                }
              </style>
              <path class="st0math"
                d="M-475 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-468.9 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.3-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-475 974c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-468.9 966.5h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.3.6-.6v-6c0-.3-.3-.6-.6-.6zm-.8 5.7h-4.3v-4.3h4.3v4.3zM-475 986.9c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-468.9 979.3h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.3-.3-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-462 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-456 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.2-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-462 974c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-456 966.5h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.3.6-.6v-6c0-.3-.2-.6-.6-.6zm-.8 5.7h-4.3v-4.3h4.3v4.3zM-462 986.9c-.1 0-.3 0-.4-.1-.4-.1-.5-.5-.5-.8v-6c0-.4.2-.6.4-.8l.1-.1h.1s.1-.1.2-.1h6c.1 0 .3 0 .4.1.3.2.5.5.5.8v6c0 .3-.2.6-.5.7-.2.1-.3.1-.4.1h-5.9zm4.9-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-455.7 979.3c-.1-.1-.2-.1-.2-.1h-6c-.1 0-.2.1-.2.1-.2.2-.3.3-.3.6v6c0 .2.1.4.3.5.1.1.2.1.2.1h6c.1 0 .2 0 .2-.1.2-.1.3-.2.3-.5v-6c0-.2-.2-.5-.3-.6zm-1.1 5.8h-4.3v-4.3h4.3v4.3zM-475 948.2c-.5 0-.9-.4-.9-.9V936c0-.5.4-.9.9-.9h31.8c.5 0 .9.4.9.9v11.4c0 .5-.4.9-.9.9H-475zm30.7-2.1v-9h-29.4v9h29.4z">
              </path>
              <path class="st0math"
                d="M-443.1 935.4H-475c-.3 0-.6.2-.6.6v11.4c0 .3.2.6.6.6h31.8c.3 0 .6-.2.6-.6V936c.1-.4-.2-.6-.5-.6zm-.9 11h-30v-9.6h30v9.6zM-449.2 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st0math"
                d="M-443.1 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.3-.6-.6-.6zm-.9 5.8h-4.3v-4.3h4.3v4.3zM-449.2 986.9c-.5 0-.9-.4-.9-.9v-19c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v19c0 .5-.4.9-.9.9h-6zm4.9-2.1v-16.5h-3.7v16.5h3.7z">
              </path>
              <path class="st0math"
                d="M-443.1 966.4h-6c-.3 0-.6.3-.6.6v19c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-19c0-.3-.3-.6-.6-.6zm-.9 18.6h-4.3v-17.1h4.3V985z">
              </path>
              <path class="st0math"
                d="M-480.2 993.7c-1.3 0-2.4-1.1-2.4-2.4v-60.7c0-1.3 1-2.4 2.4-2.4h42.5c1.3 0 2.4 1.1 2.4 2.4v60.7c0 1.3-1 2.4-2.4 2.4h-42.5zm0-63.3c-.2 0-.3.1-.3.3v60.7c0 .2.1.3.3.3h42.5c.2 0 .3-.1.3-.3v-60.7c0-.2-.1-.3-.3-.3h-42.5z">
              </path>
              <path class="st0math"
                d="M-437.8 928.6h-42.5c-1.2 0-2.1.9-2.1 2.1v60.7c0 1.2.9 2.1 2.1 2.1h42.5c1.2 0 2.1-.9 2.1-2.1v-60.7c0-1.2-.9-2.1-2.1-2.1zm.6 62.7c0 .3-.2.6-.6.6h-42.5c-.3 0-.6-.2-.6-.6v-60.7c0-.3.2-.6.6-.6h42.5c.3 0 .6.2.6.6v60.7z">
              </path>
              <path class="st1math"
                d="M-475 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-468.9 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.3-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-475 974c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-468.9 966.5h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.3.6-.6v-6c0-.3-.3-.6-.6-.6zm-.8 5.7h-4.3v-4.3h4.3v4.3zM-475 986.9c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-468.9 979.3h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.3-.3-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-462 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-456 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.2-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-462 974c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-456 966.5h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.3.6-.6v-6c0-.3-.2-.6-.6-.6zm-.8 5.7h-4.3v-4.3h4.3v4.3zM-462 986.9c-.1 0-.3 0-.4-.1-.4-.1-.5-.5-.5-.8v-6c0-.4.2-.6.4-.8l.1-.1h.1s.1-.1.2-.1h6c.1 0 .3 0 .4.1.3.2.5.5.5.8v6c0 .3-.2.6-.5.7-.2.1-.3.1-.4.1h-5.9zm4.9-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-455.7 979.3c-.1-.1-.2-.1-.2-.1h-6c-.1 0-.2.1-.2.1-.2.2-.3.3-.3.6v6c0 .2.1.4.3.5.1.1.2.1.2.1h6c.1 0 .2 0 .2-.1.2-.1.3-.2.3-.5v-6c0-.2-.2-.5-.3-.6zm-1.1 5.8h-4.3v-4.3h4.3v4.3zM-475 948.2c-.5 0-.9-.4-.9-.9V936c0-.5.4-.9.9-.9h31.8c.5 0 .9.4.9.9v11.4c0 .5-.4.9-.9.9H-475zm30.7-2.1v-9h-29.4v9h29.4z">
              </path>
              <path class="st1math"
                d="M-443.1 935.4H-475c-.3 0-.6.2-.6.6v11.4c0 .3.2.6.6.6h31.8c.3 0 .6-.2.6-.6V936c.1-.4-.2-.6-.5-.6zm-.9 11h-30v-9.6h30v9.6zM-449.2 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st1math"
                d="M-443.1 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.3-.6-.6-.6zm-.9 5.8h-4.3v-4.3h4.3v4.3zM-449.2 986.9c-.5 0-.9-.4-.9-.9v-19c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v19c0 .5-.4.9-.9.9h-6zm4.9-2.1v-16.5h-3.7v16.5h3.7z">
              </path>
              <path class="st1math"
                d="M-443.1 966.4h-6c-.3 0-.6.3-.6.6v19c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-19c0-.3-.3-.6-.6-.6zm-.9 18.6h-4.3v-17.1h4.3V985z">
              </path>
              <path class="st2math"
                d="M-475 948.2c-.5 0-.9-.4-.9-.9V936c0-.5.4-.9.9-.9h31.8c.5 0 .9.4.9.9v11.4c0 .5-.4.9-.9.9H-475zm30.7-2.1v-9h-29.4v9h29.4z">
              </path>
              <path class="st2math"
                d="M-443.1 935.4H-475c-.3 0-.6.2-.6.6v11.4c0 .3.2.6.6.6h31.8c.3 0 .6-.2.6-.6V936c.1-.4-.2-.6-.5-.6zm-.9 11h-30v-9.6h30v9.6zM-475 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-468.9 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.3-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-462 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-456 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.2-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-449.2 961.1c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-443.1 953.6h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.4-.3-.6-.6-.6zm-.9 5.8h-4.3v-4.3h4.3v4.3zM-475 974c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-468.9 966.5h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.3.6-.6v-6c0-.3-.3-.6-.6-.6zm-.8 5.7h-4.3v-4.3h4.3v4.3zM-462 974c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6zm4.9-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-456 966.5h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.3.6-.6v-6c0-.3-.2-.6-.6-.6zm-.8 5.7h-4.3v-4.3h4.3v4.3zM-449.2 986.9c-.5 0-.9-.4-.9-.9v-19c0-.5.4-.9.9-.9h6c.5 0 .9.4.9.9v19c0 .5-.4.9-.9.9h-6zm4.9-2.1v-16.5h-3.7v16.5h3.7z">
              </path>
              <path class="st2math"
                d="M-443.1 966.4h-6c-.3 0-.6.3-.6.6v19c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-19c0-.3-.3-.6-.6-.6zm-.9 18.6h-4.3v-17.1h4.3V985zM-475 986.9c-.5 0-.9-.4-.9-.9v-6c0-.5.4-.9.9-.9h6.1c.5 0 .9.4.9.9v6c0 .5-.4.9-.9.9h-6.1zm5-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-468.9 979.3h-6c-.3 0-.6.2-.6.6v6c0 .3.2.6.6.6h6c.3 0 .6-.2.6-.6v-6c0-.3-.3-.6-.6-.6zm-.8 5.8h-4.3v-4.3h4.3v4.3zM-462 986.9c-.1 0-.3 0-.4-.1-.4-.1-.5-.5-.5-.8v-6c0-.4.2-.6.4-.8l.1-.1h.1s.1-.1.2-.1h6c.1 0 .3 0 .4.1.3.2.5.5.5.8v6c0 .3-.2.6-.5.7-.2.1-.3.1-.4.1h-5.9zm4.9-2.1v-3.7h-3.7v3.7h3.7z">
              </path>
              <path class="st2math"
                d="M-455.7 979.3c-.1-.1-.2-.1-.2-.1h-6c-.1 0-.2.1-.2.1-.2.2-.3.3-.3.6v6c0 .2.1.4.3.5.1.1.2.1.2.1h6c.1 0 .2 0 .2-.1.2-.1.3-.2.3-.5v-6c0-.2-.2-.5-.3-.6zm-1.1 5.8h-4.3v-4.3h4.3v4.3z">
              </path>
            </svg>
            <span>Mathematics</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="50" xmlns="http://www.w3.org/2000/svg" height="50" viewBox="0 0 49.815 50">
              <g data-name="Group 4058">
                <path data-name="Union 14"
                  d="M5.482 41.381c-.129-.01-3.165-.2-4.326-1.949A9.1 9.1 0 0 1 0 35.24v-1.41h5.89V4.781a4.955 4.955 0 0 1 1.045-3.437 4.1 4.1 0 0 1 3.119-1.3C12.792-.025 25.5 0 35.676.033l2.964.01h.023A6.412 6.412 0 0 1 40.9.611a3.842 3.842 0 0 1 2.358 3.667v4.834a1.332 1.332 0 0 1-.312.963c-.544.675-1.676 1-3.457 1H35.92v11.544h-1.3V4.211a5.782 5.782 0 0 1 1.162-2.877h-.113C25.5 1.3 12.81 1.275 10.087 1.344a2.867 2.867 0 0 0-2.171.856 3.708 3.708 0 0 0-.729 2.495V33.83h14.972v1.3H1.3v.092a7.884 7.884 0 0 0 .94 3.5c.66.994 2.588 1.325 3.3 1.373h17.416v1.3ZM37.247 1.822v.006c-.9.377-1.265 1.926-1.33 2.485v5.465h3.569c1.866 0 2.4-.41 2.469-.551V4.278a2.555 2.555 0 0 0-1.612-2.49 5.2 5.2 0 0 0-1.724-.444 6.035 6.035 0 0 0-1.372.478ZM10.669 28.3a.651.651 0 0 1 0-1.3h15.264l-.833 1.3H10.669Zm0-10a.651.651 0 0 1 0-1.3h20.944a.651.651 0 0 1 0 1.3Zm0-10a.65.65 0 1 1 0-1.3h20.944a.65.65 0 0 1 0 1.3Z"
                  fill="#aaa"></path>
                <path data-name="Union 12"
                  d="M21.815 36a14 14 0 1 1 14 14 14 14 0 0 1-14-14Zm5.019-8.981a12.701 12.701 0 0 0 17.962 17.962 12.701 12.701 0 0 0-17.962-17.962ZM27.815 36a8 8 0 1 1 8 8 8 8 0 0 1-8-8Zm1.3 0a6.7 6.7 0 1 0 6.7-6.7 6.709 6.709 0 0 0-6.7 6.7Zm6.05 1.465v-5.038a.65.65 0 1 1 1.3 0v3.735h2.564a.65.65 0 1 1 0 1.3Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>History</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="-499 921 80 80"
              xml:space="preserve">
              <style>
                .st0natural {
                  fill: #6c89c2
                }

                .st1natural {
                  fill: #aaa
                }

                .st2natural {
                  fill: #fff
                }

                .st3natural {
                  fill: #da0b4e
                }
              </style>
              <path class="st0natural"
                d="M-459 987.5c-.5 0-1.1-.4-1.1-1.1v-2.8c-5.6-.5-9.9-5.4-9.9-11.1 0-7.4 7.8-15.6 10.1-17.9l.1-.1.1-.1c.1-.1.3-.2.5-.2s.5.1.7.3c.8.5 10.4 10.2 10.4 18 0 3-1.1 5.8-3.2 8-1.8 1.8-4.2 3-6.7 3.3v2.7c.1.4-.3 1-1 1z">
              </path>
              <path class="st0natural"
                d="M-448.3 972.5c0 2.9-1.1 5.6-3.1 7.7-1.8 1.8-4.1 2.9-6.6 3.2h-.2v3c0 .4-.3.7-.7.7-.4 0-.7-.3-.7-.7v-3.1h-.2c-5.5-.5-9.7-5.2-9.7-10.8 0-8.1 9.6-17.3 10.1-17.7.2-.1.3-.2.5-.2s.4.1.5.2c.4.4 10.1 9.9 10.1 17.7z">
              </path>
              <path class="st1natural"
                d="M-467 995.5c-10.2-3.5-17-13-17-23.6 0-10.7 7.1-20.5 17.3-23.8v-15.4c-1.4-.4-2.4-1.7-2.4-3.1 0-1.8 1.4-3.2 3.2-3.2h13.7c1.8 0 3.2 1.4 3.2 3.2 0 1.5-1 2.7-2.4 3.1v15.4c10.2 3.3 17.2 13 17.1 23.8 0 10.6-6.8 20.1-16.9 23.6H-467zm15.7-2c9.2-3.2 15.3-11.9 15.2-21.6 0-10.2-6.8-19.2-16.6-22-.4-.1-.7-.5-.7-1v-17.1c0-.7.5-1.1 1.1-1.1h.3c.6 0 1.2-.6 1.2-1.2 0-.8-.6-1.2-1.2-1.2h-13.7c-.6 0-1.2.6-1.2 1.2 0 .8.6 1.2 1.2 1.2h.3c.7 0 1.1.5 1.1 1.1V949c0 .4-.3.8-.7 1-9.8 2.8-16.6 11.8-16.6 22 0 9.7 6.1 18.3 15.3 21.6h15z">
              </path>
              <path class="st1natural"
                d="m-451.4 948.4-.1-15.9h.1c1.4-.3 2.3-1.5 2.3-2.8 0-1.6-1.3-2.9-2.9-2.9h-13.7c-1.6 0-2.9 1.3-2.9 2.9 0 1.4 1 2.5 2.3 2.8h.1v15.9h-.1c-10.1 3.2-17.2 12.8-17.2 23.5 0 10.5 6.6 19.8 16.7 23.3H-450.8c9.9-3.5 16.7-12.7 16.7-23.3-.2-10.6-7.2-20.3-17.3-23.5zm.2 45.5h-15.3c-9.3-3.3-15.6-12.1-15.6-21.9 0-10.3 6.9-19.5 16.8-22.3.3-.1.5-.4.5-.6V932c0-.4-.3-.7-.7-.7h-.3c-.8 0-1.5-.6-1.5-1.5 0-.8.7-1.5 1.5-1.5h13.7c.8 0 1.5.6 1.5 1.5 0 .8-.7 1.5-1.5 1.5h-.3c-.4 0-.7.3-.7.7v17c0 .3.2.5.5.6 9.9 2.8 16.8 12 16.8 22.3.1 9.9-6 18.7-15.4 22z">
              </path>
              <path class="st2natural"
                d="M-459 987.5c-.5 0-1.1-.4-1.1-1.1v-2.8c-5.6-.5-9.9-5.4-9.9-11.1 0-7.4 7.8-15.6 10.1-17.9l.1-.1.1-.1c.1-.1.3-.2.5-.2s.5.1.7.3c.8.5 10.4 10.2 10.4 18 0 3-1.1 5.8-3.2 8-1.8 1.8-4.2 3-6.7 3.3v2.7c.1.4-.3 1-1 1z">
              </path>
              <path class="st2natural"
                d="M-448.3 972.5c0 2.9-1.1 5.6-3.1 7.7-1.8 1.8-4.1 2.9-6.6 3.2h-.2v3c0 .4-.3.7-.7.7-.4 0-.7-.3-.7-.7v-3.1h-.2c-5.5-.5-9.7-5.2-9.7-10.8 0-8.1 9.6-17.3 10.1-17.7.2-.1.3-.2.5-.2s.4.1.5.2c.4.4 10.1 9.9 10.1 17.7z">
              </path>
              <path class="st3natural"
                d="M-458.8 987.4c-.7 0-1.1-.5-1.1-1.1v-2.7c-5.6-.5-9.9-5.4-9.9-11.1 0-7.5 7.8-15.6 10.1-17.9.2-.2.5-.3.8-.3s.5.1.7.3c1.7 1.7 10.2 10.5 10.4 17.9 0 3-1.1 5.8-3.2 8-1.9 1.9-4.3 3.1-6.7 3.3v2.7c0 .5-.6.9-1.1.9zm.9-5.8c1.9-.2 3.7-1.1 5.3-2.6 1.7-1.8 2.6-4.1 2.5-6.5v-.8l-7.8 7.3v2.6zm-9.8-10v.8c0 4.7 3.3 8.6 7.8 9.1V979l-7.8-7.4zm7.8 4.6v-6.5l-5.2-5c-.9 1.5-1.6 3-2 4.4l7.2 7.1zm2.1 0 7.3-6.9c-.4-1.2-1.1-2.7-2.1-4.4l-5.2 5v6.3zm-2.1-9.2v-9.2l-.1.2c-1.1 1.3-2.7 3.1-4 5.1l4.1 3.9zm2.1 0 4.1-3.9c-1.6-2.5-3.3-4.4-4.1-5.2v9.1z">
              </path>
              <path class="st3natural"
                d="M-458.4 954.7c-.1-.1-.3-.2-.5-.2s-.4.1-.5.2c-.4.4-10.1 9.6-10.1 17.7 0 5.6 4.3 10.4 9.7 10.8h.2v3c0 .4.3.7.7.7.4 0 .7-.3.7-.7v-3h.2c2.5-.2 4.8-1.4 6.6-3.2 2-2.1 3.1-4.8 3.1-7.7 0-7.6-9.7-17.1-10.1-17.6zm-6 8.2c1.5-2.4 3.4-4.4 4.6-5.7l.3-.3v10.8l-4.9-4.6v-.2zm4.8 19h-.2c-4.7-.5-8.3-4.6-8.3-9.5 0-.4 0-.8.1-1.2v-.4l8.4 7.9v3.2zm-7.9-12.5c.5-1.6 1.2-3.3 2.2-4.9l.1-.2 5.6 5.4v7.4l-7.9-7.7zm9.4-12.5.3.4c1.2 1.3 2.9 3.4 4.5 5.7l.1.1-4.8 4.6v-10.8zm0 12.7 5.6-5.4.1.2c1 1.7 1.8 3.4 2.3 4.8v.1l-8 7.6v-7.3zm5.7 9.6c-1.5 1.5-3.5 2.5-5.6 2.7h-.2v-3.1l8.4-7.9v.4c.1.4.1.8.1 1.2 0 2.5-1 4.9-2.7 6.7z">
              </path>
            </svg>
            <span>Chemistry</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="60" viewBox="0 0 63 38" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M41.915 17.342v5.476l-.371.498c-.619.87-.743 2.115-.248 3.11a2.884 2.884 0 0 0 2.599 1.618h11.632a2.884 2.884 0 0 0 2.599-1.617c.495-.996.371-2.116-.248-3.111l-.37-.498v-16.8l.37-.498c.62-.871.743-2.116.248-3.111A2.884 2.884 0 0 0 55.527.79H43.895a2.884 2.884 0 0 0-2.599 1.618c-.495.995-.37 2.115.248 3.111l.371.498v5.475H26.199c-.371-.622-.99-.995-1.609-.995H4.42c-1.857 0-3.59 1.369-3.96 3.11-.248 1.12.123 2.365.742 3.236a3.944 3.944 0 0 0 2.97 1.37h20.295c.742 0 1.36-.374 1.608-.996l15.84.124ZM43.029 3.28c.124-.373.495-.498.866-.498h11.632c.371 0 .743.25.866.498.124.373.124.747-.123.996l-.248.373h-7.3c-.496 0-.99.498-.99.995 0 .498.37.996.99.996h6.805v15.556h-6.806c-.495 0-.99.497-.99.995s.371.996.99.996h7.301l.248.373c.247.249.247.622.123.996-.123.373-.495.497-.866.497H43.895c-.371 0-.742-.249-.866-.497-.124-.374-.124-.747.124-.996l.247-.373h1.485c.495 0 .99-.498.99-.996s-.495-.995-.99-.995h-.99V6.64h.99c.495 0 .99-.498.99-.996 0-.497-.495-.995-.99-.995H43.4l-.247-.373c-.248-.25-.248-.623-.124-.996Zm-1.114 12.071H26.447V13.36h15.468v1.991Zm-37.62.996a1.76 1.76 0 0 1-1.484-.747c-.371-.498-.495-.996-.371-1.618.123-.87.99-1.493 1.98-1.493h20.17v3.858H4.296Z"
                  fill="#aaa"></path>
                <path
                  d="M59.363 31.902H40.06c-1.609 0-2.846 1.37-2.846 2.862v1.867c0 .622.495 1.12 1.113 1.12H61.22c.618 0 1.113-.498 1.113-1.12v-1.867c-.123-1.617-1.36-2.862-2.97-2.862Zm.99 3.858H39.07v-.996c0-.497.371-.995.99-.995h19.304c.495 0 .99.498.99.995v.996Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>Law</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <path
                d="M40 68.39c-3.83 0-7.38-3.06-10-8.6a4.78 4.78 0 0 1-.28-.61l-.1-.21-.89.12a27.25 27.25 0 0 1-3.23.22c-4.47 0-7.72-1.39-9.39-4-2.08-3.23-1.42-7.87 1.84-13 .4-.65.85-1.3 1.42-2.06l.13-.18-.14-.19c-.49-.65-1-1.34-1.41-2.05C14.68 32.58 14 28 16.1 24.71c1.68-2.63 4.92-4 9.39-4a24.73 24.73 0 0 1 3.24.22c.25 0 .45.05.65.09h.24l.38-.82c2.6-5.54 6.15-8.59 10-8.59s7.38 3.06 10 8.6a6.65 6.65 0 0 1 .27.61l.1.21.9-.12a26.12 26.12 0 0 1 3.21-.22c4.49 0 7.74 1.39 9.42 4C66 28 65.32 32.58 62 37.76c-.4.64-.87 1.31-1.42 2.05l-.14.19.15.19c.49.66 1 1.35 1.41 2.05 3.26 5.18 3.91 9.81 1.84 13-1.67 2.63-4.92 4-9.4 4a23.09 23.09 0 0 1-3.21-.22L50.6 59h-.24l-.36.8c-2.62 5.54-6.17 8.59-10 8.59ZM31.81 59C34 63.73 37 66.43 40 66.43s6-2.72 8.22-7.47l.15-.31-.26.16v-.29h-.09a43.6 43.6 0 0 1-7.91-2.7h-.12a45.11 45.11 0 0 1-8 2.73l-.52.12.36.39ZM59 41.88a46.13 46.13 0 0 1-5.49 5.39l-.06.09a46.65 46.65 0 0 1-2.16 9.35l-.15.42h.44a23.3 23.3 0 0 0 2.94.2c3.73 0 6.49-1.11 7.77-3.12 1.62-2.53.94-6.52-1.85-11-.29-.47-.6-.92-.91-1.38l-.23-.33Zm-38.5 0c-.32.46-.64.93-.92 1.38-2.8 4.43-3.47 8.43-1.86 11 1.28 2 4.05 3.12 7.8 3.12a23.59 23.59 0 0 0 2.94-.19h.26v-.27a48.24 48.24 0 0 1-2.16-9.39v-.11A48 48 0 0 1 21 41.87l-.26-.3Zm8.45 8a41.51 41.51 0 0 0 1.78 6.6l.09.25.26-.05A38.88 38.88 0 0 0 37 54.87l.63-.25-.6-.31c-1.56-.82-3.08-1.71-4.53-2.63-1-.64-2-1.34-3.07-2.1l-.64-.47Zm21.61-.31c-1 .73-2 1.44-3.08 2.11-1.47.93-3 1.81-4.52 2.62l-.61.31.64.25a40.88 40.88 0 0 0 5.92 1.82l.26.05.1-.25A42.31 42.31 0 0 0 51 49.89l.15-.77ZM39.85 26.48A54.51 54.51 0 0 0 33.56 30a53.8 53.8 0 0 0-5.05 3.63l-.07.09a58.38 58.38 0 0 0 0 12.49v.11A56.55 56.55 0 0 0 33.56 50a59.17 59.17 0 0 0 6.29 3.48h.14A54.52 54.52 0 0 0 46.41 50a53.8 53.8 0 0 0 5.05-3.63l.07-.09a58.18 58.18 0 0 0 .38-6.28 57.83 57.83 0 0 0-.33-6.2v-.11A60.76 60.76 0 0 0 46.41 30a59.17 59.17 0 0 0-6.29-3.48h-.13Zm13.9 9.79c.08 1.23.12 2.48.12 3.73s0 2.5-.12 3.73v.78l.57-.54a43.87 43.87 0 0 0 3.58-3.77l.1-.2-.16-.2a43.87 43.87 0 0 0-3.56-3.8l-.57-.54Zm-28-.24a42.37 42.37 0 0 0-3.58 3.77L22 40l.17.2a41.12 41.12 0 0 0 3.55 3.8l.57.54-.05-.78c-.07-1.23-.11-2.49-.11-3.73s0-2.5.11-3.73l.05-.78Zm25.5-12.77a45.46 45.46 0 0 1 2.14 9.27v.11A46.17 46.17 0 0 1 59 38.12l.26.3.23-.33c.32-.45.64-.92.92-1.38 2.8-4.43 3.47-8.42 1.86-10.95-1.28-2-4-3.11-7.79-3.11a23.47 23.47 0 0 0-2.94.19h-.44Zm-25.72-.62c-3.74 0-6.51 1.1-7.79 3.12-1.62 2.53-.95 6.52 1.85 11 .26.43.57.88.93 1.37l.23.32.25-.3a47.66 47.66 0 0 1 5.49-5.38l.07-.09a46.23 46.23 0 0 1 2.16-9.36l.15-.41h-.44a23.44 23.44 0 0 0-2.9-.27Zm23.37.67a39.23 39.23 0 0 0-5.9 1.82l-.64.25.62.32c1.44.73 3 1.61 4.52 2.61 1.06.68 2.1 1.39 3.07 2.11l.64.47-.21-.78a41.23 41.23 0 0 0-1.78-6.6l-.09-.25Zm-18.17.2a41.51 41.51 0 0 0-1.73 6.6l-.14.77.63-.46c1-.72 2-1.43 3.07-2.11 1.48-.93 3-1.81 4.53-2.62l.61-.31-.7-.25a40.88 40.88 0 0 0-5.92-1.82h-.27Zm1.12-2h.09a43.68 43.68 0 0 1 7.92 2.7h.13a45.11 45.11 0 0 1 8-2.73l.57-.14-.39-.34C46 16.26 43 13.57 40 13.57s-6 2.72-8.23 7.43l-.15.32.26-.17Z"
                style="fill: #aaa;"></path>
              <path
                d="M40 44.79A4.79 4.79 0 1 1 44.79 40 4.8 4.8 0 0 1 40 44.79Zm0-7.62A2.83 2.83 0 1 0 42.83 40 2.84 2.84 0 0 0 40 37.17Z"
                style="fill: #da0b4e;"></path>
            </svg>
            <span>Physics</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="45" xmlns="http://www.w3.org/2000/svg" height="46.002" viewBox="0 0 49.79 46.002">
              <g data-name="Group 4060">
                <path data-name="Union 15"
                  d="M8.653 42.753a9.4 9.4 0 0 1-.5-3.262 45.38 45.38 0 0 0-.317-4.287 2.9 2.9 0 0 0-.936-2.098c-.84-.608-2.291-.3-3.57-.041a11.359 11.359 0 0 1-1.905.289h-.041A1.259 1.259 0 0 1 .3 32.791c-.332-.5-.64-1.563.521-5.071.6-1.814 1.308-3.424 1.337-3.49l1.189.523c-.007.018-.736 1.679-1.322 3.465-.978 2.986-.713 3.723-.652 3.836h.015a10.2 10.2 0 0 0 1.673-.261c1.543-.32 3.292-.678 4.595.259a4.043 4.043 0 0 1 1.465 3c.252 2.137.294 3.443.325 4.4a8.2 8.2 0 0 0 .434 2.883 3.175 3.175 0 0 0 2.672 2.369h.052a13.476 13.476 0 0 0 3.174-1.898 82.437 82.437 0 0 0 1.9-1.337l-1.37-1.178a1.8 1.8 0 0 1-.448-1.237 6.038 6.038 0 0 1 1.1-3.215c.925-1.507 4.4-8.018 7.293-13.474l-.014-.022.038-.024c2.25-4.239 4.136-7.831 4.179-7.913l1.151.606c-.162.309-1.807 3.444-3.821 7.247a15.382 15.382 0 0 0 1.486 1.608 17.132 17.132 0 0 0 5.892 3.628c2.706-3.46 4.89-6.261 4.943-6.329l1.025.8c-.129.164-12.918 16.568-15.095 19.2-1.125 1.36-2.143 2.055-3.028 2.068h-.026a1.418 1.418 0 0 1-.908-.3l-1.253-.681a92.703 92.703 0 0 1-2.383 1.684c-2.97 2.024-3.5 2.051-3.757 2.063h-.115a4.437 4.437 0 0 1-3.914-3.247Zm9.418-6.23c-1.2 1.953-.895 2.734-.827 2.861l1.678 1.439 1.941 1.057.04.045a.212.212 0 0 0 .08.012c.252 0 .934-.246 2.053-1.6 1.186-1.435 5.558-7 9.289-11.772a18.182 18.182 0 0 1-7.2-5.062c-2.836 5.354-6.133 11.519-7.055 13.021Z"
                  fill="#aaa"></path>
                <g data-name="Group 4059" fill="#da0b4e">
                  <path data-name="Ellipse 168"
                    d="M38.79 1.3a9.7 9.7 0 1 0 9.7 9.7 9.711 9.711 0 0 0-9.7-9.7m0-1.3a11 11 0 1 1-11 11 11 11 0 0 1 11-11Z">
                  </path>
                  <path data-name="Path 6785"
                    d="M48.212 16.662a26.465 26.465 0 0 1-9.207-2.693 18.354 18.354 0 0 1-5.384-4.2 13.932 13.932 0 0 1-3.119-5.633l.638-.137.633-.139a12.941 12.941 0 0 0 2.878 5.113 17.158 17.158 0 0 0 5 3.865 25.3 25.3 0 0 0 8.708 2.529Z">
                  </path>
                </g>
              </g>
            </svg>
            <span>Journalism</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">
              <defs>
                <style>
                  .cls-1biote {
                    fill: #da0b4e
                  }
                </style>
              </defs>
              <path class="cls-1biote"
                d="M28.3 18.76a1.13 1.13 0 0 1 0-2.25h23.4a1.13 1.13 0 0 1 0 2.25ZM32.68 27.1a1.13 1.13 0 1 1 0-2.25h14.64A1.1 1.1 0 0 1 48.38 26a1.15 1.15 0 0 1-1.13 1.12Z">
              </path>
              <path
                d="M58.67 69.1a1.15 1.15 0 0 1-1.12-1.1c0-14-8.37-26.79-17.55-26.79S22.45 54 22.45 68a1.13 1.13 0 0 1-2.25 0c0-10.84 5.51-24.2 14.74-28-9.23-3.78-14.74-17.14-14.74-28a1.13 1.13 0 0 1 2.25 0c0 14 8.37 26.79 17.55 26.79S57.55 26 57.55 12a1.13 1.13 0 0 1 2.25 0c0 10.84-5.51 24.2-14.74 28 9.23 3.78 14.74 17.14 14.74 28a1.15 1.15 0 0 1-1.13 1.1Z"
                style="fill: #aaa;"></path>
              <path class="cls-1biote"
                d="M28.3 63.49a1.13 1.13 0 0 1 0-2.25h23.4a1.13 1.13 0 0 1 0 2.25ZM32.68 55.15a1.13 1.13 0 1 1 0-2.25h14.64a1.13 1.13 0 1 1 0 2.25Z">
              </path>
            </svg>
            <span>Biotechnology</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="35" viewBox="0 0 41 49" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M40.741 45.375a8.906 8.906 0 0 0-5.772-7.774c1.443-5.21 1.683-10.82.721-16.35-.802-4.408-2.165-7.453-2.485-8.014l3.367-3.366c.401-.401.642-1.042.642-1.683 0-.642-.321-1.203-.802-1.603A24.425 24.425 0 0 0 20.698.895a24.425 24.425 0 0 0-15.715 5.69c-.48.4-.721.961-.801 1.603 0 .64.24 1.202.641 1.683l3.448 3.446c-.401.721-1.684 3.687-2.486 7.934-.962 5.45-.721 11.14.722 16.27C3.22 38.723.814 41.769.654 45.375v.561c0 .16 0 .24.08.32.32 1.283 1.443 2.245 2.806 2.245h34.155c1.363 0 2.485-.962 2.806-2.244.08-.08.08-.24.08-.32v-.401c.16-.08.16-.08.16-.16Zm-6.414-23.883c.642 3.687 1.042 9.457-.721 15.708-.562-.08-1.123-.16-1.684-.16-.16-.32-.481-.56-.802-.721l-3.688-1.363c-.16-.08-.24-.08-.4-.08-.401-.881-.401-2.004-.401-2.965v-.16c.48-.481 1.042-1.042 1.523-1.603 2.325-2.806 3.688-6.252 3.688-9.217 0-2.244-.962-3.446-3.448-4.408-1.363-.481-3.046-.641-4.73-.722-3.207-.16-6.494-.32-8.9-3.286a13.699 13.699 0 0 1 5.934-1.362c3.607 0 6.975 1.362 9.62 3.847.16.16.321.16.482.16.16 0 .32-.08.48-.24l.802-.802a32.915 32.915 0 0 1 2.245 7.374ZM24.305 47.058c1.043-4.007 2.165-8.495 2.646-10.74h.08l3.688 1.363c-1.122 2.805-2.645 6.332-4.169 9.377h-2.245Zm-5.932 0c-.722-2.885-1.524-6.01-2.085-8.415 1.203.962 2.726 1.523 4.41 1.523 1.603 0 3.126-.481 4.249-1.363-.561 2.405-1.363 5.45-2.085 8.255h-4.49Zm-3.608 0a143.842 143.842 0 0 1-4.25-9.377l3.688-1.362c.482 2.244 1.604 6.732 2.646 10.74h-2.084ZM10.997 15.16s0-.08 0 0c.801-.721 1.603-1.362 2.485-1.843 2.806 3.687 6.735 3.847 10.102 4.007 1.603.08 3.127.16 4.33.641 2.164.802 2.485 1.603 2.485 3.046 0 2.645-1.283 5.69-3.368 8.335-2.004 2.485-4.49 4.007-6.333 4.007-1.844 0-4.33-1.522-6.334-4.007-2.085-2.565-3.367-5.69-3.367-8.335v-5.85Zm9.7 19.556c1.444 0 3.047-.641 4.57-1.763 0 .801.16 1.683.482 2.484-.08.08-.08.16-.16.24-.562 1.764-2.647 3.046-4.891 3.046-2.325 0-4.33-1.282-4.891-3.045 0-.08-.08-.16-.16-.24.4-.802.48-1.684.56-2.485 1.524 1.122 3.047 1.763 4.49 1.763ZM5.626 8.268c0-.24.08-.401.24-.561 4.17-3.447 9.38-5.37 14.833-5.37 5.371 0 10.663 1.923 14.832 5.37.16.16.24.32.24.56 0 .241-.08.482-.24.642l-4.73 4.729c-2.807-2.405-6.414-3.767-10.102-3.767-3.688 0-7.296 1.362-10.102 3.767l-4.73-4.73c-.161-.16-.241-.4-.241-.64Zm1.603 13.224c.642-3.527 1.684-6.091 2.165-7.133l.24.24v6.412c0 2.885 1.364 6.331 3.689 9.217.48.64 1.042 1.122 1.523 1.683v.08c0 .962 0 2.084-.401 2.965-.16 0-.4 0-.561.08L10.195 36.4c-.32.16-.642.4-.802.721-.481 0-.962.08-1.443.16-1.844-6.411-1.443-12.101-.722-15.788ZM2.017 45.616c.16-3.927 3.367-7.133 7.296-7.213 1.363 3.286 2.646 6.25 3.848 8.655h-9.62c-.802 0-1.444-.64-1.524-1.442Zm35.758 1.442h-9.701c1.363-2.885 2.726-6.09 3.768-8.655 4.009 0 7.296 3.205 7.456 7.213 0 .801-.641 1.442-1.523 1.442Z"
                  fill="#aaa"></path>
                <path
                  d="M18.453 6.825h1.523v1.523c0 .4.32.721.722.721.4 0 .721-.32.721-.721V6.825h1.523c.401 0 .722-.32.722-.721 0-.4-.32-.721-.722-.721H21.42V3.86c0-.401-.32-.722-.721-.722-.401 0-.722.321-.722.722v1.523h-1.523c-.401 0-.722.32-.722.72 0 .402.32.722.722.722Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>Nursing</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pmr-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="54" height="43" viewBox="0 0 54 43" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M52.72 20.907 43.362 11.2c-.531-.533-1.382-.853-2.126-.853h-2.339v-1.6c0-.64-.425-.96-.532-.96-.106 0-.212-.107-.319-.107-.212 0-.425.107-.744.427l-.319.426-6.591-6.826c-.532-.534-1.383-.854-2.127-.854h-3.19c-.85 0-1.594.64-1.7 1.6-.32 2.56-2.127 6.294-3.828 6.294-1.7 0-3.402-3.734-3.721-6.294-.106-.853-.85-1.6-1.701-1.6h-2.02c-.744 0-1.595.427-2.126.854L.624 11.413c-.638.64-.638 1.707-.107 2.347l3.828 4.48c.319.32.744.533 1.17.533.424 0 .85-.213 1.169-.533l4.571-4.907v17.92c0 .96.745 1.707 1.701 1.707h11.376v5.12c0 .853.638 1.707 1.383 1.92l6.379 2.133s.957.32 1.488.32c.532 0 1.489-.32 1.489-.426l5.528-2.134c.744-.32 1.382-1.173 1.382-1.92v-15.68l6.38 3.734c.212.106.53.213.956.213.532 0 1.063-.213 1.489-.64l2.126-2.347c.425-.64.425-1.706-.213-2.346ZM24.331 31.36H12.956c-.106 0-.212-.107-.212-.213v-18.88c0-.854-.425-1.067-.638-1.174-.106 0-.213-.106-.32-.106-.212 0-.53.106-.956.426L5.514 16.96h-.106L1.58 12.48c-.106-.107-.106-.213 0-.32l9.356-9.707c.213-.213.745-.426 1.064-.426h2.02c.106 0 .212.106.212.213.426 3.2 2.552 7.573 5.316 7.573s4.784-4.373 5.21-7.573c0-.213.106-.213.212-.213h3.19c.319 0 .85.213 1.063.426l6.698 6.934-2.87 3.306-4.36-4.906c-.425-.534-.85-.427-1.063-.32-.106 0-.531.32-.531.96l.106 1.6h-2.126c-.745 0-1.595.426-2.127.853l-9.356 9.707c-.638.64-.638 1.706-.106 2.346l2.126 2.454c.532.64 1.595.746 2.34.426l6.378-3.733v9.28Zm27.324-9.067L49.53 24.64c-.106.107-.32.107-.425.107L42.407 20.8c-.213-.107-.426-.213-.745-.213-.744 0-1.17.533-1.17 1.28v16.106c0 .214-.212.427-.424.534l-5.529 2.133c-.425.213-.85.32-.957.32-.106 0-.531-.107-.957-.213l-6.379-2.134a.587.587 0 0 1-.319-.533V21.973c0-.746-.531-1.28-1.17-1.28h-.212c-.106 0-.319.107-.531.214l-6.699 3.946c-.106.107-.425 0-.425-.106l-2.126-2.454c-.106-.106-.106-.213 0-.32l9.356-9.706c.212-.214.744-.427 1.063-.427h2.02c.319 0 .957.213 1.276.427l3.615 2.346c.638.427 1.7.427 2.339 0l3.614-2.346c.32-.214.957-.427 1.276-.427h2.02c.32 0 .85.213 1.064.427l9.356 9.706c-.107.107-.107.214-.107.32Z"
                  fill="#aaa"></path>
                <path
                  d="M32.944 16.533a1.067 1.067 0 0 0 0 2.133c.638 0 1.063-.533 1.063-1.066s-.425-1.067-1.063-1.067Zm0 1.6c-.212 0-.425-.213-.425-.426 0-.214.213-.427.425-.427.213 0 .425.213.425.427 0 .213-.212.426-.425.426ZM32.944 22.293a1.067 1.067 0 0 0 0 2.133c.638 0 1.063-.533 1.063-1.066s-.425-1.067-1.063-1.067Zm0 1.6c-.212 0-.425-.213-.425-.426 0-.214.213-.427.425-.427.213 0 .425.213.425.427 0 .213-.212.426-.425.426ZM32.944 28.053a1.067 1.067 0 0 0 0 2.133c.638 0 1.063-.533 1.063-1.066s-.425-1.067-1.063-1.067Zm0 1.6c-.212 0-.425-.213-.425-.426 0-.214.213-.427.425-.427.213 0 .425.213.425.427 0 .213-.212.426-.425.426ZM32.944 33.813a1.067 1.067 0 0 0 0 2.133c.638 0 1.063-.533 1.063-1.066s-.425-1.067-1.063-1.067Zm0 1.6c-.212 0-.425-.213-.425-.426 0-.214.213-.427.425-.427.213 0 .425.213.425.427 0 .213-.212.426-.425.426Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>Design</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-4 col-6 pml-7">
        <div class="courses">
          <a href="all-programs">
            <svg width="41" height="47" viewBox="0 0 41 47" xmlns="http://www.w3.org/2000/svg">
              <g fill="none" fill-rule="evenodd">
                <path
                  d="M39.333 44.444h-4.977v-20c0-.355-.178-.622-.445-.8L28.4 20.178V1.244a.986.986 0 0 0-.978-.977.986.986 0 0 0-.978.977v5.334l-7.288 4.533-5.6-4.711c-.267-.267-.712-.267-.978-.178a.978.978 0 0 0-.534.89v15.555L7.6 19.822c-.267-.178-.622-.178-.978 0-.266.178-.444.445-.444.8v23.734H1.2a.986.986 0 0 0-.978.977c0 .534.445.978.978.978h38.133a.986.986 0 0 0 .978-.978c0-.533-.444-.889-.978-.889Zm-27.2 0h-4V22.4l4 2.489v19.555ZM14 9.067l3.556 3.022L14 14.31V9.067ZM26.533 20.71v23.733H14.09v-27.91l5.6-3.556 6.844-4.267v12Zm5.956 23.733h-4V22.4l4 2.489v19.555Z"
                  fill="#aaa"></path>
                <path
                  d="M18.8 34.311v2.222a.986.986 0 0 1-.978.978.986.986 0 0 1-.978-.978v-2.222c0-.533.445-.978.978-.978.534 0 .978.445.978.978ZM17.822 19.911a.986.986 0 0 0-.978.978v2.222c0 .533.445.978.978.978a.986.986 0 0 0 .978-.978V20.89c0-.622-.444-.978-.978-.978ZM17.822 26.667a.986.986 0 0 0-.978.977v2.223c0 .533.445.977.978.977a.986.986 0 0 0 .978-.977v-2.223c0-.622-.444-.977-.978-.977ZM22.711 24a.986.986 0 0 0 .978-.978V20.8a.986.986 0 0 0-.978-.978.986.986 0 0 0-.978.978v2.222c0 .534.445.978.978.978ZM22.711 37.511a.986.986 0 0 0 .978-.978v-2.222a.986.986 0 0 0-.978-.978.986.986 0 0 0-.978.978v2.222c0 .534.445.978.978.978ZM22.711 30.756a.986.986 0 0 0 .978-.978v-2.222a.986.986 0 0 0-.978-.978.986.986 0 0 0-.978.978v2.222c0 .533.445.978.978.978Z"
                  fill="#da0b4e"></path>
              </g>
            </svg>
            <span>Architecture</span>
            <p>1573 COLLEGES</p>
          </a>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <a href="all-programs" class="btn btn-modern float-none">View all Programmes<span><i
            class="ti-arrow-right"></i></span></a>
    </div>
  </div>
</section>
<section>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 col-md-8 col-sm-12">
        <div class="about-short">
          <div class="sec-heading">
            <h2>How Our <span class="theme-cl">Academic Counsellor</span> Can Help You Get Admission</h2>
          </div>
          <div class="row card-items">
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-pen-fancy"></i>
                  <h5 class="card-title mt-2 mb-0">Register<br><span>Yourself</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-comments"></i>
                  <h5 class="card-title mt-2 mb-0">Document<br><span>Counselling</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-file-alt"></i>
                  <h5 class="card-title mt-2 mb-0">Entrance<br><span>Test</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-building"></i>
                  <h5 class="card-title mt-2 mb-0">University<br><span>Shortlist</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-folder-open"></i>
                  <h5 class="card-title mt-2 mb-0">Preparing<br><span>Documentation</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-address-card"></i>
                  <h5 class="card-title mt-2 mb-0">Application<br><span>Guidance</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-wallet"></i>
                  <h5 class="card-title mt-2 mb-0">Financial<br><span>Documentation</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-passport"></i>
                  <h5 class="card-title mt-2 mb-0">VISA<br><span>Application</span></h5>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="card">
                <div class="card-body pt-3 pr-3 pb-3 pl-4">
                  <i class="fas fa-plane-departure"></i>
                  <h5 class="card-title mt-2 mb-0">Post<br><span>Visa</span></h5>
                </div>
              </div>
            </div>
          </div>
          <a href="sign-in" class="btn btn-modern float-none">Talk to Counsellor<span><i
                class="ti-arrow-right"></i></span></a>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-12">
        <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/online.jpg" class="img-fluid" alt="">
        </div>
      </div>
    </div>
  </div>
</section>
<section class="bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading">
          <div class="sec-heading">
            <h2>Top <span class="theme-cl">Universities</span> In Canada</h2>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 p-0">
        <div class="arrow_slide two_slide arrow_middle">
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="image-cover ed_detail_head lg p-3 mb-3"
              style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-3 col-md-3 col-sm-4 col-4"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg"
                    class="img-fluid circle" alt=""></div>
                <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                  <div class="ed_detail_wrap light">
                    <div class="ed_header_caption mt-0 mb-0">
                      <h4 class="ed_title">The University of British Columbia</h4>
                      <ul class="mb-2">
                        <li><i class="fa fa-globe"></i>Ranked 37 out of 1200 THE, Ranked 47 out of 1400 QS</li>
                      </ul>
                      <ul class="cources_facts_list">
                        <li class="facts-1 mb-0"><a href="#"><i class="ti-download"></i> Download Brochure and Fees</a>
                        </li>
                        <li class="facts-1 mb-0"><a href="all-programs"><i class="ti-book"></i> View all
                            courses</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section>
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading">
          <h2>Colleges <span class="theme-cl">Ranking</span> 2023</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="table-responsive b-all ranking-table align-items-center">
          <table class="style_table table table-striped mb-0">
            <thead>
              <tr class="bg-primary text-white">
                <th class="d-none d-sm-block">Logo</th>
                <th>University</th>
                <th>
                  <div align="center">The 2023</div>
                </th>
                <th>
                  <div align="center">QS 2023</div>
                </th>
                <th>
                  <div align="center">US World 2023</div>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Toronto - U of T</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">The University of British Columbia - UBC</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">McGill University</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Montreal - U de M</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Alberta - UAlberta</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">McMaster University</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Calgary - UCalgary</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Waterloo - UWaterloo</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">Western University - UWO</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">Dalhousie University - Dal</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">Laval University</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">Simon Fraser University - SFU</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Manitoba - U of M</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Victoria - UVic</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Ottawa - uOttawa</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">University of Saskatchewan - USask</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">43</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
                <td>
                  <div class="circle-c">29</div>
                </td>
              </tr>
              <tr>
                <td width="60" class="d-none d-sm-block"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" alt="">
                </td>
                <td><a href="university-profile">York University</a><br>
                  <a href="all-programs">VIEW ALL COURSES <i class=" ti-arrow-right"></i></a>
                </td>
                <td>
                  <div class="circle-c">13</div>
                </td>
                <td>
                  <div class="circle-c">49</div>
                </td>
                <td>
                  <div class="circle-g">n/a</div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="bg-light">
  <div class="container">
    <div class="sec-heading">
      <h2>Popular <span class="theme-cl">Scholarship</span> For Canada</h2>
    </div>
    <div class="row card-items">
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body pb-2">
            <div class="cources_facts p-0 mb-3">
              <ul class="cources_facts_list">
                <li class="facts-3">Merit-Based</li>
              </ul>
            </div>
            <h4 class="card-title mb-1">Ontario Trillium Scholarship</h4>
            <p class="card-text mb-0">International Student Eligible <span
                class="float-right font-weight-bold">YES</span></p>
            <p class="card-text mb-0">Amount <span class="float-right font-weight-bold">$28,961</span></p>
            <p class="card-text mb-0">Level of Study <span class="float-right font-weight-bold">Doctorate</span></p>
            <p class="card-text mb-0">Number of Scholarships <span class="float-right font-weight-bold">75</span></p>
          </div>
          <div class="education_block_footer align-items-center pt-3 pr-4 pb-3 pl-4">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Apply
                Now</a></div>
            <div class=""><a href="scholarship-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body pb-2">
            <div class="cources_facts p-0 mb-3">
              <ul class="cources_facts_list">
                <li class="facts-3">Merit-Based</li>
              </ul>
            </div>
            <h4 class="card-title mb-1">Ontario Trillium Scholarship</h4>
            <p class="card-text mb-0">International Student Eligible <span
                class="float-right font-weight-bold">YES</span></p>
            <p class="card-text mb-0">Amount <span class="float-right font-weight-bold">$28,961</span></p>
            <p class="card-text mb-0">Level of Study <span class="float-right font-weight-bold">Doctorate</span></p>
            <p class="card-text mb-0">Number of Scholarships <span class="float-right font-weight-bold">75</span></p>
          </div>
          <div class="education_block_footer align-items-center pt-3 pr-4 pb-3 pl-4">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Apply
                Now</a></div>
            <div class=""><a href="scholarship-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body pb-2">
            <div class="cources_facts p-0 mb-3">
              <ul class="cources_facts_list">
                <li class="facts-3">Merit-Based</li>
              </ul>
            </div>
            <h4 class="card-title mb-1">Ontario Trillium Scholarship</h4>
            <p class="card-text mb-0">International Student Eligible <span
                class="float-right font-weight-bold">YES</span></p>
            <p class="card-text mb-0">Amount <span class="float-right font-weight-bold">$28,961</span></p>
            <p class="card-text mb-0">Level of Study <span class="float-right font-weight-bold">Doctorate</span></p>
            <p class="card-text mb-0">Number of Scholarships <span class="float-right font-weight-bold">75</span></p>
          </div>
          <div class="education_block_footer align-items-center pt-3 pr-4 pb-3 pl-4">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Apply
                Now</a></div>
            <div class=""><a href="scholarship-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body pb-2">
            <div class="cources_facts p-0 mb-3">
              <ul class="cources_facts_list">
                <li class="facts-3">Merit-Based</li>
              </ul>
            </div>
            <h4 class="card-title mb-1">Ontario Trillium Scholarship</h4>
            <p class="card-text mb-0">International Student Eligible <span
                class="float-right font-weight-bold">YES</span></p>
            <p class="card-text mb-0">Amount <span class="float-right font-weight-bold">$28,961</span></p>
            <p class="card-text mb-0">Level of Study <span class="float-right font-weight-bold">Doctorate</span></p>
            <p class="card-text mb-0">Number of Scholarships <span class="float-right font-weight-bold">75</span></p>
          </div>
          <div class="education_block_footer align-items-center pt-3 pr-4 pb-3 pl-4">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Apply
                Now</a></div>
            <div class=""><a href="scholarship-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body pb-2">
            <div class="cources_facts p-0 mb-3">
              <ul class="cources_facts_list">
                <li class="facts-3">Merit-Based</li>
              </ul>
            </div>
            <h4 class="card-title mb-1">Ontario Trillium Scholarship</h4>
            <p class="card-text mb-0">International Student Eligible <span
                class="float-right font-weight-bold">YES</span></p>
            <p class="card-text mb-0">Amount <span class="float-right font-weight-bold">$28,961</span></p>
            <p class="card-text mb-0">Level of Study <span class="float-right font-weight-bold">Doctorate</span></p>
            <p class="card-text mb-0">Number of Scholarships <span class="float-right font-weight-bold">75</span></p>
          </div>
          <div class="education_block_footer align-items-center pt-3 pr-4 pb-3 pl-4">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Apply
                Now</a></div>
            <div class=""><a href="scholarship-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body pb-2">
            <div class="cources_facts p-0 mb-3">
              <ul class="cources_facts_list">
                <li class="facts-3">Merit-Based</li>
              </ul>
            </div>
            <h4 class="card-title mb-1">Ontario Trillium Scholarship</h4>
            <p class="card-text mb-0">International Student Eligible <span
                class="float-right font-weight-bold">YES</span></p>
            <p class="card-text mb-0">Amount <span class="float-right font-weight-bold">$28,961</span></p>
            <p class="card-text mb-0">Level of Study <span class="float-right font-weight-bold">Doctorate</span></p>
            <p class="card-text mb-0">Number of Scholarships <span class="float-right font-weight-bold">75</span></p>
          </div>
          <div class="education_block_footer align-items-center pt-3 pr-4 pb-3 pl-4">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Apply
                Now</a></div>
            <div class=""><a href="scholarship-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <a href="scholarships" class="btn btn-modern float-none">View all Popular Scholarships<span><i
            class="ti-arrow-right"></i></span></a>
    </div>
  </div>
</section>
<section>
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading">
          <h2>Exams For <span class="theme-cl">Canada</span></h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 p-0">
        <div class="singles_items">
          <div class="education_block_grid style_2">
            <div class="education_block_body pt-3">
              <div class="row align-items-center">
                <div class="col-2"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" width="50"
                    class="circle b-all"></div>
                <div class="col-10">
                  <h4 class="bl-title">International English Language Testing System [IELTS]</h4>
                </div>
              </div>
            </div>
            <div class="uni-footer">
              <ul>
                <li>International English Language Testing System (IELTS) is an international standardized test that
                  measures the level...</li>
                <li><a href="exam-detail-page">Read More <i class="fas fa-angle-right"></i></a></li>
                <li><a href="{{ url('/sign-up/?return_to=') }}">IELTS Registration<i class="fas fa-angle-right"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 p-0">
        <div class="singles_items">
          <div class="education_block_grid style_2">
            <div class="education_block_body pt-3">
              <div class="row align-items-center">
                <div class="col-2"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" width="50"
                    class="circle b-all"></div>
                <div class="col-10">
                  <h4 class="bl-title">Test of English as a Foreign Language [TOEFL]</h4>
                </div>
              </div>
            </div>
            <div class="uni-footer">
              <ul>
                <li>Test of English as a Foreign Language (TOEFL) is an international standardised test conducted to
                  assess the level of English fluency of non-native speakers...</li>
                <li><a href="exam-detail-page">Read More <i class="fas fa-angle-right"></i></a></li>
                <li><a href="{{ url('/sign-up/?return_to=') }}">TOEFL Registration<i class="fas fa-angle-right"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 p-0">
        <div class="singles_items">
          <div class="education_block_grid style_2">
            <div class="education_block_body pt-3">
              <div class="row align-items-center">
                <div class="col-2"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" width="50"
                    class="circle b-all"></div>
                <div class="col-10">
                  <h4 class="bl-title">Pearson Test of English [PTE]</h4>
                </div>
              </div>
            </div>
            <div class="uni-footer">
              <ul>
                <li>PTE (Pearson Test of English) is an English language proficiency test conducted by Pearson PCL group
                  in association with Edexcel. Any person whose na...</li>
                <li><a href="exam-detail-page">Read More <i class="fas fa-angle-right"></i></a></li>
                <li><a href="{{ url('/sign-up/?return_to=') }}">PTE Registration<i class="fas fa-angle-right"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 p-0">
        <div class="singles_items">
          <div class="education_block_grid style_2">
            <div class="education_block_body pt-3">
              <div class="row align-items-center">
                <div class="col-2"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" width="50"
                    class="circle b-all"></div>
                <div class="col-10">
                  <h4 class="bl-title">Graduate Record Examination [GRE]</h4>
                </div>
              </div>
            </div>
            <div class="uni-footer">
              <ul>
                <li>Graduate Record Examination (GRE) is an international standardized test required for admission into
                  Graduate schools in the US...</li>
                <li><a href="exam-detail-page">Read More <i class="fas fa-angle-right"></i></a></li>
                <li><a href="{{ url('/sign-up/?return_to=') }}">GRE Registration<i class="fas fa-angle-right"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 p-0">
        <div class="singles_items">
          <div class="education_block_grid style_2">
            <div class="education_block_body pt-3">
              <div class="row align-items-center">
                <div class="col-2"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" width="50"
                    class="circle b-all"></div>
                <div class="col-10">
                  <h4 class="bl-title">Graduate Management Admission Test [GMAT]</h4>
                </div>
              </div>
            </div>
            <div class="uni-footer">
              <ul>
                <li>Graduate Management Admission Test (GMAT) is conducted by GMAC for admission to nearly 5400
                  management courses in various Business Schools...</li>
                <li><a href="exam-detail-page">Read More <i class="fas fa-angle-right"></i></a></li>
                <li><a href="{{ url('/sign-up/?return_to=') }}">GMAT Registration<i class="fas fa-angle-right"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6 col-12 p-0">
        <div class="singles_items">
          <div class="education_block_grid style_2">
            <div class="education_block_body pt-3">
              <div class="row align-items-center">
                <div class="col-2"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" width="50"
                    class="circle b-all"></div>
                <div class="col-10">
                  <h4 class="bl-title">Scholastic Aptitude Test [SAT]</h4>
                </div>
              </div>
            </div>
            <div class="uni-footer">
              <ul>
                <li>SAT is an international standardized test required for admission into most of the colleges in the
                  United States. It is also accepted...</li>
                <li><a href="exam-detail-page">Read More <i class="fas fa-angle-right"></i></a></li>
                <li><a href="{{ url('/sign-up/?return_to=') }}">IELTS Registration<i class="fas fa-angle-right"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <a href="exams" class="btn btn-modern float-none">View all Exams<span><i class="ti-arrow-right"></i></span></a>
    </div>
  </div>
</section>
<section class="min-sec bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12">
        <div class="sec-heading">
          <h2>Recent Articles</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 p-0">
        <div class="container">
          <div class="custom-tab customize-tab tabs_creative mb-0">
            <ul class="nav nav-tabs pb-2 b-0 vertically-scrollbar mb-2" id="myTab" role="tablist">
              <li class="nav-item"><a class="nav-link active" id="artical1-tab" data-toggle="tab" href="#artical1"
                  role="tab" aria-controls="home" aria-selected="true" aria-expanded="true">Artical Name 1</a></li>
              <li class="nav-item"><a class="nav-link" id="artical2-tab" data-toggle="tab" href="#artical2" role="tab"
                  aria-controls="profile" aria-selected="false" aria-expanded="false">Artical Name 2</a></li>
              <li class="nav-item"><a class="nav-link" id="artical3-tab" data-toggle="tab" href="#artical3" role="tab"
                  aria-controls="contact" aria-selected="false" aria-expanded="false">Artical Name 3</a></li>
            </ul>
            <div class="tab-content" id="myTabContent" style="margin:0px -10px">
              <div class="tab-pane fade active show pb-0" id="artical1" role="tabpanel" aria-labelledby="artical1-tab"
                aria-expanded="true">
                <div class="arrow_slide three_slide arrow_middle">
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-1.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">MBBS</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-2.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">MBA</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-3.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">LAW</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-4.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">P.HD</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade pb-0" id="artical2" role="tabpanel" aria-labelledby="artical2-tab"
                aria-expanded="false">
                <div class="arrow_slide three_slide arrow_middle">
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-1.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">MBBS2</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-2.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">MBA</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-3.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">LAW</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-4.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">P.HD</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade pb-0" id="artical3" role="tabpanel" aria-labelledby="artical3-tab"
                aria-expanded="false">
                <div class="arrow_slide three_slide arrow_middle">
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-1.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">MBBS3</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-2.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">MBA</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-3.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">LAW</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="article-detail"><img src="{{ url('front/') }}/assets/img/co-4.jpg" class="img-fluid"
                            alt=""></a>
                        <div class="cources_price">P.HD</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="article-detail">Lorem Ipsum is simply dummy text of the
                            printing.</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>24 Aug 22</li>
                          <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <a href="articles" class="btn btn-modern float-none">View all Articals<span><i
            class="ti-arrow-right"></i></span></a>
    </div>
  </div>
</section>

<!--
<section class="min-sec">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12">
        <div class="sec-heading">
          <h2>Study In Canada FAQs</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 p-0">
        <div class="container">
          <div class="custom-tab customize-tab tabs_creative">
            <ul class="nav nav-tabs pb-2 b-0 vertically-scrollbar mb-2" id="myTab" role="tablist">
              <li class="nav-item"><a class="nav-link active" id="admissions-tab" data-toggle="tab" href="#admissions"
                  role="tab" aria-selected="true" aria-expanded="true">Admissions</a></li>
              <li class="nav-item"><a class="nav-link" id="courses-tab" data-toggle="tab" href="#courses" role="tab"
                  aria-selected="false" aria-expanded="false">Courses</a></li>
              <li class="nav-item"><a class="nav-link" id="fees-tab" data-toggle="tab" href="#fees" role="tab"
                  aria-selected="false" aria-expanded="false">Fees</a></li>
              <li class="nav-item"><a class="nav-link" id="scholarship-tab" data-toggle="tab" href="#scholarship"
                  role="tab" aria-selected="false" aria-expanded="false">Scholarship</a></li>
              <li class="nav-item"><a class="nav-link" id="colleges-tab" data-toggle="tab" href="#colleges" role="tab"
                  aria-selected="false" aria-expanded="false">Colleges</a></li>
              <li class="nav-item"><a class="nav-link" id="placments-tab" data-toggle="tab" href="#placments" role="tab"
                  aria-selected="false" aria-expanded="false">Placements</a></li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade active show" id="admissions" role="tabpanel" aria-labelledby="admissions-tab"
                aria-expanded="true">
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
              <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab"
                aria-expanded="false">
                courses
              </div>
              <div class="tab-pane fade" id="fees" role="tabpanel" aria-labelledby="fees-tab" aria-expanded="false">
                fees
              </div>
              <div class="tab-pane fade" id="scholarship" role="tabpanel" aria-labelledby="scholarship-tab"
                aria-expanded="false">
                scholarship
              </div>
              <div class="tab-pane fade" id="colleges" role="tabpanel" aria-labelledby="colleges-tab"
                aria-expanded="false">
                colleges
              </div>
              <div class="tab-pane fade" id="placments" role="tabpanel" aria-labelledby="placments-tab"
                aria-expanded="false">
                placments
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
-->

<!-- ============================== Start Newsletter ================================== -->
<section class="bg-cover newsletter inverse-theme" style="background:url({{ url('/front/') }}/assets/img/banner-2.jpg);"
  data-overlay="9">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-md-8 col-sm-12">
        <div class="text-center">
          <h2>Join Thousand of Happy Students!</h2>
          <p>Subscribe our newsletter & get latest news and updation!</p>
          <form class="sup-form">
            <input type="email" class="form-control sigmup-me" placeholder="Your Email Address" required="required">
            <input type="submit" class="btn btn-theme" value="Get Started">
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ================================= End Newsletter =============================== -->
<!-- Content -->


<!-- Show more -->

<script>
  function check(){
    var keyword = $("#search").val();
    //alert(keyword);
    //alert(`${start_date} ${to}`);
    if (keyword != '') {
      return new Promise(function(resolve, reject) {
        //$('#countLeadBtn').text('Fetching...');
        setTimeout(() => {
          $.ajax({
            url: "{{ url('common/search-university-and-program') }}",
            method: "GET",
            data: {keyword: keyword},
            success: function(data) {
              //alert(data);
              $(".sItems").show();
              $(".sItemsUl")(data);
            }
          }).fail(err => {
            console('Failed');
          });
        }, 2000);
      });
    } else {
      $("#errsd").text('Please select start date');
    }
  }
</script>


@endsection
