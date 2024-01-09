<!-- Breadcrumb -->
<div class="image-cover ed_detail_head lg" style="background:url({{ url('/front/') }}/assets/img/ub.jpg);"
  data-overlay="8">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12 col-md-12">
        <div class="ed_detail_wrap light">
          <ul class="cources_facts_list">
            <li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
            <li class="facts-1"><a href="#">Digital Marketing</a></li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">Britannica Team</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->

<!-- Content -->
<section class="bg-light pb-3">
  <div class="container">
    <div class="row">

      <div class="col-lg-12 col-md-12 col-12">

        <!-- all universities -->
        <div class="dashboard_container bg-transparent shadow-0">
          <div class="dashboard_container_body">

            <div id="accordionExample" class="accordion shadow circullum">

              <div class="card mb-3 p-4">

                <div class="row align-items-center">
                  <div class="col-md-3"><img data-src="{{ url('front/') }}/assets/img/user-5.jpg"
                      class="rounded img-fluid mb-4"></div>
                  <div class="col-md-9">
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                      Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                      printer took a galley of type and scrambled it to make a type specimen book. Lorem Ipsum is simply
                      dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard
                      dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to
                      make a type specimen book. Lorem Ipsum is simply dummy text of the printing and typesetting
                      industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                      unknown printer took a galley of type and scrambled it to make a type specimen book. Lorem Ipsum
                      is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's
                      standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
                      scrambled it to make a type specimen book.</p>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">

                    <h4 class="b-b pb-2 theme-cl">Highlights</h4>
                    <ul class="lists-3 mt-3">
                      <li>Engaged with content development and SEO</li>
                      <li>Studied B.Sc. from the University of Calcutta</li>
                      <li>Formerly worked in an esteemed E-commerce sector</li>
                      <li>Engaged with content development and SEO</li>
                      <li>Studied B.Sc. from the University of Calcutta</li>
                      <li>Formerly worked in an esteemed E-commerce sector</li>
                      <li>Studied B.Sc. from the University of Calcutta</li>
                    </ul>

                    <h4 class="b-b pb-2 theme-cl mt-4">Education</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                      Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                      printer took a galley of type and scrambled it to make a type specimen book.</p>

                    <h4 class="b-b pb-2 theme-cl mt-4">Skills</h4>
                    <div class="rating-bars">
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">HTML</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating high" data-rating="4.7">
                            <span class="rating-bars-rating-inner" style="width: 85%;"></span>
                          </span>
                          <strong>85%</strong>
                        </span>
                      </div>
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">CSS</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating good" data-rating="3.9">
                            <span class="rating-bars-rating-inner" style="width: 75%;"></span>
                          </span>
                          <strong>75%</strong>
                        </span>
                      </div>
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">SEO</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating mid" data-rating="3.2">
                            <span class="rating-bars-rating-inner" style="width: 52.2%;"></span>
                          </span>
                          <strong>53%</strong>
                        </span>
                      </div>
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">PHP</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating poor" data-rating="2.0">
                            <span class="rating-bars-rating-inner" style="width:20%;"></span>
                          </span>
                          <strong>20%</strong>
                        </span>
                      </div>
                    </div>

                    <h4 class="b-b pb-2 theme-cl mt-4">Experience</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                      Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                      printer took a galley of type and scrambled it to make a type specimen book.</p>

                    <h4 class="b-b pb-2 theme-cl mt-4">Hobbies</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                      Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                      printer took a galley of type and scrambled it to make a type specimen book.</p>

                    <h4 class="b-b pb-2 theme-cl mt-4">About Britannica</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                      Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                      printer took a galley of type and scrambled it to make a type specimen book.</p>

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

@extends('front.layouts.main')
@push('seo_meta_tag')
  @include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
  <section class="bg-light pt-0">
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
                <li class="nav-item"><a class="nav-link" id="artical2-tab" data-toggle="tab" href="#artical2"
                    role="tab" aria-controls="profile" aria-selected="false" aria-expanded="false">Artical Name 2</a>
                </li>
                <li class="nav-item"><a class="nav-link" id="artical3-tab" data-toggle="tab" href="#artical3"
                    role="tab" aria-controls="contact" aria-selected="false" aria-expanded="false">Artical Name
                    3</a></li>
              </ul>

              <div class="tab-content" id="myTabContent" style="margin:0px -10px">
                <div class="tab-pane fade active show pb-0" id="artical1" role="tabpanel"
                  aria-labelledby="artical1-tab" aria-expanded="true">
                  <div class="arrow_slide three_slide arrow_middle">

                    <!-- Single Slide -->
                    <div class="singles_items">
                      <div class="education_block_grid style_2">
                        <div class="education_block_thumb n-shadow">
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-1.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">MBBS</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-2.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">MBA</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-3.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">LAW</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-4.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">P.HD</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-1.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">MBBS2</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-2.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">MBA</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-3.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">LAW</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-4.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">P.HD</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-1.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">MBBS3</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-2.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">MBA</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-3.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">LAW</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
                          <a href="article-detail.html"><img data-src="{{ url('front/') }}/assets/img/co-4.jpg"
                              class="img-fluid" alt=""></a>
                          <div class="cources_price">P.HD</div>
                        </div>
                        <div class="education_block_body">
                          <h4 class="bl-title"><a href="article-detail.html">Lorem Ipsum is simply dummy text of the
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
        <a href="articles.html" class="btn btn-modern float-none">View all Articals<span><i
              class="ti-arrow-right"></i></span></a>
      </div>

    </div>
  </section>
  <!-- Content -->
@endsection
