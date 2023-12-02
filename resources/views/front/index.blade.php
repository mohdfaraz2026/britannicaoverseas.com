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
        <h1 class="big-header-capt cl_2 mb-0">Britannica Overseas Education Your Gateway to Global Education</h1>
        <p class="text-center">Welcome to Britannica Overseas Education, your trusted partner in realizing your dreams of pursuing world-class education. We take immense pride in being the bridge that connects you to an array of global opportunities in education.</p>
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
                      {{-- <input type="file" capture="enviroment" accept="image/*"> --}}
                      <input type="text" id="search" class="form-control"
                        placeholder="Search Universities and programs" />
                      <img src="{{ url('front/') }}/assets/img/search.svg" class="search-icon" alt="" />
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-3 pl-0 col-3">
                  <div class="form-group none">
                    <a onclick="check()" href="javascript:void()" class="btn search-btn full-width"
                      id="searchBtn">Search</a>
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
              <div class="col-lg-2 col-md-2 col-sm-12 text-white text-right">Choose Destination:</div>
              <div class="col-lg-10 col-md-10 col-sm-12 mini-btns pl-0">

                @foreach ($destinations as $row)
                  <a href="{{ url($row->destination_slug) }}">{{ $row->destination_name }}</a>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ============================ Hero Banner End ================================== -->
  <!-- ============================ Trips Facts Start ================================== -->
  <div class="trips_wrap full colored">
    <div class="container">
      <div class="row m-0">

        <div class="col-lg-4 col-md-4 col-sm-12">
          <div class="trips">
            <div class="trips_icons">
              <i class="ti-video-camera"></i>
            </div>
            <div class="trips_detail">
              <h4>8 Glorious Years</h4>
              <p>With years of expertise, we have established ourselves as a reliable and all-encompassing provider of educational services.</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-12">
          <div class="trips">
            <div class="trips_icons">
              <i class="ti-medall"></i>
            </div>
            <div class="trips_detail">
              <h4>Partner of over 1200 Universities</h4>
              <p>We take immense pride in being the bridge that connects you to an array of global opportunities in education.</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-12">
          <div class="trips none">
            <div class="trips_icons">
              <i class="ti-infinite"></i>
            </div>
            <div class="trips_detail">
              <h4>50+ Global Offices (Own + Franchise)</h4>
              <p>We are dedicated to assisting students from every corner of the globe in realizing and accomplishing their academic aspirations.</p>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="row justify-content-center mt-3 mb-3 text-center">
      <div class="col-lg-9 col-md-12 col-sm-12">
        <a href="{{ url('/sign-up/?return_to=') }}"
          style="background: #252c41"class=" banner-center-btn btn-modern dark rounded">Need Help? Get 1 on 1
          counselling</a>
      </div>
    </div>
  </div>
  <!-- ============================ Trips Facts Start ================================== -->

  <!-- ============================ Trips Facts Start ================================== -->
  <section class="we-offer-area text-center bg-gray">
    <div class="container">
      <div class="sec-heading center">
        <h2>How <span class="theme-cl">Do We</span> Work</h2>
      </div>
      <div class="row three_slide-dots arrow_middle">
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-pen-fancy"></i>
          <h4>Register Yourself / Sign Up</h4>
          <p>Ready to begin your academic journey? Our educational counseling services are tailored to empower you with the confidence and clarity needed to achieve your goals—just register for a counseling session with us to get started.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-comment fa-comments"></i>
          <h4>Test Preparation</h4>
          <p>Standardized test preparation is a pivotal component of your study abroad path, and our counselors are wholly committed to your success. We start by evaluating your academic history, English skills, and your chosen universities' criteria to identify the ideal tests for you.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-file-alt"></i>
          <h4>Academic Planning for Goal Clarity</h4>
          <p>Once we've established your educational objectives, we assist you in selecting the right academic programs, universities, and countries that align with your goals, providing the clarity you need for informed decisions about study options, scholarships, and career prospects.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-building"></i>
          <h4>University Shortlist</h4>
          <p>Our mission is to empower you with the knowledge and guidance needed to craft a tailored university shortlist that aligns with your academic and career aspirations, recognizing the uniqueness of your dreams and supporting you on this exciting journey.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-folder-open"></i>
          <h4>Document Guidance</h4>
          <p>Embarking on the journey of applying to international universities entails a meticulous documentation process, from providing document guidance to crafting outstanding SOPs, LORs, and resumes, we're your partners in this essential endeavor.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-address-card"></i>
          <h4>Application Submission and Tracking</h4>
          <p>Our counselors ensure the smooth submission of your university applications with well-organized and punctual document submissions, supported by our user-friendly real-time application tracking system to maintain accuracy and meet deadlines.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-wallet"></i>
          <h4>Finances Planning</h4>
          <p>Beyond academic dreams, studying abroad demands sound financial planning. Our counselors help with financial assessments, scholarship exploration, application guidance, budgeting, loan advice, and continuous support throughout your educational journey.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-passport"></i>
          <h4>Effortless Visa Support</h4>
          <p>Visa application is a pivotal part of your study abroad journey, and our seasoned counselors are here to ensure a seamless process. We offer Visa Guidance, Application Support, and Interview Preparation to make your transition as smooth as possible.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-plane-departure"></i>
          <h4>Post Visa Support</h4>
          <p>Our dedication extends beyond the visa; we're here to support you through your entire study abroad journey, providing Pre-Departure Briefing, Cultural Integration, and Ongoing Assistance. Your success and well-being remain our foremost concerns.</p>
        </div>
        <div class="item singles_item" style="height:400px;">
          <i class="fas fa-headphones-alt"></i>
          <h4>Talk to Counselor</h4>
          <p>Unlock the power of personalized guidance, steering students toward their dreams in international education. Whether it's choosing studies, scholarships, or careers, our counseling sessions illuminate the path to informed decisions</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 col-sm-12">
          <div class="about-short">
            <div class="sec-heading">
              <h2>Few <span class="theme-cl">Facts</span> About Us</h2>
            </div>
            <p>Britannica Overseas Education is your gateway to international education on a global stage. With over 8 years of expertise, we have established ourselves as a reliable and all-encompassing provider of educational services. We are dedicated to assisting students from every corner of the globe in realizing and accomplishing their academic aspirations. Our team of experienced consultants deeply comprehends the profound impact of education as a transformative experience. We provide customized guidance to aid you in selecting the perfect program and institution, streamlining the application procedure, and guaranteeing a smooth transition to your overseas studies.</p>
            <div class="cource_facts">
              <ul>
                <li><span class="theme-cl">500+</span>Universities</li>
                <li><span class="theme-cl">150K+</span>Courses</li>
                <li><span class="theme-cl">800+</span>Applications Made</li>
              </ul>
            </div>
            <a href="about" class="btn btn-modern float-left">Know More<span><i
                  class="ti-arrow-right"></i></span></a>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
          <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/edu_2.png" class="img-fluid"
              alt="">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--<section class="strengths pb-0">-->
  <!--  <div class="container">-->
  <!--    <div class="row">-->
  <!--      <div class="col-lg-12 col-sm-12 text-center">-->
  <!--        <h2>Our Core Strengths</h2>-->
  <!--      </div>-->
  <!--    </div>-->

  <!--    <div class="row mt-3">-->
  <!--      <div class="col-lg-4 text-center">-->
  <!--        <h3 class="orange">700+</h3>-->
  <!--        <h4>Global University Tie Ups</h4>-->
  <!--        <p class="text-center">Our students aren’t just pursuing their higher education, but their dreams and ambitions-->
  <!--          in eminent universities across the globe</p>-->
  <!--      </div>-->

  <!--      <div class="col-lg-4 text-center">-->
  <!--        <h3 class="green">65+</h3>-->
  <!--        <h4>Offices across the Globe</h4>-->
  <!--        <p class="text-center">We’re growing, we’re expanding and we’re doing that fast! Join the fastest growing-->
  <!--          EdTech brand in South and South-East Asia.</p>-->
  <!--      </div>-->

  <!--      <div class="col-lg-4 text-center">-->
  <!--        <h3 class="blue">25+</h3>-->
  <!--        <h4>Years of Industry Presence</h4>-->
  <!--        <p class="text-center">With over two decades of industry expertise, we know what’s best for you and that makes-->
  <!--          us really good at what we do!</p>-->
  <!--      </div>-->
  <!--    </div>-->

  <!--  </div>-->
  <!--</section>-->

  <section class="bg-light-1 pb-0">
    <div class="container">

      <div class="row mb-2">
        <div class="col-lg-12 col-sm-12 text-center">
          <h2>Britannica <span class="theme-cl">Services & </span> Offerings</h2>
        </div>
      </div>

      <div class="edu_cat_2 cat-10 pl-4 pr-4">
        <div class="row align-items-center">
          <div class="col-lg-7">
            <div class="about-short">
              <h3> Services For <b class="theme-cl">Students</b></h3>
              <p class="mb-4">Our services are designed to be comprehensive, empowering you to navigate every step of the
study abroad journey with confidence and success.</p>

              <h5 class="mb-3">Offerings</h5>
              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Virtual Coaching & Expert-Led Premium Admission Consultation</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Facilitating High-Value Scholarships and Study Loans</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Assistance with Applications, Admissions, and Visas</h4>
                </span>
              </span>

              <a href="student-services" class="btn btn-modern float-left mt-3">Know More<span><i
                    class="ti-arrow-right"></i></span></a>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/student2.png" class="img-fluid"
                alt="">
            </div>
          </div>
        </div>
      </div>

      <div class="edu_cat_2 cat-3 pl-4 pr-4">
        <div class="row align-items-center">

          <div class="col-lg-5">
            <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/partners.png" class="img-fluid"
                alt="">
            </div>
          </div>

          <div class="col-lg-7">
            <div class="about-short">
              <h3>Services For <b class="theme-cl">Partners</b></h3>
              <p class="mb-4"><em><b>"Your Success is Our Only Benchmark"</b></em> Partner with our experts and cutting-edge tech solutions to discover their game-changing impact on your business.</p>

              <h5 class="mb-3">Offerings</h5>
              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Customized business solutions Tailored to your Market</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Comprehensive Support for Operations, Events, and Marketing</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Access to Britannica's extensive Knowledge Repository</h4>
                </span>
              </span>

              <a href="partner-services" class="btn btn-modern float-left mt-3">Know More<span><i
                    class="ti-arrow-right"></i></span></a>
            </div>
          </div>
        </div>
      </div>

      <div class="edu_cat_2 cat-4 pl-4 pr-4">
        <div class="row align-items-center">

          <div class="col-lg-7">
            <div class="about-short">
              <h3>Services For <b class="theme-cl">Franchisees</b></h3>
              <p class="mb-4">At Britannica Overseas Education, we understand the unique needs and challenges faced by our franchisees. We are dedicated to providing comprehensive support and resources to ensure your success as a franchise partner.</p>

              <h5 class="mb-3">Offerings</h5>
              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Business solutions tailor made for your market</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Support for Operations, Events and Marketing</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Access to Britannica's rich Knowledge Repository</h4>
                </span>
              </span>

              <a href="franchise-services" class="btn btn-modern float-left mt-3">Know More<span><i
                    class="ti-arrow-right"></i></span></a>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/franchise.png" class="img-fluid"
                alt="">
            </div>
          </div>

        </div>
      </div>

      <div class="edu_cat_2 cat-6 mb-0 pl-4 pr-4">
        <div class="row align-items-center">

          <div class="col-lg-5">
            <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/university2.png"
                class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-7">
            <div class="about-short">
              <h3>Services For <b class="theme-cl">Universities</b></h3>
              <p class="mb-4">At Britannica Overseas Education, we take pride in being a bridge between universities and international students. Our dedication to facilitating academic pursuits has made us a reliable partner for universities worldwide.</p>

              <h5 class="mb-3">Assistances</h5>
              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Enroll students from various nationalities</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Leverage Britannica's vast recruitment network</h4>
                </span>
              </span>

              <span class="list_facts">
                <span class="list_facts_icons"><i class="ti-star"></i></span>
                <span class="list_facts_caption">
                  <h4>Amplify brand visibility and recognition</h4>
                </span>
              </span>

              <a href="universities-services" class="btn btn-modern float-left mt-3">Know More<span><i
                    class="ti-arrow-right"></i></span></a>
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
      @if ($destinations->count() > 0)
        <div class="row mt-3 arrow_slide five_slide arrow_middle _wrk_prc_wrap active">
          @foreach ($destinations as $row)
            <div class="singles_items">
              <div class="card shadow-0 mb-0">
                <img src="{{ asset($row->thumbnail_path) }}" class="img-fluid" alt="{{ $row->destination_name }}">
                <div class="card-header bg-light border-0 pl-4 pr-4">
                  <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
                    {{ $row->destination_name }}</h4>
                  <a href="{{ url($row->destination_slug) }}" class="btn btn_apply w-100" style="height:40px">View
                    Details</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif

      <div class="row justify-content-center mt-4">
        <a href="universities" class="btn btn-modern float-none">View all Destinations<span><i
              class="ti-arrow-right"></i></span></a>
      </div>
    </div>
  </section>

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

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">IELTS</div>
              <h4 class="bl-title"><a href="exam-detail">International English Language Testing System</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">International English Language Testing System (IELTS) is an international standardized
                test that measures the level...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">TOEFL</div>
              <h4 class="bl-title"><a href="exam-detail">Test of English as a Foreign Language</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">Test of English as a Foreign Language (TOEFL) is an international standardised test
                conducted to assess the level of English fluency of non-native speakers...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">PTE</div>
              <h4 class="bl-title"><a href="exam-detail">Pearson Test of English [PTE]</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">PTE (Pearson Test of English) is an English language proficiency test conducted by
                Pearson PCL group in association with Edexcel. Any person whose na...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">GRE</div>
              <h4 class="bl-title"><a href="exam-detail">Graduate Record Examination</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">Graduate Record Examination (GRE) is an international standardized test required for
                admission into Graduate schools in the US...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">GMAT</div>
              <h4 class="bl-title"><a href="exam-detail">Graduate Management Admission Test</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">Graduate Management Admission Test (GMAT) is conducted by GMAC for admission to nearly
                5400 management courses in various Business...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">SAT</div>
              <h4 class="bl-title"><a href="exam-detail">Scholastic Aptitude Test</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">SAT is an international standardized test required for admission into most of the
                colleges in the United States. It is also accepted...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
            </div>
          </div>
        </div>
      </div>
      <div class="row justify-content-center">
        <a href="#" class="btn btn-modern float-none">View all Exams<span><i
              class="ti-arrow-right"></i></span></a>
      </div>
    </div>
  </section>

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
                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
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
                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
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
                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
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
                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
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

              <div class="tab-content" id="myTabContent" style="margin:0px -10px">
                <div class="tab-pane fade active show pb-0" id="artical1" role="tabpanel"
                  aria-labelledby="artical1-tab" aria-expanded="true">
                  <div class="arrow_slide three_slide arrow_middle">
                    @foreach ($blogs as $row)
                      <!-- Single Slide -->
                      <div class="singles_items">
                        <div class="education_block_grid style_2">
                          <div class="education_block_thumb n-shadow">
                            <a href="{{ url($row->slug) }}"><img src="{{ asset($row->thumbnail_path) }}"
                                class="article-img" alt="{{ $row->title }}"></a>
                            <div class="cources_price">{{ $row->getCategory->category_name }}</div>
                          </div>
                          <div class="education_block_body">
                            <h4 class="bl-title"><a href="{{ url($row->slug) }}">{{ $row->title }}</a></h4>
                          </div>
                          <div class="cources_info_style3">
                            <ul>
                              <li><i class="ti-calendar mr-2"></i>{{ getFormattedDate($row->created_at, 'd M, Y') }}
                              </li>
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
  <section class="bg-cover newsletter inverse-theme"
    style="background:url({{ url('/front/') }}/assets/img/bg-sv.svg);" data-overlay="9">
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
  <!-- ================================= End Newsletter =============================== -->
  <!-- Content -->

  <script>
    function check() {
      var keyword = $("#search").val();
      //alert(keyword);
      //alert(`${start_date} ${to}`);
      if (keyword != '') {
        return new Promise(function(resolve, reject) {
          $('#searchBtn').text('Searching...');
          setTimeout(() => {
            $.ajax({
              url: "{{ url('common/search-university-and-program') }}",
              method: "GET",
              data: {
                keyword: keyword
              },
              success: function(data) {
                //alert(data);
                $(".sItems").show();
                $(".sItems").html(data);
                //$(".sItemsUl").html(data);
                $('#searchBtn').text('Search');
              }
            }).fail(err => {
              console('Failed');
            });
          }, 3000);
        });
      } else {
        $("#errsd").text('Please select start date');
      }
    }
  </script>
@endsection
