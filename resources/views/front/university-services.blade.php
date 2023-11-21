@extends('front.layouts.main')
@push('seo_meta_tag')
  @include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
  <!-- Breadcrumb -->
  <div class="image-cover ed_detail_head lg" style="background:url({{ asset('front/') }}/assets/img/ub.jpg);"
    data-overlay="8">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12 col-md-12">
          <div class="ed_detail_wrap light">
            <ul class="cources_facts_list">
              <li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
              <li class="facts-1">Services for Universities</li>
            </ul>
            <h1 class="big-header-capt cl_2 mt-4 mb-0">Services for Universities</h1>
            <p class="font-size-16 mb-0">When you choose Britannica Overseas Education, you are not just choosing a
              consultancy firm; you are choosing a partner that is dedicated to helping you achieve your dreams of
              studying abroad. Our services are designed to be comprehensive, empowering you to navigate every step of the
              study abroad journey with confidence and success.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Breadcrumb -->

  <!-- Content -->
  <section>
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7">
          <div class="about-short">
            <h3>Virtual Coaching <b class="theme-cl">and Counselling:</b></h3>
            <p class="font-size-16">In today's interconnected world, physical distances should not hinder your aspirations
              to study abroad. At Britannica Overseas Education, we understand that and are pleased to offer comprehensive
              virtual coaching and counselling services. Our virtual platform has been designed to provide you with the
              same level of support, guidance, and expertise as an in-person consultation.</p>
            <p class="font-size-16">Through virtual coaching, we can schedule one-on-one counselling sessions that suit
              your time zone and availability. Our experienced consultants are well-versed in virtual communication and
              will provide you with guidance tailored to your unique aspirations. Whether you're exploring study options,
              seeking information on universities, or needing assistance with your application, we are just a click away.
            </p>
            <p class="font-size-16">Our virtual counselling covers every aspect of the study abroad journey, including
              program selection, application assistance, visa procedures, and even pre-departure preparations. You'll find
              that our virtual coaching is both interactive and comprehensive, ensuring you receive the guidance you need
              to fulfill your dreams of studying abroad.</p>
            <a href="#" class="btn btn-modern float-left mt-2">Enquire Now<span><i
                  class="ti-arrow-right"></i></span></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/virtual-coaching.png"
              class="img-fluid" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-5">
          <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/application-visa.png"
              class="img-fluid" alt="">
          </div>
        </div>
        <div class="col-lg-7">
          <div class="about-short">
            <h3>Applications, <b class="theme-cl">Admissions & Visas:</b></h3>
            <p class="font-size-16">Navigating the complex process of applying to foreign universities and securing
              admission can be a daunting task. Britannica Overseas Education is here to simplify this journey for you.
              Our experienced team has a deep understanding of the application procedures and admission requirements of
              universities worldwide.</p>
            <p class="font-size-16">From the moment you decide to embark on your international academic journey, we assist
              you with every aspect of the application process. This includes gathering the necessary documents, filling
              out application forms, and submitting them to the universities of your choice. We understand the unique
              requirements of different institutions and ensure your application is tailored to meet them.</p>
            <p class="font-size-16">Our expertise also extends to visa procedures, where we guide you through the
              application process, document preparation, and interview readiness. We work tirelessly to ensure that your
              visa application is a success, leaving you stress-free and ready to embark on your journey.</p>
            <a href="#" class="btn btn-modern float-left mt-2">Enquire Now<span><i
                  class="ti-arrow-right"></i></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7">
          <div class="about-short">
            <h3>High Value Scholarships <b class="theme-cl">and Study Loans:</b></h3>
            <p class="font-size-16">We understand that financing your international education is one of the critical
              aspects of your planning. That's why Britannica Overseas Education is dedicated to helping you explore
              high-value scholarships and study loans. We have access to a vast database of scholarship opportunities
              offered by universities and institutions worldwide.</p>
            <p class="font-size-16">Our team will assist you in identifying scholarships that align with your academic
              goals and financial needs. Whether you're seeking merit-based scholarships, need-based awards, or grants for
              specific programs, we'll guide you through the application process.</p>
            <p class="font-size-16">In addition to scholarships, we can also provide expert guidance on study loans,
              helping you secure financial assistance that makes studying abroad an affordable reality. We have the
              knowledge and connections to explore various loan options that are convenient and suitable for your needs.
            </p>
            <p class="font-size-16">Contact us today to explore our services, and begin your remarkable journey to a
              global education that opens doors to a world of opportunities and experiences. Your future awaits – and
              we're here to help you make it extraordinary.</p>
            <a href="#" class="btn btn-modern float-left mt-2">Enquire Now<span><i
                  class="ti-arrow-right"></i></span></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/scholarship-loan.png"
              class="img-fluid" alt="">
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
            <h2>Let’s <span class="theme-cl"> help you live</span> your dream</h2>
          </div>
        </div>
      </div>
      @if ($destinations->count() > 0)
        <div class="row mt-3 arrow_slide five_slide arrow_middle _wrk_prc_wrap active bg-white">
          @foreach ($destinations as $row)
            <div class="singles_items">
              <div class="card shadow-0 mb-0">
                <img src="{{ asset($row->thumbnail_path) }}" class="img-fluid" alt="{{ $row->destination_name }}">
                <div class="card-header bg-light border-0 pl-4 pr-4">
                  <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in {{ $row->destination_name }}
                  </h4>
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

  <section style="background:url({{ url('front/') }}/assets/img/testimonial.png)">
    <div class="container">

      <div class="row justify-content-center">
        <div class="col-lg-6">
          <div class="sec-heading">
            <p class="text-center mb-2">What Students Say About us?</p>
            <h2><span class="theme-cl">Reviews</span> By Our Success & Top Students</h2>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div id="testimonials_style" class="slick-carousel-3 arrow_middle">
            <div class="testimonial-detail">
              <div class="client-detail-box">
                <div class="pic"><img src="{{ url('front/') }}/assets/img/user-1.jpg" alt=""></div>
                <div class="client-detail">
                  <h3 class="testimonial-title">Adam Alloriam</h3>
                  <span class="post">Web Developer</span>
                </div>
              </div>
              <p class="description">"Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem commodi eligendi
                facilis itaque minus non odio, quaerat ullam eligendi facilis itaque minus non odio, quaerat ullam unde
                unde voluptatum Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem commodi eligendi."</p>
            </div>

            <div class="testimonial-detail">
              <div class="client-detail-box">
                <div class="pic"><img src="{{ url('front/') }}/assets/img/user-2.jpg" alt=""></div>
                <div class="client-detail">
                  <h3 class="testimonial-title">Illa Millia</h3>
                  <span class="post">Project Manager</span>
                </div>
              </div>
              <p class="description">"Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem commodi eligendi
                facilis itaque minus non odio, quaerat ullam unde voluptatum eligendi facilis itaque minus non odio,
                quaerat ullam unde Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem commodi eligendi."</p>
            </div>

            <div class="testimonial-detail">
              <div class="client-detail-box">
                <div class="pic"><img src="{{ url('front/') }}/assets/img/user-3.jpg" alt=""></div>
                <div class="client-detail">
                  <h3 class="testimonial-title">Rout Millance</h3>
                  <span class="post">Web Designer</span>
                </div>
              </div>
              <p class="description">"Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem commodi eligendi
                facilis itaque minus non odio, quaerat ullam unde voluptatum Lorem ipsum dolor sit amet, consectetur
                adipisicing elit. Autem commodi eligendi."</p>
            </div>

            <div class="testimonial-detail">
              <div class="client-detail-box">
                <div class="pic"><img src="{{ url('front/') }}/assets/img/user-4.jpg" alt=""></div>
                <div class="client-detail">
                  <h3 class="testimonial-title">williamson</h3>
                  <span class="post">Web Developer</span>
                </div>
              </div>
              <p class="description">"Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem commodi eligendi
                facilis itaque minus non odio, quaerat ullam unde voluptatum eligendi facilis itaque minus non odio,
                quaerat ullam unde ?"</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Content -->
@endsection
