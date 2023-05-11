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
            <li class="facts-1"><a href="#">Universities In Canada</a></li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">Top Universities & Colleges in Canada- Universities, Rankings, Subjects & Top
              Programs</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->
<!-- Content -->
<section class="bg-light pt-4 pb-4">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-3 col-sm-12">
        <form class="form-inline addons hide-23 mb-2">
          <input class="form-control img-fluid" type="search" placeholder="Search Courses" aria-label="Search">
          <button class="btn my-2 my-sm-0" type="submit"><i class="ti-search"></i></button>
        </form>
        <div id="accordionExample" class="accordion shadow circullum hide-23 full-width">
          @include('front.filter-universities')
        </div>
      </div>
      <div class="col-lg-9 col-md-12 col-12">
        <div class="row align-items-center mb-3">
          <div class="col-lg-6 col-md-6 col-sm-12">We found <strong>{{ $total }}</strong> Universities for you</div>
          <div class="col-lg-6 col-md-6 col-sm-12 ordering">
            <div class="filter_wraps">
              <div class="dn db-991 mt30 mb0 show-23">
                <div id="main2"><a href="javascript:void(0)" class="btn btn-theme filter_open" onClick="openNav()"
                    id="open2">Show Filter<span class="ml-2"><i class="ti-arrow-right"></i></span></a></div>
              </div>
              <div class="dropdown">
                <a class="btn btn-custom text-white rounded dropdown-toggle" href="#" role="button"
                  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Sort by</a>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start">
                  <a class="dropdown-item" href="#">Popularity</a>
                  <a class="dropdown-item" href="#">Admin Rating</a>
                  <a class="dropdown-item" href="#">Highest Fees</a>
                  <a class="dropdown-item" href="#">Lowest Fees</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- all universities -->
        <div class="dashboard_container">
          <div class="dashboard_container_body">

            @foreach($rows as $row)
            <!-- Single University -->
            <div class="dashboard_single_course align-items-center">
              <div class="dashboard_single_course_thumb">
                <img src="{{ asset($row->logo_path) }}" class="img-fluid" alt="">
                <div class="dashboard_action"><a href="u{{ url($row->slug) }}" class="btn btn-ect">View Details</a>
                </div>
              </div>
              <div class="dashboard_single_course_caption">
                <div class="dashboard_single_course_head">
                  <div class="dashboard_single_course_head_flex mt-2">
                    <h4 class="dashboard_course_title"><a href="{{ url($row->slug) }}">{{ $row->name }}</a></h4>
                    <!-- <div class="dashboard_rats">
                      <div class="dashboard_rating">
                        <i class="ti-star filled"></i>
                        <i class="ti-star filled"></i>
                        <i class="ti-star filled"></i>
                        <i class="ti-star filled"></i>
                        <i class="ti-star"></i>
                      </div>
                      <span>4.0 (QS Rating)</span>
                    </div> -->
                  </div>
                  <div class="dc_head_right">
                    <div class="dropdown">
                      <a class="btn btn-theme text-white rounded dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Download"><span
                          class="d-none d-sm-inline">Downlaod</span></a>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start">
                        <a class="dropdown-item" href="#">Brochure</a>
                        <a class="dropdown-item" href="#">Fee Structure</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-12"><i class="ti-location-pin"></i> <strong>Location:</strong> {{ $row->address }},
                    {{ $row->city }}, {{ $row->state }}, {{ $row->country }}</div>
                </div>
                <div class="row mt-2">
                  <div class="col-md-4"><i class="fa fa-building"></i> <strong>Founded:</strong> {{ $row->founded }}
                  </div>
                  <div class="col-md-4"><i class="fa fa-graduation-cap"></i> <strong>Type:</strong> {{
                    $row->getInstType->type }}</div>
                  <div class="col-md-4"><i class="ti-user"></i> <strong>Courses:</strong> </div>
                </div>
                <div class="row mt-2 p-2">
                  <div class="col-md-3 col-6 pl-1 pr-1 mb-2"><a href="{{ url($row->slug.'/courses/') }}"
                      class="btn btn-theme-2 rounded w-100"><i class="fa fa-graduation-cap mr-1"></i> Bechlor</a></div>
                  <div class="col-md-3 col-6 pl-1 pr-1 mb-2"><a href="{{ url($row->slug.'/courses/') }}"
                      class="btn btn-theme-2 rounded w-100"><i class="fa fa-graduation-cap mr-1"></i> Master</a></div>
                  <div class="col-md-3 col-6 pl-1 pr-1 mb-2"><a href="{{ url($row->slug.'/courses/') }}"
                      class="btn btn-theme-2 rounded w-100"><i class="fa fa-graduation-cap mr-1"></i> Diploma</a></div>
                  <div class="col-md-3 col-6 pl-1 pr-1 mb-2"><a href="{{ url($row->slug.'/courses/') }}"
                      class="btn btn-theme-2 rounded w-100"><i class="fa fa-graduation-cap mr-1"></i> Ph.D</a></div>
                </div>
              </div>
            </div>
            @endforeach

          </div>

        </div>
        {!! $rows->links('pagination::bootstrap-4') !!}
      </div>
    </div>
  </div>
</section>
<!-- Content -->
<!-- Mobile Filter -->
<div id="filter-sidebar" class="filter-sidebar">
  <div class="filt-head">
    <h4 class="filt-first">Filter</h4>
    <a href="javascript:void(0)" class="closebtn" onClick="closeNav()">Close <i class="ti-close ml-1"></i></a>
  </div>
  <div class="show-hide-sidebar">
    <div class="sidebar-widgets">
      <!-- Search Form -->
      <form class="form-inline addons mb-3">
        <input class="form-control" type="search" placeholder="Search Courses" aria-label="Search">
        <button class="btn my-2 my-sm-0" type="submit"><i class="ti-search"></i></button>
        <div id="accordionExample" class="accordion shadow circullum full-width">
          @include('front.filter-universities')
        </div>
        <a class="btn btn-theme-2 full-width mb-2 text-white">Filter Result</a>
      </form>
    </div>
  </div>
</div>
<!-- Show more -->
<script>
  $(".show-more").click(function() {
  if ($(".text").hasClass("show-more-height")) {
  $(this).text("(Show Less)");
  } else {
  $(this).text("(Show More)");
  }
  $(".text").toggleClass("show-more-height");
  });
</script>

<script>
  function openNav() {
    document.getElementById("filter-sidebar").style.width = "320px";
  }
  function closeNav() {
    document.getElementById("filter-sidebar").style.width = "0";
  }
</script>
<script>
  function ApplyInstTypeFilter(val) {
    //alert(col+' '+val);
    window.open("{{ url($destination->destination_slug.'/') }}"+ "/" + val, '_SELF');
  }

  function ApplyStateFilter(val) {
    //alert(val);
    var value = 'FilterCity';
    $.ajax({
      url: "{{ url('remove-filter') }}",
      method: "GET",
      data: {
        value: value
      },
      success: function(b) {
        window.open("{{ url($destination->destination_slug.'/') }}"+ "/" + val + "-universities", '_SELF');
      }
    })
  }

  function ApplyCityFilter(val) {
    //alert(val);
    window.open("{{ url($destination->destination_slug.'/') }}"+ "/" + val + "-universities", '_SELF');
  }
  function removeFilter(a) {
    //alert(a);
    if (a != "") {
      $.ajax({
        url: "{{ url('remove-filter') }}",
        method: "GET",
        data: {
          value: a
        },
        success: function(b) {
          window.open("{{ url($destination->destination_slug.'/universities/') }}", '_SELF');
        }
      })
    }
  }
</script>
@endsection