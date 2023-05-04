@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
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
            <li class="facts-1"><a href="#">Faqs</a></li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">Faqs</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->
<!-- Content -->
<section class="min-sec">
  <div class="container">

    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12">
        <div class="sec-heading">
          <h2>FAQs</h2>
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
@endsection
