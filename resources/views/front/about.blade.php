@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<!-- Breadcrumb -->
<div class="image-cover ed_detail_head lg" style="background:url({{ url('/front/') }}/assets/img/ub.jpg);" data-overlay="8">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-12 col-md-12">
<div class="ed_detail_wrap light">
<ul class="cources_facts_list">
<li class="facts-1"><a href="{{ url('/') }}">Home</a></li>
<li class="facts-1"><a href="#">About</a></li>
</ul>
<div class="ed_header_caption mb-0">
<h1 class="ed_title mb-0">About Britannica</h1>
</div>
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
<div class="col-lg-6 col-md-6 col-sm-12">
<div class="about-short">
<div class="sec-heading">
<h2>Who <span class="theme-cl">we</span> are</h2>
</div>
<div class="font-size-16">
<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
<p>Et harum quidem rerum facilis est et expedita distinctio. Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut</p>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 col-sm-12">
<div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/edu_2.png" class="img-fluid" alt=""></div>
</div>
</div>
</div>
</section>
<section class="we-offer-area text-center bg-gray bg-light">
<div class="container">
<div class="row">

<div class="col-md-4">
<div class="item m-0">
<i class="fas fa-eye-slash"></i>
<h4>Vision</h4>
<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
</div>
</div>

<div class="col-md-4">
<div class="item m-0">
<i class="fas fa-bullseye"></i>
<h4>Mission</h4>
<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
</div>
</div>

<div class="col-md-4">
<div class="item m-0">
<i class="fas fa-tasks"></i>
<h4>Stratagy</h4>
<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
</div>
</div>

</div>
</div>
</section>
<section>
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 col-sm-12">
<div class="list_facts_wrap_img"><img src="{{ url('front/') }}/assets/img/edu_2.png" class="img-fluid" alt=""></div>
</div>
<div class="col-lg-6 col-md-6 col-sm-12">
<div class="about-short">
<div class="sec-heading">
<h2>What <span class="theme-cl">we</span> do</h2>
</div>
<div class="font-size-16">
<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
<p>Et harum quidem rerum facilis est et expedita distinctio. Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Content -->
@endsection
