@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<!-- Breadcrumb -->
<div class="image-cover ed_detail_head lg" style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
<div class="container">
<div class="row align-items-center justify-content-center">
<div class="col-lg-2 col-md-2 col-6"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid circle" alt=""></div>
<div class="col-lg-10 col-md-10">
<div class="ed_detail_wrap light">
<ul class="cources_facts_list">
<li class="facts-1"><a href="#">MBA In Canada</a></li>
<li class="facts-1"><a href="#">U Of T</a></li>
<li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
</ul>
<div class="ed_header_caption">
<h1 class="ed_title">MBA In Canada: Colleges, Fees, Deadlines, Scholarships, Jobs & Salary</h1>
<ul>
<li><i class="ti-location-pin"></i><span>Location:</span> Toronto, Ontario</li>
<li><i class="fa fa-graduation-cap"></i><span>Type:</span> Public/ Private</li>
<li><i class="ti-user"></i><span>Courses:</span> 50</li>
<li><i class="fa fa-building"></i><span>Founded:</span> 1827</li>
<li><i class="fa fa-globe"></i><span>World Rank:</span> 114</li>
</ul>
</div>

<div class="head-btns">
<a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-white-t-theme"><i class="ti-download mr-1"></i> Download Brochure</a>
<a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-white-theme"><i class="ti-user mr-1"></i> Get free counselling</a>
<a href="write-a-review.html" class="btn btn-white-t-theme"><i class="ti-pencil-alt mr-1"></i> Write a review</a>
</div>
</div>
</div>

</div>
</div>
</div>
<!-- Breadcrumb -->
<!-- Menu -->
<div class="container">
<div class="new-links">
<ul class="vertically-scrollbar">
<li><a href="university-profile.html">Overview</a></li>
<li class="active"><a href="all-programs.html">Courses & Fees</a></li>
<li><a href="#">Admission</a></li>
<li><a href="#">Ranking</a></li>
<li><a href="#">Gallery</a></li>
<li><a href="#">Scholarship</a></li>
<li><a href="#">Placements</a></li>
<li><a href="#">Accommodation</a></li>
<li><a href="reviews.html">Reviews</a></li>
</ul>
</div>
</div>
<!-- Menu -->
<!-- Content -->
<section class="bg-light pt-4 pb-4">
<div class="container">
<div class="row">

<div class="col-lg-8 col-md-8">

<!-- Course details -->
<div class="edu_wraper">
<h2 class="edu_title">Showing courses based on your selection</h2>
<table class="table table-striped mb-0 mt-3 b-l b-r b-b">
<tbody>
<tr>
<th colspan="4" class="bg-primary text-white" style="font-size:18px">Bachelor of Applied Arts and Design</th>
</tr>
<tr>
<td width="10"><i class="ti-flag-alt text-primary"></i></td>
<td><strong>Study Mode</strong></td>
<td>:</td>
<td>Full Time</td>
</tr>
<tr>
<td><i class="ti-files text-primary"></i></td>
<td><strong>Level</strong></td>
<td>:</td>
<td>Under Graduate</td>
</tr>
<tr>
<td><i class="ti-time text-primary"></i></td>
<td><strong>Duration</strong></td>
<td>:</td>
<td>4 Years</td>
</tr>
<tr>
<td><i class="ti-calendar text-primary"></i></td>
<td><strong>Intake</strong></td>
<td>:</td>
<td>March 2022 - August 2022</td>
</tr>
<tr>
<td><i class="ti-money text-primary"></i></td>
<td><strong>Tution Fees</strong></td>
<td>:</td>
<td>N/A</td>
</tr>
</tbody>
</table>
</div>

<!-- Overview -->
<div class="edu_wraper">
<div class="show-more-box">
<div class="text show-more-height">
<h2 class="edu_title">Course Overview</h2>
<p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.</p>
<h6>Requirements</h6>
<ul class="lists-3 mb-3">
<li>At vero eos et accusamus et iusto odio dignissimos ducimus</li>
<li>At vero eos et accusamus et iusto odio dignissimos ducimus</li>
<li>At vero eos et accusamus et iusto odio dignissimos ducimus</li>
<li>At vero eos et accusamus et iusto odio dignissimos ducimus</li>
<li>At vero eos et accusamus et iusto odio dignissimos ducimus</li>
</ul>
</div>
<div class="show-more">(Show More)</div>
</div>
</div>

<!-- Call to action -->
<div class="justify-content-center align-content-center text-center mb-4 font-weight-bold">
GET DETAILS ON FEE, ADMISSION, INTAKE <a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-theme-2 ml-2 rounded rounded-circle">Call to action</a>
</div>

<div id="accordionExample" class="accordion shadow circullum">

<!-- Top Trending Universities -->
<div class="card">
<div id="headingFive" class="card-header bg-white shadow-sm border-0">
<h6 class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive" class="d-block position-relative collapsed text-dark collapsible-link py-2">Top Trending Universities</a></h6>
</div>
<div id="collapseFive" aria-labelledby="headingFive" data-parent="#accordionExample" class="collapse show">
<div class="card-body pl-4 pr-4">

<div class="row">
<div class="col-lg-12 col-md-12 col-sm-12 p-0">

<div class="arrow_slide two_slide-dots arrow_middle">

<!-- Single Slide -->
<div class="singles_items">
<div class="education_block_grid style_2">
<div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/co-1.jpg" class="img-fluid" alt=""></div>
<div class="education_block_body"><h4 class="bl-title"><a href="university-profile.html">University name type here</a></h4></div>
<div class="cources_info_style3">
<ul>
<li><i class="ti-eye mr-2"></i>8682 Views</li>
<li><i class="ti-time mr-2"></i>6h 40min</li>
<li><i class="ti-star text-warning mr-2"></i>4.7 Reviews</li>
</ul>
</div>
<div class="education_block_footer pl-3 pr-3">
<div class="education_block_author">
<div class="path-img border-primary border"><a href="country-page.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
</div>
<a href="all-programs.html"><div class="btn btn-theme size-xs"><i class="ti-eye mr-2"></i>View all courses</div></a>
</div>
</div>
</div>

<!-- Single Slide -->
<div class="singles_items">
<div class="education_block_grid style_2">
<div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/co-2.jpg" class="img-fluid" alt=""></div>
<div class="education_block_body"><h4 class="bl-title"><a href="university-profile.html">University name type here</a></h4></div>
<div class="cources_info_style3">
<ul>
<li><i class="ti-eye mr-2"></i>8682 Views</li>
<li><i class="ti-time mr-2"></i>6h 40min</li>
<li><i class="ti-star text-warning mr-2"></i>4.7 Reviews</li>
</ul>
</div>
<div class="education_block_footer pl-3 pr-3">
<div class="education_block_author">
<div class="path-img border-primary border"><a href="country-page.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
</div>
<a href="all-programs.html"><div class="btn btn-theme size-xs"><i class="ti-eye mr-2"></i>View all courses</div></a>
</div>
</div>
</div>

<!-- Single Slide -->
<div class="singles_items">
<div class="education_block_grid style_2">
<div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/co-3.jpg" class="img-fluid" alt=""></div>
<div class="education_block_body"><h4 class="bl-title"><a href="university-profile.html">University name type here</a></h4></div>
<div class="cources_info_style3">
<ul>
<li><i class="ti-eye mr-2"></i>8682 Views</li>
<li><i class="ti-time mr-2"></i>6h 40min</li>
<li><i class="ti-star text-warning mr-2"></i>4.7 Reviews</li>
</ul>
</div>
<div class="education_block_footer pl-3 pr-3">
<div class="education_block_author">
<div class="path-img border-primary border"><a href="country-page.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
</div>
<a href="all-programs.html"><div class="btn btn-theme size-xs"><i class="ti-eye mr-2"></i>View all courses</div></a>
</div>
</div>
</div>

<!-- Single Slide -->
<div class="singles_items">
<div class="education_block_grid style_2">
<div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/co-4.jpg" class="img-fluid" alt=""></div>
<div class="education_block_body"><h4 class="bl-title"><a href="university-profile.html">University name type here</a></h4></div>
<div class="cources_info_style3">
<ul>
<li><i class="ti-eye mr-2"></i>8682 Views</li>
<li><i class="ti-time mr-2"></i>6h 40min</li>
<li><i class="ti-star text-warning mr-2"></i>4.7 Reviews</li>
</ul>
</div>
<div class="education_block_footer pl-3 pr-3">
<div class="education_block_author">
<div class="path-img border-primary border"><a href="country-page.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
</div>
<a href="all-programs.html"><div class="btn btn-theme size-xs"><i class="ti-eye mr-2"></i>View all courses</div></a>
</div>
</div>
</div>

<!-- Single Slide -->
<div class="singles_items">
<div class="education_block_grid style_2">
<div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/co-5.jpg" class="img-fluid" alt=""></div>
<div class="education_block_body"><h4 class="bl-title"><a href="university-profile.html">University name type here</a></h4></div>
<div class="cources_info_style3">
<ul>
<li><i class="ti-eye mr-2"></i>8682 Views</li>
<li><i class="ti-time mr-2"></i>6h 40min</li>
<li><i class="ti-star text-warning mr-2"></i>4.7 Reviews</li>
</ul>
</div>
<div class="education_block_footer pl-3 pr-3">
<div class="education_block_author">
<div class="path-img border-primary border"><a href="country-page.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
</div>
<a href="all-programs.html"><div class="btn btn-theme size-xs"><i class="ti-eye mr-2"></i>View all courses</div></a>
</div>
</div>
</div>

<!-- Single Slide -->
<div class="singles_items">
<div class="education_block_grid style_2">
<div class="education_block_thumb n-shadow"><img src="{{ url('front/') }}/assets/img/co-6.jpg" class="img-fluid" alt=""></div>
<div class="education_block_body"><h4 class="bl-title"><a href="university-profile.html">University name type here</a></h4></div>
<div class="cources_info_style3">
<ul>
<li><i class="ti-eye mr-2"></i>8682 Views</li>
<li><i class="ti-time mr-2"></i>6h 40min</li>
<li><i class="ti-star text-warning mr-2"></i>4.7 Reviews</li>
</ul>
</div>
<div class="education_block_footer pl-3 pr-3">
<div class="education_block_author">
<div class="path-img border-primary border"><a href="country-page.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
</div>
<a href="all-programs.html"><div class="btn btn-theme size-xs"><i class="ti-eye mr-2"></i>View all courses</div></a>
</div>
</div>
</div>


</div>

</div>
</div>

</div>
</div>
</div>

<!-- Call to action -->
<div class="justify-content-center align-content-center text-center mb-4 font-weight-bold">
GET DETAILS ON FEE, ADMISSION, INTAKE <a href="{{ url('/sign-up/?return_to=') }}" class="btn btn-theme-2 ml-2 rounded rounded-circle">Call to action</a>
</div>

</div>


<!-- Form
<div class="edu_wraper">
<h4 class="edu_title mb-0">Interested in studying abroad ?</h4>
<p>we can help – fill in your details and we’ll call you back.</p>
<div class="review-form-box form-submit">
<form>
<div class="row">
<div class="col-lg-6 col-md-6 col-sm-12">
<div class="form-group">
<label>Name</label>
<input class="form-control" type="text" placeholder="Your Name">
</div>
</div>

<div class="col-lg-6 col-md-6 col-sm-12">
<div class="form-group">
<label>Email</label>
<input class="form-control" type="email" placeholder="Your Email">
</div>
</div>

<div class="col-lg-6 col-md-6 col-sm-12">
<div class="form-group">
<label>Contact No.</label>
<input class="form-control" type="number" placeholder="Your Contact No.">
</div>
</div>

<div class="col-lg-6 col-md-6 col-sm-12">
<div class="form-group">
<label>Country</label>
<input class="form-control" type="number" placeholder="Type your nationality">
</div>
</div>

<div class="col-lg-12 col-md-12 col-sm-12">
<div class="form-group">
<label>Message</label>
<textarea class="form-control ht-140" placeholder="Type your question here"></textarea>
</div>
</div>

<div class="col-lg-12 col-md-12 col-sm-12">
<div class="form-group">
<button type="submit" class="btn btn-theme">Submit Details</button>
</div>
</div>

</div>
</form>
</div>
</div>
 -->
</div>

<!-- Sidebar -->
<div class="col-lg-4 col-md-4">

<div class="ed_view_box style_2">
<div class="ed_author">
<div class="ed_author_box">
<h4>Affilated Colleges</h4>
</div>
</div>

<div class="learnup-list">
<div class="learnup-list-thumb"><a href="university-profile.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
<div class="learnup-list-caption">
<h6><a href="university-profile.html">College name type here</a></h6>
<p class="mb-0"><i class="ti-location-pin"></i> Toronto, Ontario</p>
<div class="learnup-info"><span class="mr-3"><a href="{{ url('/sign-up/?return_to=') }}"><i class="fa fa-edit"></i> Admission</a></span><span><a href="all-programs.html"><i class="fa fa-graduation-cap"></i> Programme</a></span></div>
</div>
</div>

<div class="learnup-list">
<div class="learnup-list-thumb"><a href="university-profile.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
<div class="learnup-list-caption">
<h6><a href="university-profile.html">College name type here</a></h6>
<p class="mb-0"><i class="ti-location-pin"></i> Toronto, Ontario</p>
<div class="learnup-info"><span class="mr-3"><a href="{{ url('/sign-up/?return_to=') }}"><i class="fa fa-edit"></i> Admission</a></span><span><a href="all-programs.html"><i class="fa fa-graduation-cap"></i> Programme</a></span></div>
</div>
</div>

<div class="learnup-list">
<div class="learnup-list-thumb"><a href="university-profile.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
<div class="learnup-list-caption">
<h6><a href="university-profile.html">College name type here</a></h6>
<p class="mb-0"><i class="ti-location-pin"></i> Toronto, Ontario</p>
<div class="learnup-info"><span class="mr-3"><a href="{{ url('/sign-up/?return_to=') }}"><i class="fa fa-edit"></i> Admission</a></span><span><a href="all-programs.html"><i class="fa fa-graduation-cap"></i> Programme</a></span></div>
</div>
</div>
</div>

<div class="ed_view_box style_2">
<div class="ed_author">
<div class="ed_author_box">
<h4>Faculty, Schools And Campuses</h4>
</div>
</div>

<div class="learnup-list">
<div class="learnup-list-thumb"><a href="university-profile.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
<div class="learnup-list-caption">
<h6><a href="university-profile.html">College name type here</a></h6>
<p class="mb-0"><i class="ti-location-pin"></i> Toronto, Ontario</p>
<div class="learnup-info"><span class="mr-3"><a href="{{ url('/sign-up/?return_to=') }}"><i class="fa fa-edit"></i> Admission</a></span><span><a href="all-programs.html"><i class="fa fa-graduation-cap"></i> Programme</a></span></div>
</div>
</div>

<div class="learnup-list">
<div class="learnup-list-thumb"><a href="university-profile.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
<div class="learnup-list-caption">
<h6><a href="university-profile.html">College name type here</a></h6>
<p class="mb-0"><i class="ti-location-pin"></i> Toronto, Ontario</p>
<div class="learnup-info"><span class="mr-3"><a href="{{ url('/sign-up/?return_to=') }}"><i class="fa fa-edit"></i> Admission</a></span><span><a href="all-programs.html"><i class="fa fa-graduation-cap"></i> Programme</a></span></div>
</div>
</div>

<div class="learnup-list">
<div class="learnup-list-thumb"><a href="university-profile.html"><img src="{{ url('front/') }}/assets/img/u-logo.jpeg" class="img-fluid" alt=""></a></div>
<div class="learnup-list-caption">
<h6><a href="university-profile.html">College name type here</a></h6>
<p class="mb-0"><i class="ti-location-pin"></i> Toronto, Ontario</p>
<div class="learnup-info"><span class="mr-3"><a href="{{ url('/sign-up/?return_to=') }}"><i class="fa fa-edit"></i> Admission</a></span><span><a href="all-programs.html"><i class="fa fa-graduation-cap"></i> Programme</a></span></div>
</div>
</div>
</div>

<div class="ed_view_box style_2">
<div class="ed_author">
<div class="ed_author_box">
<h4>University Features</h4>
</div>
</div>
<ul class="edu_list right">
<li><i class="ti-user"></i>Student Enrolled:<strong>1740</strong></li>
<li><i class="ti-files"></i>lectures:<strong>10</strong></li>
<li><i class="ti-game"></i>Quizzes:<strong>4</strong></li>
<li><i class="ti-time"></i>Duration:<strong>60 hours</strong></li>
<li><i class="ti-tag"></i>Skill Level:<strong>Beginner</strong></li>
<li><i class="ti-flag-alt"></i>Language:<strong>English</strong></li>
<li><i class="ti-shine"></i>Assessment:<strong>Yes</strong></li>
</ul>
</div>


<!--div class="ed_view_box style_2">
<div class="ed_author">
<div class="ed_author_box">
<h4>Photo Gallery</h4>
</div>
</div>
<div class="row p-4">
<div class="col-4 mb-4"><a href="#"><img src="{{ url('front/') }}/assets/img/h-3.png" class="img-fluid rounded" alt=""></a></div>
<div class="col-4 mb-4"><a href="#"><img src="{{ url('front/') }}/assets/img/h-3.png" class="img-fluid rounded" alt=""></a></div>
<div class="col-4 mb-4"><a href="#"><img src="{{ url('front/') }}/assets/img/h-3.png" class="img-fluid rounded" alt=""></a></div>
<div class="col-4 mb-4"><a href="#"><img src="{{ url('front/') }}/assets/img/h-3.png" class="img-fluid rounded" alt=""></a></div>
<div class="col-4 mb-4"><a href="#"><img src="{{ url('front/') }}/assets/img/h-3.png" class="img-fluid rounded" alt=""></a></div>
<div class="col-4 mb-4"><a href="#"><img src="{{ url('front/') }}/assets/img/h-3.png" class="img-fluid rounded" alt=""></a></div>
<div class="col-12" align="center"><button type="submit" class="btn btn-outline-theme">View all gallery</button></div>
</div>
</div>

<div class="ed_view_box style_2">
<div class="edu-watching">
<div class="property_video">
<div class="thumb">
<img class="pro_img img-fluid w100" src="{{ url('front/') }}/assets/img/course-6.jpg" alt="7.jpg">
<div class="overlay_icon">
<div class="bb-video-box">
<div class="bb-video-box-inner">
<div class="bb-video-box-innerup">
<a href="https://www.youtube.com/watch?v=A8EI6JaFbv4" data-toggle="modal" data-target="#popup-video" class="theme-cl" tabindex="-1"><i class="ti-control-play"></i></a>
</div>
</div>
</div>
</div>
</div>
<div class="edu_duration"><i class="ti-alarm-clock mr-2"></i> 20:30</div>
</div>
<div class="edu_video p-4">
<div class="edu_video_header">
<h4><a href="#" tabindex="-1">Tableau 2020 A-Z:Hands-On Tableau Training For Data Science!</a></h4>
</div>
<div class="edu_video_bottom">
<div class="edu_video_bottom_left"><span>Lession 05 of 12</span></div>
<div class="edu_video_bottom_right"><i class="ti-desktop"></i> Designing</div>
</div>
</div>
</div>
</div-->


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

<div class="card mb-2">
<div id="headingFive2" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
<h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseFive2" aria-expanded="true" aria-controls="collapseFive2" class="d-block position-relative text-dark collapsible-link py-2">Study Level</a></h6>
</div>
<div id="collapseFive2" aria-labelledby="headingFive2" data-parent="#accordionExample" class="collapse show">
<div class="scrlbar">
<div class="card-body pl-4 pr-4 pb-2">
<ul class="no-ul-list mb-3">
<li>
<input id="1" class="checkbox-custom" name="1" type="checkbox">
<label for="1" class="checkbox-custom-label">Certificate</label>
</li>
<li>
<input id="2" class="checkbox-custom" name="2" type="checkbox">
<label for="2" class="checkbox-custom-label">Pre University</label>
</li>
<li>
<input id="3" class="checkbox-custom" name="3" type="checkbox">
<label for="3" class="checkbox-custom-label">Diploma</label>
</li>
<li>
<input id="4" class="checkbox-custom" name="4" type="checkbox">
<label for="4" class="checkbox-custom-label">Under Graduate</label>
</li>
<li>
<input id="5" class="checkbox-custom" name="5" type="checkbox">
<label for="5" class="checkbox-custom-label">Post Graduate</label>
</li>
<li>
<input id="6" class="checkbox-custom" name="5" type="checkbox">
<label for="6" class="checkbox-custom-label">P.hd</label>
</li>
</ul>
</div>
</div>
</div>
</div>

<div class="card mb-2">
<div id="headingSix" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
<h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseSix" aria-expanded="true" aria-controls="collapseSix" class="d-block position-relative text-dark collapsible-link py-2">Course Category</a></h6>
</div>
<div id="collapseSix" aria-labelledby="headingSix" data-parent="#accordionExample" class="collapse show">
<div class="scrlbar">
<div class="card-body pl-4 pr-4 pb-2">
<ul class="no-ul-list mb-3">
<li>
<input id="7" class="checkbox-custom" name="7" type="checkbox">
<label for="7" class="checkbox-custom-label">Applied and Pure Sciences</label>
</li>
<li>
<input id="8" class="checkbox-custom" name="8" type="checkbox">
<label for="8" class="checkbox-custom-label">Business and Management</label>
</li>
<li>
<input id="9" class="checkbox-custom" name="9" type="checkbox">
<label for="9" class="checkbox-custom-label">Certificate</label>
</li>
<li>
<input id="10" class="checkbox-custom" name="10" type="checkbox">
<label for="10" class="checkbox-custom-label">Engineering</label>
</li>
<li>
<input id="1" class="checkbox-custom" name="11" type="checkbox">
<label for="11" class="checkbox-custom-label">Foundation</label>
</li>
<li>
<input id="12" class="checkbox-custom" name="12" type="checkbox">
<label for="12" class="checkbox-custom-label">Health and Medicine</label>
</li>
<li>
<input id="13" class="checkbox-custom" name="13" type="checkbox">
<label for="13" class="checkbox-custom-label">MBA</label>
</li>
<li>
<input id="14" class="checkbox-custom" name="14" type="checkbox">
<label for="14" class="checkbox-custom-label">NEWFOUNDLAND & LABRADOR- [3]</label>
</li>
</ul>
</div>
</div>
</div>
</div>

<div class="card mb-2">
<div id="headingSeven" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
<h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="true" aria-controls="collapseSeven" class="d-block position-relative text-dark collapsible-link py-2">Stream</a></h6>
</div>
<div id="collapseSeven" aria-labelledby="headingSeven" data-parent="#accordionExample" class="collapse show">
<div class="scrlbar">
<div class="card-body pl-4 pr-4 pb-2">
<ul class="no-ul-list mb-3">
<li>
<input id="14" class="checkbox-custom" name="14" type="checkbox">
<label for="14" class="checkbox-custom-label">Accounting & Finance</label>
</li>
<li>
<input id="15" class="checkbox-custom" name="15" type="checkbox">
<label for="15" class="checkbox-custom-label">Anatomy</label>
</li>
<li>
<input id="16" class="checkbox-custom" name="16" type="checkbox">
<label for="16" class="checkbox-custom-label">Biochemistry</label>
</li>
<li>
<input id="17" class="checkbox-custom" name="17" type="checkbox">
<label for="17" class="checkbox-custom-label">Bioinformatics</label>
</li>
<li>
<input id="18" class="checkbox-custom" name="18" type="checkbox">
<label for="18" class="checkbox-custom-label">Biomedical Sciences</label>
</li>
<li>
<input id="19" class="checkbox-custom" name="19" type="checkbox">
<label for="19" class="checkbox-custom-label">Biotechnology</label>
</li>
<li>
<input id="20" class="checkbox-custom" name="20" type="checkbox">
<label for="20" class="checkbox-custom-label">Business</label>
</li>
<li>
<input id="21" class="checkbox-custom" name="21" type="checkbox">
<label for="21" class="checkbox-custom-label">Dentistry</label>
</li>
<li>
<input id="22" class="checkbox-custom" name="22" type="checkbox">
<label for="22" class="checkbox-custom-label">Electrical & E. Engineering</label>
</li>
</ul>
</div>
</div>
</div>
</div>

<div class="card mb-2">
<div id="headingEight" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
<h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseEight" aria-expanded="true" aria-controls="collapseEight" class="d-block position-relative text-dark collapsible-link py-2">Intakes</a></h6>
</div>
<div id="collapseEight" aria-labelledby="headingEight" data-parent="#accordionExample" class="collapse show">
<div class="scrlbar">
<div class="card-body pl-4 pr-4 pb-2">
<ul class="no-ul-list mb-3">
<li>
<input id="23" class="checkbox-custom" name="23" type="checkbox">
<label for="23" class="checkbox-custom-label">January</label>
</li>
<li>
<input id="24" class="checkbox-custom" name="24" type="checkbox">
<label for="24" class="checkbox-custom-label">Feburary</label>
</li>
<li>
<input id="25" class="checkbox-custom" name="25" type="checkbox">
<label for="25" class="checkbox-custom-label">March</label>
</li>
<li>
<input id="26" class="checkbox-custom" name="26" type="checkbox">
<label for="26" class="checkbox-custom-label">April</label>
</li>
<li>
<input id="27" class="checkbox-custom" name="27" type="checkbox">
<label for="27" class="checkbox-custom-label">May</label>
</li>
<li>
<input id="28" class="checkbox-custom" name="28" type="checkbox">
<label for="28" class="checkbox-custom-label">June</label>
</li>
<li>
<input id="29" class="checkbox-custom" name="29" type="checkbox">
<label for="29" class="checkbox-custom-label">July</label>
</li>
<li>
<input id="30" class="checkbox-custom" name="30" type="checkbox">
<label for="30" class="checkbox-custom-label">August</label>
</li>
<li>
<input id="31" class="checkbox-custom" name="31" type="checkbox">
<label for="31" class="checkbox-custom-label">September</label>
</li>
<li>
<input id="32" class="checkbox-custom" name="32" type="checkbox">
<label for="32" class="checkbox-custom-label">October</label>
</li>
<li>
<input id="33" class="checkbox-custom" name="33" type="checkbox">
<label for="33" class="checkbox-custom-label">November</label>
</li>
<li>
<input id="34" class="checkbox-custom" name="34" type="checkbox">
<label for="34" class="checkbox-custom-label">December</label>
</li>
</ul>
</div>
</div>
</div>
</div>

<div class="card mb-2">
<div id="headingNine" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
<h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseNine" aria-expanded="true" aria-controls="collapseNine" class="d-block position-relative text-dark collapsible-link py-2">Study Mode</a></h6>
</div>
<div id="collapseNine" aria-labelledby="headingNine" data-parent="#accordionExample" class="collapse show">
<div class="scrlbar">
<div class="card-body pl-4 pr-4 pb-2">
<ul class="no-ul-list mb-3">
<li>
<input id="35" class="checkbox-custom" name="35" type="checkbox">
<label for="35" class="checkbox-custom-label">Full Time</label>
</li>
<li>
<input id="36" class="checkbox-custom" name="36" type="checkbox">
<label for="36" class="checkbox-custom-label">Part Time</label>
</li>
<li>
<input id="36" class="checkbox-custom" name="36" type="checkbox">
<label for="36" class="checkbox-custom-label">By Research Work</label>
</li>
<li>
<input id="37" class="checkbox-custom" name="37" type="checkbox">
<label for="37" class="checkbox-custom-label">By Course Work</label>
</li>
<li>
<input id="38" class="checkbox-custom" name="38" type="checkbox">
<label for="38" class="checkbox-custom-label">Mix Mode</label>
</li>
</ul>
</div>
</div>
</div>
</div>

</div>

<a class="btn btn-theme-2 full-width mb-2 text-white">Filter Result</a>
</form>
</div>

</div>
</div>
@endsection
