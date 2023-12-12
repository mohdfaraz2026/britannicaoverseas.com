@extends('front.layouts.main')
@push('seo_meta_tag')
  @include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')

  <body class="red-skin">
    <!-- Breadcrumb -->
    <div class="image-cover ed_detail_head lg" style="background:#f4f4f4 url(front/assets/img/new-page-img.jpg);"
      data-overlay="8">
      <div class="container">
        <div class="row">

          <div class="col-lg-7 col-md-9">
            <div class="ed_detail_wrap light">

              <div class="ed_header_caption job-heading">
                <ul class="cources_facts_list">
                  <li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
                  <li class="facts-1"><a href="{{ url('jobs') }}">Jobs</a>
                  </li>
                  <li class="facts-1">{{ $row->page_name }}</li>
                </ul>
                <h2 class="ed_title">{{ $row->page_name }}</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb -->

    <!-- Content -->
    <section class="bg-light pt-40 pb-40">
      <div class="container">
        <div class="row">

          <div class="col-lg-8 col-md-8">
            <div class="nursing-image">
              <div class="thumb">
                <div class="sec-heading heading-padding">
                  <h2>{{ $row->title }}</h2>
                </div>
                <div class="row align-items-center mb-3">
                  <div class="col-8">
                    <div class="new-author">
                      <div class="img-div">
                        <img
                          src="https://studyabroad.britannicaoverseas.com/uploads/users/britannica-author_1691754396.jpg"
                          alt="{{ $row->getAuthor->name }}"><i class="fa fa-check-circle"></i>
                      </div>
                      <div class="cont-div">
                        <a href="{{ url('author/' . $row->getAuthor->id . '-' . $row->getAuthor->slug) }}">{{ $row->getAuthor->name }}
                        </a><span>
                          Updated on -
                          {{ getFormattedDate($row->updated_at, 'M d, Y') }}</span>
                      </div>
                    </div>
                  </div>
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
                <div class="img">
                  <img src="{{ asset($row->thumbnail_path) }}">
                </div>

              </div>
            </div>
            <div class="enquiry-sec">
              <a href="#" class="big-center-btn enquiry-width open-button btn btn-modern dark"
                onclick="openForm()">Enquire
                Now<span><i class="ti-arrow-right"></i></span></a>
            </div>

            <!-- The form -->
            <div class="form-popup" id="myForm">
              <form action="/action_page.php" class="form-container form-heading">
                <h5 class="title mb-3 text-center"><span>Get Free </span> Demo</h5>
                <div class="col-lg-12">
                  <div class="form-group">
                    <div class="input-group form-input">
                      <input name="name" type="text" class="form-control b-0" placeholder="Full Name*"
                        value="" required="">
                    </div>
                    <div class="input-group form-input mt-3">
                      <input class="form-control b-0 " type="text" placeholder="+91 (702) 123-4567" value="+91">
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group">
                    <div class="input-group form-input">
                      <input name="email" type="email" class="form-control b-0" placeholder="Email ID" value=""
                        required="">
                    </div>
                  </div>
                  <div class="form-group form-input">
                    <select name="current_qualification_level" id="current_qualification_level"
                      class="form-control bg-white">
                      <option value="">Select Option</option>
                      <option value="Nursing Jobs in UK">Nursing Jobs in UK</option>
                      <option value="Nursing Jobs In Malaysia">Nursing Jobs In Malaysia</option>
                      <option value="OET Coaching">OET Coaching</option>
                      <option value="Nursing Counselling">Nursing Counselling</option>
                      <option value="Radiotherapist Job">Radiotherapist Job</option>
                      <option value="I am ready for the Job">I am ready for the Job</option>
                    </select>
                    <span class="text-danger">
                    </span>
                  </div>
                  <div class="form-group form-input">
                    <select name="current_qualification_level" id="current_qualification_level"
                      class="form-control bg-white">
                      <option value="">Select State</option>
                      <option value="Andhra Pradesh">Andhra Pradesh</option>
                      <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                      <option value="Assam">Assam</option>
                      <option value="Bihar">Bihar</option>
                      <option value="Chhattisgarh">Chhattisgarh</option>
                      <option value="Goa">Goa</option>
                      <option value="Gujarat">Gujarat</option>
                      <option value="Haryana">Haryana</option>
                      <option value="Himachal Pradesh">Himachal Pradesh</option>
                      <option value="Jharkhand">Jharkhand</option>
                      <option value="Karnataka">Karnataka</option>
                      <option value="Kerala">Kerala</option>
                      <option value="Madhya Pradesh">Madhya Pradesh</option>
                      <option value="Maharashtra">Maharashtra</option>
                      <option value="Manipur">Manipur</option>
                      <option value="Meghalaya">Meghalaya</option>
                      <option value="Mizoram">Mizoram</option>
                      <option value="Nagaland">Nagaland</option>
                      <option value="Odisha">Odisha</option>
                      <option value="Punjab">Punjab</option>
                      <option value="Rajasthan">Rajasthan</option>
                      <option value="Sikkim">Sikkim</option>
                      <option value="Tamil Nadu">Tamil Nadu</option>
                      <option value="Telangana">Telangana</option>
                      <option value="Tripura">Tripura</option>
                      <option value="Uttar Pradesh">Uttar Pradesh</option>
                      <option value="Uttarakhand">Uttarakhand</option>
                      <option value="West Bengal">West Bengal</option>
                    </select>
                    <button type="submit" class="btn">Submit</button>
                    <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
                  </div>
                </div>

              </form>
            </div>

            <div class="edu_wraper box-style mt-5">
              {!! $row->description !!}
            </div>

            <!-- All Info Show in Tab -->
            <div class="tab_box_info mt-4">
              <ul class="nav nav-pills mb-3 light" id="pills-tab" role="tablist">
                @php
                  $tb = 1;
                @endphp
                @foreach ($row->getAllTabs as $tab)
                  <li class="nav-item">
                    <a class="nav-link {{ $tb == 1 ? 'active' : '' }}" id="{{ $tab->tab_slug }}-tab"
                      data-toggle="pill" href="#{{ $tab->tab_slug }}" role="tab"
                      aria-controls="{{ $tab->tab_slug }}" aria-selected="true">{{ $tab->tab_name }}</a>
                  </li>
                  @php
                    $tb++;
                  @endphp
                @endforeach
              </ul>

              <div class="tab-content" id="pills-tabContent">
                @php
                  $tbc = 1;
                @endphp
                @foreach ($row->getAllTabs as $tab)
                  <div class="tab-pane {{ $tbc == 1 ? 'active' : '' }}" id="{{ $tab->tab_slug }}" role="tabpanel"
                    aria-labelledby="{{ $tab->tab_slug }}-tab">
                    <div class="edu_wraper box-style">

                      <div id="accordionExample" class="accordion shadow circullum">
                        @foreach ($tab->getAllContent as $tc)
                          <div class="card">
                            <div id="heading{{ $tc->id }}" class="card-header bg-white shadow-sm border-0">
                              <h6 class="mb-0 accordion_title">
                                <a href="#" data-toggle="collapse" data-target="#collapse{{ $tc->id }}"
                                  aria-expanded="false" aria-controls="collapse{{ $tc->id }}"
                                  class="d-block position-relative collapsed text-dark collapsible-link py-2">
                                  {{ $tc->heading }}
                                </a>
                              </h6>
                            </div>
                            <div id="collapse{{ $tc->id }}" aria-labelledby="heading{{ $tc->id }}"
                              data-parent="#accordionExample" class="collapse">
                              <div class="card-body pl-3 pr-3">
                                {!! $tc->description !!}
                              </div>
                            </div>
                          </div>
                        @endforeach
                      </div>
                    </div>
                  </div>
                  @php
                    $tbc++;
                  @endphp
                @endforeach

              </div>
            </div>

          </div>

          <div class="col-lg-4 col-md-4">
            @if ($exams->count() > 0)
              <div class="single_widgets widget_category new-page-heading">
                <h5 class="title"><span>Important</span> Exams</h5>
                <ul>
                  @foreach ($exams as $row)
                    <li>
                      <a href="{{ url($row->exam_slug) }}">
                        {{ $row->exam_name }}<span><i class="ti-arrow-right"></i></span>
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif
            @if ($jobs->count() > 0)
              <div class="single_widgets widget_category new-page-heading">
                <h5 class="title"><span>Other</span> Jobs</h5>
                <ul>
                  @foreach ($jobs as $row)
                    <li>
                      <a href="{{ url($row->page_slug) }}">
                        {{ $row->page_name }}<span><i class="ti-arrow-right"></i></span>
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif
            <div class=" booking-form  single_widgets form-heading widget_category">
              <h5 class="title mb-3 text-center"><span>Get Free </span> Demo</h5>
              <div class="row align-items-center booking p-0">
                <form action="" method="post" class="tab-width">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <div class="input-group form-input">
                        <input name="name" type="text" class="form-control b-0" placeholder="Full Name*"
                          value="" required="">
                      </div>
                      <div class="input-group form-input mt-3">
                        <input class="form-control b-0 " type="text" placeholder="+91 (702) 123-4567"
                          value="+91">
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-12">
                    <div class="form-group">
                      <div class="input-group form-input">
                        <input name="email" type="email" class="form-control b-0" placeholder="Email ID"
                          value="" required="">
                      </div>
                    </div>
                    <div class="form-group form-input">
                      <select name="current_qualification_level" id="current_qualification_level"
                        class="form-control bg-white">
                        <option value="">Select Option</option>
                        <option value="">Nursing Jobs in UK</option>
                        <option value="">Nursing Jobs In Malaysia</option>
                        <option value="">OET Coaching</option>
                        <option value="">Nursing Counselling</option>
                        <option value="">Radiotherapist Job</option>
                        <option value="">I am ready for the Job</option>

                      </select>
                      <span class="text-danger">
                      </span>
                    </div>
                    <div class="form-group form-input">
                      <select name="current_qualification_level" id="current_qualification_level"
                        class="form-control bg-white">
                        <option value="">Select State</option>
                        <option value="">Andhra Pradesh</option>
                        <option value="">Arunachal Pradesh</option>
                        <option value="">Assam</option>
                        <option value="">Bihar</option>
                        <option value="">Chhattisgarh</option>
                        <option value="">Goa</option>
                        <option value="">Gujarat</option>
                        <option value="">Haryana</option>
                        <option value="">Himachal Pradesh</option>
                        <option value="">Jharkhand</option>
                        <option value="">Karnataka</option>
                        <option value="">Kerala</option>
                        <option value="">Madhya Pradesh</option>
                        <option value="">Maharashtra</option>
                        <option value="">Manipur</option>
                        <option value="">Meghalaya</option>
                        <option value="">Mizoram</option>
                        <option value="">Nagaland</option>
                        <option value="">Odisha</option>
                        <option value="">Punjab</option>
                        <option value="">Rajasthan</option>
                        <option value="">Sikkim</option>
                        <option value="">Tamil Nadu</option>
                        <option value="">Telangana</option>
                        <option value="">Tripura</option>
                        <option value="">Uttar Pradesh</option>
                        <option value="">Uttarakhand</option>
                        <option value="">West Bengal</option>
                      </select>
                      <span class="text-danger">
                      </span>
                    </div>
                  </div>

                  <div class="col-lg-12">
                    <div class="inline_edu_last demo-btn">
                      <a href="#" class="btn btn-theme enroll-btn">Submit Now<i class="ti-angle-right"></i></a>
                    </div>
                  </div>
                </form>

              </div>
            </div>
          </div>

        </div>

      </div>
    </section>
    <section>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="sec-heading center">
              <h2>Let’s <span class="theme-cl"> help you live</span> your dream</h2>
            </div>
          </div>
        </div>
        <div class="row mt-3 arrow_slide five_slide arrow_middle _wrk_prc_wrap active">
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/c1_1693905223.jpg"
                class="img-fluid" alt="UK">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  UK</h4>
                <a href="https://studyabroad.britannicaoverseas.com/uk" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/canada_1694003866.jpg"
                class="img-fluid" alt="Canada">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  Canada</h4>
                <a href="https://studyabroad.britannicaoverseas.com/canada" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/australia_1694003416.jpg"
                class="img-fluid" alt="Australia">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  Australia</h4>
                <a href="https://studyabroad.britannicaoverseas.com/australia" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/germany_1694003453.jpg"
                class="img-fluid" alt="Germany">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  Germany</h4>
                <a href="https://studyabroad.britannicaoverseas.com/germany" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/cyprus_1694003541.jpg"
                class="img-fluid" alt="Cyprus">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  Cyprus</h4>
                <a href="https://studyabroad.britannicaoverseas.com/cyprus" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/netherlands_1694003580.jpg"
                class="img-fluid" alt="Netherlands">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  Netherlands</h4>
                <a href="https://studyabroad.britannicaoverseas.com/netherlands" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/singapore_1694003784.jpg"
                class="img-fluid" alt="Singapore">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  Singapore</h4>
                <a href="https://studyabroad.britannicaoverseas.com/singapore" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/usa_1694003802.jpg"
                class="img-fluid" alt="USA">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  USA</h4>
                <a href="https://studyabroad.britannicaoverseas.com/usa" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/new-zealand_1694003819.jpg"
                class="img-fluid" alt="New Zealand">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  New Zealand</h4>
                <a href="https://studyabroad.britannicaoverseas.com/new-zealand" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
          <div class="singles_items">
            <div class="card shadow-0 mb-0">
              <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/india_1694003915.jpg"
                class="img-fluid" alt="India">
              <div class="card-header bg-light border-0 pl-4 pr-4">
                <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                  India</h4>
                <a href="https://studyabroad.britannicaoverseas.com/india" class="btn btn_apply w-100"
                  style="height:40px">View
                  Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="row justify-content-center mt-4">
          <a href="universities" class="btn btn-modern float-none">View all Destinations<span><i
                class="ti-arrow-right"></i></span></a>
        </div>
      </div>
    </section>
    @if ($exams->count() > 0)
      <section class="bg-light">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-12 col-md-12 mb-3">
              <div class="sec-heading center">
                <h2>Study <span class="theme-cl">Abroad Exams</span> with Britannica</h2>
              </div>
            </div>
          </div>

          <div class="row">
            @foreach ($exams as $row)
              <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="education_block_grid style_2 mb-4">
                  <div class="education_block_body">
                    <div class="course-short">{{ $row->exam_name }}</div>
                    <h4 class="bl-title"><a href="exam-detail">{{ $row->title }}</a></h4>
                  </div>
                  <div class="cources_info_style3">
                    <p class="mb-0">{{ $row->shortnote }}</p>
                  </div>
                  <div class="education_block_footer align-items-center p-3">
                    <div class="education_block_author"><a href="{{ url('exam/' . $row->exam_slug . '/overview') }}"
                        class="card-btn">Click
                        more info <i class="fa fa-arrow-right ml-1"></i></a></div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          <div class="row justify-content-center">
            <a href="{{ url('exams') }}" class="btn btn-modern float-none">View all Exams<span><i
                  class="ti-arrow-right"></i></span></a>
          </div>
        </div>
      </section>
    @endif
    <section class="new-testi">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-sm-12 text-center">
            <h2>What our <span class="theme-cl">students</span> are saying</h2>
          </div>
        </div>

        <div class="row mt-3 edu_cat_2 cat-3">
          <div class="col-lg-3 rating-box">
            <div class="rating _wrk_prc_wrap active">
              <p>42,150+ reviews</p>
              <div class="testi-rate">
                <i class="fa fa-star filled"></i>
                <i class="fa fa-star filled"></i>
                <i class="fa fa-star filled"></i>
                <i class="fa fa-star filled"></i>
                <i class="fa fa-star filled"></i>
              </div>
              <h3>4.9/5</h3>
              <div class="row justify-content-center"><a href="#" class="btn btn-modern float-none">Get free
                  counselling <span><i class="ti-arrow-right"></i></span></a></div>
            </div>
          </div>

          <div class="col-lg-9 text-center">
            <div class="reviews_third" id="reviews-slide">

              <div class="testimonial-wraps">
                <div class="testimonial-icon">
                  <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span>
                  </div>
                  <h4>Student Name</h4>
                </div>
                <div class="facts-detail">
                  <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                    velit nisi.</p>
                  <h5>Student from Delhi</h5>
                </div>
              </div>

              <div class="testimonial-wraps">
                <div class="testimonial-icon">
                  <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span>
                  </div>
                  <h4>Student Name</h4>
                </div>
                <div class="facts-detail">
                  <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                    velit nisi.</p>
                  <h5>Student from Delhi</h5>
                </div>
              </div>

              <div class="testimonial-wraps">
                <div class="testimonial-icon">
                  <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span>
                  </div>
                  <h4>Student Name</h4>
                </div>
                <div class="facts-detail">
                  <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                    velit nisi.</p>
                  <h5>Student from Delhi</h5>
                </div>
              </div>

              <div class="testimonial-wraps">
                <div class="testimonial-icon">
                  <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span>
                  </div>
                  <h4>Student Name</h4>
                </div>
                <div class="facts-detail">
                  <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                    velit nisi.</p>
                  <h5>Student from Delhi</h5>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- <section class="edu_cat_2 cat-10 pt-40 mt-5 pb-40">
                                                                                                                    <div class="container">
                                                                                                                      <div class="row">
                                                                                                                        <div class="col-lg-12 col-md-12">
                                                                                                                          <div class="prc_wrap">
                                                                                                                            <div class="prc_wrap_header">
                                                                                                                              <h4 class="property_block_title">Malaysia Nursing Jobs Benefits & Perks</h4>
                                                                                                                            </div>
                                                                                                                            <div class="prc_wrap-body text-bold">
                                                                                                                              <p><span>Competitive Salary : </span>Competitive and market-aligned salaries, often complemented by periodic salary reviews.</p>
                                                                                                                              <ul class="lists-3">
                                                                                                                                <li>Staff Nurse (Entry-Level): RM 2,500 to RM 3,500 (Monthly Salary)</li>

                                                                                                                                <li>Staff Nurse (Mid-Level): RM 3,500 to RM 5,500 (Monthly Salary)</li>

                                                                                                                                <li>Senior Staff Nurse or Charge Nurse: RM 5,500 to RM 7,000 (Monthly Salary)</li>

                                                                                                                                <li>Nurse Manager or Nursing Supervisor: RM 7,000 to RM 10,000 (Monthly Salary)</li>
                                                                                                                              </ul>
                                                                                                                              <div class="text-prnt">
                                                                                                                                <p><span>Accommodation Assistance : </span>Some employers may provide assistance or accommodation options for nurses, particularly for those relocating from abroad.</p>
                                                                                                                                <p><span>Health Insurance : </span>Comprehensive health insurance coverage, including medical, dental, and vision benefits for nurses and, in some cases, their families.</p>
                                                                                                                                <p><span>Annual Leave and Holidays : </span>Generous annual leave allowances and public holidays, allowing nurses to maintain a healthy work-life balance.</p>
                                                                                                                                <p><span>Professional Development : </span>Opportunities for continuous professional development, including access to training programs, workshops, and conferences to enhance nursing skills.</p>
                                                                                                                                <p><span>Retirement Benefits : </span>Contributory retirement savings plans or pension schemes to support nurses in planning for their future.</p>
                                                                                                                                <p><span>Bonuses and Incentives : </span>Performance-based bonuses, incentives, or recognition programs to reward nurses for their dedication and exceptional service.</p>
                                                                                                                                <p><span>Uniforms and Work Attire : </span>Provision of uniforms, work attire, or stipends to assist with the cost of professional clothing.</p>
                                                                                                                                <p><span>Transportation Allowance : </span>Some employers may offer transportation allowances or subsidies to support commuting expenses.</p>
                                                                                                                                <p><span>Employee Assistance Programs (EAP) : </span>Access to counseling services, mental health support, and wellness programs to promote the overall well-being of nurses.</p>
                                                                                                                                <p><span>Shift Differentials : </span>Additional compensation for nurses working evening, night, or weekend shifts, acknowledging the demands of non-traditional working hours.</p>
                                                                                                                                <p><span>Employee Discounts : </span>Discounts on healthcare services, facilities, or partnerships with local businesses to provide additional perks to nursing staff.</p>
                                                                                                                                <p><span>Support for Relocation : </span>Assistance with relocation, including visa processing, initial accommodation, and orientation support for nurses moving to Malaysia for work.</p>
                                                                                                                              </div>
                                                                                                                            </div>
                                                                                                                          </div>
                                                                                                                        </div>
                                                                                                                      </div>
                                                                                                                    </div>
                                                                                                                  </section> -->

    <!-- ============================ Course Detail ================================== -->

    <!-- ============================== Start Newsletter ================================== -->
    <section class="newsletter theme-bg inverse-theme">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-7 col-md-8 col-sm-12">
            <div class="text-center">
              <h2>Join Thousand of Happy Students!</h2>
              <p>Subscribe our newsletter & get latest news and updation!</p>
              <form class="sup-form">
                <input type="email" class="form-control sigmup-me" placeholder="Your Email Address"
                  required="required">
                <input type="submit" class="btn btn-theme" value="Get Started">
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer End -->

    <a id="back2Top" class="top-scroll" title="Back to top" href="#"><i class="ti-arrow-up"></i></a>
    </div>

    <style type="text/css">
      section {
        padding: 40px 0px 40px !important;
      }

      .job-heading h2 {
        font-size: 27px;
      }

      .btn.btn-modern {
        float: none;
      }

      .pt-40 {
        padding-top: 40px;
      }

      .pb-40 {
        padding-bottom: 40px;
      }

      .text-bold p span {
        font-weight: 600;
        color: #000;
      }

      .text-prnt {
        margin: 20px 0px 20px;
      }

      .text-prnt p {
        line-height: normal;
        color: #000;
        font-size: 14px;
      }

      .btn.btn-modern.dark:hover,
      .btn.btn-modern.dark:focus {
        background: #ffffff;
        color: #da0b4e !important;
      }

      .img {
        margin: 0px 0px 40px;
      }

      select.form-control:not([size]):not([multiple]) {
        height: 50px;
      }

      .demo-btn {
        text-align: center;
        display: block;
      }

      .form-heading h5 {
        font-size: 22px;
      }

      .form-heading span {
        color: #da0b4e;
      }

      .img img {
        width: 100%
      }

      .form-input input {
        height: 38px;
      }

      .form-input select {
        height: 40px !important;
      }

      .booking-form {
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
        border-radius: 5px;
      }

      .pra-pl p {
        padding-left: 24px;
      }

      .box-style {
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
      }

      .heading-padding h2 {
        padding: 10px;
        color: #da0b4e;
        font-size: 28px;
      }

      .open-button {
        background-color: #e4004a;
        color: white;
        padding: 10px 16px;
        border: none;
        cursor: pointer;
        opacity: 1;
        bottom: 23px;
        right: 28px;
        width: 280px;
      }

      /* The popup form - hidden by default */
      .form-popup {
        display: none;
        bottom: 0;
        right: 15px;
        border: 3px solid #f1f1f1;
        z-index: 9;
        position: fixed;
      }

      /* Add styles to the form container */
      .form-container {
        max-width: 300px;
        padding: 10px;
        background-color: white;
      }

      /* Full-width input fields */
      .form-container input[type=text],
      .form-container input[type=password] {
        width: 100%;
        padding: 15px;
        border: none;
      }

      /* When the inputs get focus, do something */
      .form-container input[type=text]:focus,
      .form-container input[type=password]:focus {
        background-color: #ddd;
        outline: none;
      }

      /* Set a style for the submit/login button */
      .form-container .btn {
        background-color: #da0b4e;
        color: white;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        width: 100%;
        margin-top: 10px;
      }

      .tab-width {
        width: 100%;
      }

      /* Add a red background color to the cancel button */
      .form-container .cancel {
        background-color: #000;
      }

      /* Add some hover effects to buttons */
      .form-container .btn:hover,
      .open-button:hover {
        opacity: 1;
      }

      .new-page-heading h5 {
        font-size: 25px;
        text-align: center;
      }

      .new-page-heading span {
        color: #da0b4e !important;
      }

      .form-heading h5 {
        font-size: 25px;
      }
    </style>
    <script>
      function openForm() {
        document.getElementById("myForm").style.display = "block";
      }

      function closeForm() {
        document.getElementById("myForm").style.display = "none";
      }
    </script>

    <!-- All Js -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/counterup.min.js"></script>
    <script src="assets/js/custom.js"></script>
  </body>

  </html>
@endsection
