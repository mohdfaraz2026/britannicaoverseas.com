@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<!-- Content -->
<section class="bg-light">
<div class="log-space">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-12 col-md-12">

<div class="row no-gutters position-relative log_rads">
<div class="d-none d-md-block col-lg-6 col-md-5 bg-cover" style="background:#1f2431 url({{ url('/front/') }}/assets/img/log.png)no-repeat;">
<div class="lui_9okt6">
<div class="_loh_revu97">
<div id="reviews-login">

<!-- Single Reviews -->
<div class="_loh_r96">
<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
<div class="_loh_r92">
<h4>Good Services</h4>
</div>
<div class="_loh_r93">
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
</div>
<div class="_loh_foot_r93">
<h4>Shilpa D. Setty</h4>
<span>Team Leader</span>
</div>
</div>

<!-- Single Reviews -->
<div class="_loh_r96">
<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
<div class="_loh_r92">
<h4>Good Services</h4>
</div>
<div class="_loh_r93">
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
</div>
<div class="_loh_foot_r93">
<h4>Adam Wilsom</h4>
<span>Mak Founder</span>
</div>
</div>

</div>
</div>
</div>
</div>

<div class="col-lg-6 col-md-7 position-static p-2">
<div class="log_wraps">
<div class="log__heads">
<h4 class="mt-0 logs_title">Sign <span class="theme-cl">In</span></h4>
</div>

<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-email"></span></div>
<input name="email" type="text" class="form-control bg-white b-0 b-l" placeholder="mohdrafay@gmail.com">
</div>
</div>

<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-eye"></span></div>
<input name="password" type="text" class="form-control bg-white b-0 b-l" placeholder="*******">
</div>
</div>

<div class="social-login mb-3">
<ul>
<li>
<input id="reg" class="checkbox-custom" name="reg" type="checkbox">
<label for="reg" class="checkbox-custom-label">Remember me</label>
</li>
<li class="right"><a href="forgot-password.html" class="theme-cl">Forgot Password?</a></li>
</ul>
</div>

<div class="form-group"><a href="student-profile.html" class="btn btn_apply w-100">Sign In</a></div>

<div class="form-group text-center mb-0">
Don't have an account?&nbsp;&nbsp; <a href="{{ url('/sign-up/?return_to=') }}" class="theme-cl">Sign Up</a>
</div>

</div>
</div>
</div>

</div>
</div>
</div>
</div>
</section>
<!-- Content -->
@endsection
