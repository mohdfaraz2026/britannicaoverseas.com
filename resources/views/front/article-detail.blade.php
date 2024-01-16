@extends('front.layouts.main')
@push('seo_meta_tag')
  @include('front.layouts.dynamic_page_meta_tag')
@endpush
@push('breadcrumb_schema')
  <!-- breadcrumb schema Code -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "BreadcrumbList",
      "name": "{{ ucwords($meta_title) }}",
      "description": "{{ $meta_description }}",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "{{ url('/') }}"
      }, {
        "@type": "ListItem",
        "position": 2,
        "name": "{{ $article->getDestination->destination_name }}",
        "item": "{{ url($article->getDestination->destination_slug) }}"
      }, {
        "@type": "ListItem",
        "position": 3,
        "name": "{{ $article->title }}",
        "item": "{{ url()->current() }}"
      }]
    }
  </script>
  <!-- breadcrumb schema Code End -->
  <!-- webpage schema Code Destinations -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "webpage",
      "url": "{{ url()->current() }}",
      "name": "{{ $meta_title }}",
      "description": "{{ $meta_description }}",
      "inLanguage": "en-US",
      "keywords": ["{{ $meta_keyword }}"]
    }
  </script>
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
              <li class="facts-1">
                <a href="{{ url($article->getDestination->destination_slug) }}">
                  {{ $article->getDestination->destination_name }}
                </a>
              </li>
              <li class="facts-1">{{ $article->title }}</li>
            </ul>
            <div class="ed_header_caption mb-0">
              <h1 class="ed_title mb-0">{{ $article->title }}</h1>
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

            <div class="sec-heading">
              <h2>{{ $article->title }}</h2>
            </div>

            <div class="row align-items-center mb-3">
              @if ($article->author_id != null)
                <div class="col-8">
                  <div class="new-author">
                    <div class="img-div">
                      <img src="{{ userIcon($article->getUser->profile_picture ?? null) }}"
                        alt="{{ $article->getUser->name }}"><i class="fa fa-check-circle"></i>
                    </div>
                    <div class="cont-div">
                      <a href="#">{{ $article->getUser->name }} </a><span> Updated on -
                        {{ getFormattedDate($article->updated_at, 'M d, Y') }}</span>
                    </div>
                  </div>
                </div>
              @endif
              <div class="col-4">
                <div class="share-button">
                  <div class="share-button__back">
                    <a class="share__link" href="#" aria-label="Share This Page"><i
                        class="ti-facebook share__icon"></i></a>
                    <a class="share__link" href="#" aria-label="Share This Page"><i
                        class="ti-twitter share__icon"></i></a>
                    <a class="share__link" href="#" aria-label="Share This Page"><i
                        class="ti-instagram share__icon"></i></a>
                    <a class="share__link" href="#" aria-label="Share This Page"><i
                        class="ti-linkedin share__icon"></i></a>
                  </div>
                  <div class="share-button__front">
                    <p class="share-button__text">Share <i class="fa fa-share-alt"></i></p>
                  </div>
                </div>
              </div>
            </div>

            @if ($article->image_path != null)
              <img src="{{ asset($article->image_path) }}" alt="{{ $article->title }}">
            @endif
            <a href="{{ url($article->getDestination->destination_slug) }}" class="big-center-btn text-white">Study In
              {{ $article->getDestination->destination_name }}
            </a>
            <div class="edu_wraper">
              <h2>{{ $article->heading }}</h2>
              {!! $article->description !!}
              <a href="https://www.britannicaoverseas.com/book-demo" class="big-center-btn btn-theme text-white rounded">
                Enquiry Now</a>

              <div id="accordionExample" class="accordion circullum">
                <div class="card mt-4 mb-4 shadow-0">
                  <div id="headingOne" class="card-header border-0 pl-4 pr-4 bg-light">
                    <h3 class="mb-0"><a data-toggle="collapse" data-target="#collapseOne" aria-expanded="false"
                        role="button" aria-controls="collapseOne"
                        class="d-block position-relative text-dark collapsible-link">Table of
                        Content</a></h3>
                  </div>

                  <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse">
                    <div class="card-body pl-4 pr-4 bg-light">
                      <div class="table-of-content">
                        <ul>

                          @foreach ($article->getAllMasterContent as $row)
                            <li><a href="#content{{ $row->id }}">{{ $row->heading }}</a>
                              @if ($row->getAllChild->count() > 0)
                                <ul>
                                  @foreach ($row->getAllChild as $ch)
                                    <li><a href="#content{{ $ch->id }}">{{ $ch->heading }}</a></li>
                                  @endforeach
                                </ul>
                              @endif
                            </li>
                          @endforeach
                          {{-- @if ($faqs->count() > 0)
                        <li><a href="#Frequently-Asked-Questions">Frequently Asked Questions</a></li>
                        @endif
                        @if ($destinations->count() > 0)
                        <li><a href="#Destinations">Study Abroad Destinations</a></li>
                        @endif --}}
                        </ul>
                      </div>
                    </div>
                  </div>

                </div>
              </div>

              {!! $article->description2 !!}

              @foreach ($article->getAllMasterContent as $row)
                <div id="content{{ $row->id }}">
                  <h2>{{ $row->heading }}</h2>
                  {!! $row->description !!}
                </div>
                @if ($row->getAllChild->count() > 0)
                  @foreach ($row->getAllChild as $ch)
                    <div id="content{{ $ch->id }}">
                      <h3>{{ $ch->heading }}</h3>
                      {!! $ch->description !!}
                    </div>
                  @endforeach
                @endif
              @endforeach

            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4 col-md-4">

          @if (session()->has('smsg'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <span id="smsg">{{ session()->get('smsg') }}</span>
            </div>
          @endif
          @if (session()->has('emsg'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <span id="emsg">{{ session()->get('emsg') }}</span>
            </div>
          @endif

          <div class="single_widgets widget_category">
            <h5 class="title mb-3">Get in touch</h5>
            <div class="row align-items-center booking p-0">

              <form action="{{ url('inquiry/exam-page') }}" method="post">
                @csrf
                <input type="hidden" name="retpath" value="{{ url()->current() }}">
                <input type="hidden" name="intrest" value="{{ $article->title }}">
                <div class="col-lg-12">
                  <div class="form-group">
                    <div class="input-group">
                      <input name="name" type="text" class="form-control b-0" placeholder="Full Name*"
                        value="{{ old('name') }}" required="">
                    </div>
                    @error('name')
                      <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>
                </div>

                <div class="col-12">
                  <div class="row">
                    <div class="col-4 pr-0">
                      <select name="c_code" class="form-control bg-white p-2" style="height:50px" required>
                        <option value="">Select</option>
                        @foreach ($countries as $row)
                          <option value="{{ $row->phonecode }}" {{ $row->phonecode == 91 ? 'selected' : '' }}>
                            {{ $row->iso3 }}
                            +({{ $row->phonecode }})</option>
                        @endforeach
                      </select>
                      @error('c_code')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                    <div class="col-8 pl-1">
                      <div class="form-group">
                        <div class="input-group">
                          <input name="mobile" type="text" class="form-control b-0 bg-white"
                            placeholder="Mobile/WhatsApp No*" value="{{ old('mobile') }}" required="">
                        </div>
                        @error('mobile')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group">
                    <div class="input-group">
                      <input name="email" type="email" class="form-control b-0" placeholder="Email ID"
                        value="{{ old('email') }}" required="">
                    </div>
                    @error('email')
                      <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="social-login mb-3 d-flex align-items-center">
                    <ul>
                      <li class="b-0 p-0" style="width:auto">
                        <input id="reg" class="checkbox-custom m-0" name="reg" type="checkbox" required>
                        <label for="reg" class="checkbox-custom-label m-0 float-left">I accept the</label>
                        <a href="{{ url('terms-conditions') }}" class="theme-cl font-size-13 m-0">
                          <u class="ml-2">Terms & Conditions</u>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group"><button class="slot-btn" type="submit">Submit</button></div>
                </div>
              </form>

            </div>
          </div>
        </div>

      </div>

    </div>
  </section>
  <!-- Content -->
  <script>
    $('a[href*="#"]')
      .not('[href="#"]')
      .not('[href="#0"]')
      .click(function(event) {
        if (
          location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') &&
          location.hostname == this.hostname
        ) {
          var target = $(this.hash);
          target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
          if (target.length) {
            event.preventDefault();
            $('html, body').animate({
              scrollTop: target.offset().top - 80
            }, 500, function() {});
          }
        }
      });
  </script>
@endsection
