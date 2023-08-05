@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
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
<!-- Top header-->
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
      <h1 class="big-header-capt cl_2 mb-0">Find Study Abroad Universities and Programs</h1>
      <p>Study any topic, anytime. Explore thousands of courses for the lowest price ever!</p>
    </div>
    <!-- Type -->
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
              <div class="col-lg-2 col-md-2 col-sm-3 pl-0 col-3">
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
    <div class=" d-none d-sm-block">
      <div class="row justify-content-center mt-3 text-left">
        <div class="col-lg-9 col-md-12 col-sm-12">
          <div class="row align-items-center">
            <div class="col-lg-2 col-md-2 col-sm-12 text-white text-right">Choose Study Destination:</div>
            <div class="col-lg-10 col-md-10 col-sm-12 mini-btns pl-0">

              @foreach($destinations as $row)
              <a href="{{ url($row->destination_slug) }}">{{ $row->destination_name }}</a>
              @endforeach
            </div>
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

<!-- ============================ Trips Facts Start ================================== -->
<section class="we-offer-area text-center bg-gray">
  <div class="container">
    <div class="sec-heading center">
      <h2>How <span class="theme-cl">Do We</span> Work</h2>
    </div>
    <div class="row three_slide-dots arrow_middle">
      <div class="item singles_item">
        <i class="fas fa-pen-fancy"></i>
        <h4>Register Yourself</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-comment fa-comments"></i>
        <h4>Career Counselling</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-file-alt"></i>
        <h4>Entrance Test</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-building"></i>
        <h4>University Shortlist</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-folder-open"></i>
        <h4>Documentation</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-address-card"></i>
        <h4>Applications</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-wallet"></i>
        <h4>Financial Documentation</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-passport"></i>
        <h4>VISA Application</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-plane-departure"></i>
        <h4>Post Visa</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
      <div class="item singles_item">
        <i class="fas fa-headphones-alt"></i>
        <h4>Talk to Counselor</h4>
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
      </div>
    </div>
  </div>
</section>
<section class="bg-light">
  <div class="container">
    <div class="sec-heading center">
      <h2>Britannica <span class="theme-cl">Free Counselling:</span> Let Us Guide You</h2>
    </div>
    <div class="row card-items">
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-user-plus"></i>
            <h3 class="card-title">Profile<br><span>Evaluation</span></h3>
            <p class="card-text">Once you submit your application, our expert team evaluates your profile on education,
              work exp. & objectives</p>
            <a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Registration Now</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-sign-in-alt"></i>
            <h3 class="card-title">Admission<br><span>Guidance</span></h3>
            <p class="card-text">Once you submit your application, our expert team evaluates your profile on education,
              work exp. & objectives</p>
            <a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Get Mentorship</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-desktop"></i>
            <h3 class="card-title">Test Prep & <br><span>Webinar</span></h3>
            <p class="card-text">Once you submit your application, our expert team evaluates your profile on education,
              work exp. & objectives</p>
            <a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Register For Webinar</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-file-alt"></i>
            <h3 class="card-title">Document<br><span>& Essay</span></h3>
            <p class="card-text">Once you submit your application, our expert team evaluates your profile on education,
              work exp. & objectives</p>
            <a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Available Services</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-address-card"></i>
            <h3 class="card-title">Visa & <br><span>Interview</span></h3>
            <p class="card-text">Once you submit your application, our expert team evaluates your profile on education,
              work exp. & objectives</p>
            <a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">More Information</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-award"></i>
            <h3 class="card-title">Scholarships & <br><span>Financial Aid</span></h3>
            <p class="card-text">Once you submit your application, our expert team evaluates your profile on education,
              work exp. & objectives</p>
            <a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">Find a Scholarship</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="about-short">
          <div class="sec-heading">
            <h2>Few <span class="theme-cl">Facts</span> About Us</h2>
          </div>
          <p>Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non
            numquam eius modi tempora incidunt ut labore et voluptatem.</p>
          <p>Et harum quidem rerum facilis est et expedita distinctio. Nam libero tempore, cum soluta nobis est eligendi
            optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est,
            omnis dolor repellendus. Temporibus autem quibusdam et aut</p>
          <div class="cource_facts">
            <ul>
              <li><span class="theme-cl">500+</span>Universities</li>
              <li><span class="theme-cl">150K+</span>Courses</li>
              <li><span class="theme-cl">800+</span>Applications Made</li>
            </ul>
          </div>
          <a href="about" class="btn btn-modern float-left">Know More<span><i class="ti-arrow-right"></i></span></a>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/edu_2.png" class="img-fluid" alt="">
        </div>
      </div>
    </div>
  </div>
</section>
<section class="bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading center">
          <h2>Choose <span class="theme-cl">Your Study</span> Destination</h2>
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
                <h4 class="bl-title"><a href="country-page">Destination name type here</a></h4>
              </div>
              <div class="cources_info_style3">
                <ul>
                  <li><strong>1063 Total</strong><br>Colleges</li>
                  <li><strong>INR 25.1 L/Yr</strong><br>Avg. Study Cost</li>
                  <li><strong>INR 31.3 L/Yr</strong><br>Avg. Living Cost</li>
                </ul>
              </div>
              <div class="education_block_footer">
                <a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-theme-2">GET FREE COUNSELING</a>
                <div class="education_block_author justify-content-end">
                  <div class="path-img border-secondary border mr-0"><a href="country-page"><img
                        src="{{ url('front/') }}/assets/img/usa.jpg" class="img-fluid" alt=""></a></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d2.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title"><a href="country-page">Destination name type here</a></h4>
              </div>
              <div class="cources_info_style3">
                <ul>
                  <li><strong>1063 Total</strong><br>Colleges</li>
                  <li><strong>INR 25.1 L/Yr</strong><br>Avg. Study Cost</li>
                  <li><strong>INR 31.3 L/Yr</strong><br>Avg. Living Cost</li>
                </ul>
              </div>
              <div class="education_block_footer">
                <a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-theme-2">GET FREE COUNSELING</a>
                <div class="education_block_author justify-content-end">
                  <div class="path-img border-secondary border mr-0"><a href="country-page"><img
                        src="{{ url('front/') }}/assets/img/usa.jpg" class="img-fluid" alt=""></a></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d3.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title"><a href="country-page">Destination name type here</a></h4>
              </div>
              <div class="cources_info_style3">
                <ul>
                  <li><strong>1063 Total</strong><br>Colleges</li>
                  <li><strong>INR 25.1 L/Yr</strong><br>Avg. Study Cost</li>
                  <li><strong>INR 31.3 L/Yr</strong><br>Avg. Living Cost</li>
                </ul>
              </div>
              <div class="education_block_footer">
                <a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-theme-2">GET FREE COUNSELING</a>
                <div class="education_block_author justify-content-end">
                  <div class="path-img border-secondary border mr-0"><a href="country-page"><img
                        src="{{ url('front/') }}/assets/img/usa.jpg" class="img-fluid" alt=""></a></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Single Slide -->
          <div class="singles_items">
            <div class="education_block_grid style_2">
              <div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/d4.jpg"
                  class="img-fluid" alt=""></div>
              <div class="education_block_body">
                <h4 class="bl-title"><a href="country-page">Destination name type here</a></h4>
              </div>
              <div class="cources_info_style3">
                <ul>
                  <li><strong>1063 Total</strong><br>Colleges</li>
                  <li><strong>INR 25.1 L/Yr</strong><br>Avg. Study Cost</li>
                  <li><strong>INR 31.3 L/Yr</strong><br>Avg. Living Cost</li>
                </ul>
              </div>
              <div class="education_block_footer">
                <a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-theme-2">GET FREE COUNSELING</a>
                <div class="education_block_author justify-content-end">
                  <div class="path-img border-secondary border mr-0"><a href="country-page"><img
                        src="{{ url('front/') }}/assets/img/usa.jpg" class="img-fluid" alt=""></a></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <a href="universities" class="btn btn-modern float-none">View all Destinations<span><i
            class="ti-arrow-right"></i></span></a>
    </div>
  </div>
</section>
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12 mb-3">
        <div class="sec-heading center">
          <h2>Study <span class="theme-cl">Abroad Exams</span> with Britannica</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="education_block_grid style_2 mb-4">
          <div class="education_block_thumb n-shadow">
            <img src="{{ url('front/') }}/assets/img/co-1.jpg" class="img-fluid" alt="">
            <div class="cources_price">IELTS</div>
          </div>
          <div class="education_block_body">
            <h4 class="bl-title"><a href="exam-detail">International English Language Testing System</a></h4>
          </div>
          <div class="cources_info_style3">
            <p class="mb-0">International English Language Testing System (IELTS) is an international standardized test
              that measures the level...</p>
          </div>
          <div class="education_block_footer align-items-center p-3">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">IELTS
                Registration</a></div>
            <div class=""><a href="exam-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="education_block_grid style_2 mb-4">
          <div class="education_block_thumb n-shadow">
            <img src="{{ url('front/') }}/assets/img/co-2.jpg" class="img-fluid" alt="">
            <div class="cources_price">TOEFL</div>
          </div>
          <div class="education_block_body">
            <h4 class="bl-title"><a href="exam-detail">Test of English as a Foreign Language</a></h4>
          </div>
          <div class="cources_info_style3">
            <p class="mb-0">Test of English as a Foreign Language (TOEFL) is an international standardised test
              conducted to assess the level of English fluency of non-native speakers...<br>&nbsp;</p>
          </div>
          <div class="education_block_footer align-items-center p-3">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">TOEFL
                Registration</a></div>
            <div class=""><a href="exam-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="education_block_grid style_2 mb-4">
          <div class="education_block_thumb n-shadow">
            <img src="{{ url('front/') }}/assets/img/co-3.jpg" class="img-fluid" alt="">
            <div class="cources_price">PTE</div>
          </div>
          <div class="education_block_body">
            <h4 class="bl-title"><a href="exam-detail">Pearson Test of English [PTE]</a></h4>
          </div>
          <div class="cources_info_style3">
            <p class="mb-0">PTE (Pearson Test of English) is an English language proficiency test conducted by Pearson
              PCL group in association with Edexcel. Any person whose na...<br>&nbsp;</p>
          </div>
          <div class="education_block_footer align-items-center p-3">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">PTE
                Registration</a></div>
            <div class=""><a href="exam-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="education_block_grid style_2 mb-4">
          <div class="education_block_thumb n-shadow">
            <img src="{{ url('front/') }}/assets/img/co-4.jpg" class="img-fluid" alt="">
            <div class="cources_price">GRE</div>
          </div>
          <div class="education_block_body">
            <h4 class="bl-title"><a href="exam-detail">Graduate Record Examination</a></h4>
          </div>
          <div class="cources_info_style3">
            <p class="mb-0">Graduate Record Examination (GRE) is an international standardized test required for
              admission into Graduate schools in the US...</p>
          </div>
          <div class="education_block_footer align-items-center p-3">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">GRE
                Registration</a></div>
            <div class=""><a href="exam-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="education_block_grid style_2 mb-4">
          <div class="education_block_thumb n-shadow">
            <img src="{{ url('front/') }}/assets/img/co-5.jpg" class="img-fluid" alt="">
            <div class="cources_price">GMAT</div>
          </div>
          <div class="education_block_body">
            <h4 class="bl-title"><a href="exam-detail">Graduate Management Admission Test</a></h4>
          </div>
          <div class="cources_info_style3">
            <p class="mb-0">Graduate Management Admission Test (GMAT) is conducted by GMAC for admission to nearly 5400
              management courses in various Business Schools...</p>
          </div>
          <div class="education_block_footer align-items-center p-3">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">GMAT
                Registration</a></div>
            <div class=""><a href="exam-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="education_block_grid style_2 mb-4">
          <div class="education_block_thumb n-shadow">
            <img src="{{ url('front/') }}/assets/img/co-6.jpg" class="img-fluid" alt="">
            <div class="cources_price">SAT</div>
          </div>
          <div class="education_block_body">
            <h4 class="bl-title"><a href="exam-detail">Scholastic Aptitude Test</a></h4>
          </div>
          <div class="cources_info_style3">
            <p class="mb-0">SAT is an international standardized test required for admission into most of the colleges
              in the United States. It is also accepted...</p>
          </div>
          <div class="education_block_footer align-items-center p-3">
            <div class="education_block_author"><a href="{{ url('/sign-up/?return_to=') }}" class="card-btn">SAT
                Registration</a></div>
            <div class=""><a href="exam-detail" class="_cr_detail_arrow"><i class="fa fa-arrow-right"></i></a></div>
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
            {{-- <ul class="nav nav-tabs pb-2 b-0 vertically-scrollbar mb-2" id="myTab" role="tablist">
              <li class="nav-item"><a class="nav-link active" id="artical1-tab" data-toggle="tab" href="#artical1"
                  role="tab" aria-controls="home" aria-selected="true" aria-expanded="true">Artical Name 1</a></li>
              <li class="nav-item"><a class="nav-link" id="artical2-tab" data-toggle="tab" href="#artical2" role="tab"
                  aria-controls="profile" aria-selected="false" aria-expanded="false">Artical Name 2</a></li>
              <li class="nav-item"><a class="nav-link" id="artical3-tab" data-toggle="tab" href="#artical3" role="tab"
                  aria-controls="contact" aria-selected="false" aria-expanded="false">Artical Name 3</a></li>
            </ul> --}}
            <div class="tab-content" id="myTabContent" style="margin:0px -10px">
              <div class="tab-pane fade active show pb-0" id="artical1" role="tabpanel" aria-labelledby="artical1-tab"
                aria-expanded="true">
                <div class="arrow_slide three_slide arrow_middle">
                  @foreach ($blogs as $row)
                  <!-- Single Slide -->
                  <div class="singles_items">
                    <div class="education_block_grid style_2">
                      <div class="education_block_thumb n-shadow">
                        <a href="{{ url($row->slug) }}"><img src="{{ asset($row->thumbnail_path) }}" class="img-fluid"
                            alt="{{ $row->title }}"></a>
                        <div class="cources_price">{{ $row->getCategory->category_name }}</div>
                      </div>
                      <div class="education_block_body">
                        <h4 class="bl-title"><a href="{{ url($row->slug) }}">{{ $row->title }}</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <ul>
                          <li><i class="ti-calendar mr-2"></i>{{ getFormattedDate($row->created_at,'d M, Y') }}</li>
                          {{-- <li><i class="ti-eye mr-2"></i>55 Views</li>
                          <li><i class="ti-star text-warning mr-2"></i>4.7 Rating</li> --}}
                        </ul>
                      </div>
                    </div>
                  </div>
                  @endforeach

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <a href="{{ url('/articles') }}" class="btn btn-modern float-none">View all Articals<span><i
            class="ti-arrow-right"></i></span></a>
    </div>
  </div>
</section>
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
