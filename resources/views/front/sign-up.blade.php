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
<h4 class="mt-0 logs_title">Sign <span class="theme-cl">Up</span></h4>
</div>

<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-user"></span></div>
<input name="name" type="text" class="form-control b-0 bg-white pl-0" placeholder="Ex. Mohd Abdul Rafay" value="" required="">
</div>
</div>

<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-email"></span></div>
<input name="email" type="email" class="form-control b-0 bg-white pl-0" placeholder="Ex. mohdrafay@gmail.com" value="" required="">
</div>
</div>

<div class="row">
<div class="col-3 pr-0">
<select id="c-code" class="form-control bg-white">
<option value="">&nbsp;</option>
<option value="+91">India (+91)</option>
<option value="+92">+92</option>
<option value="+93">+93</option>
<option value="+94">+94</option>
<option value="+95">+95</option>
<option value="+1234">+1234</option>
</select>
</div>
<div class="col-9 pl-1">
<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-mobile"></span></div>
<input name="mobile" type="number" class="form-control b-0 bg-white pl-0" placeholder="Ex. 9634575238" value="" required="">
</div>
</div>
</div>
</div>

<div class="form-group">
<select id="qulifications" class="form-control">
<option value="">&nbsp;</option>
<option value="CERTIFICATE">CERTIFICATE</option>
<option value="PRE-UNIVERSITY">PRE-UNIVERSITY</option>
<option value="DIPLOMA">DIPLOMA</option>
<option value="UNDER-GRADUATE">UNDER-GRADUATE</option>
<option value="POST-GRADUATE">POST-GRADUATE</option>
<option value="POST-GRADUATE-DIPLOMA">POST-GRADUATE-DIPLOMA</option>
<option value="PHD">PHD</option>
</select>
</div>

<div class="form-group">
<select id="subject" class="form-control">
<option value="">&nbsp;</option>
<option value="Agriculture and Veterinary Medicine">Agriculture and Veterinary Medicine</option>
<option value="Applied and Pure Sciences">Applied and Pure Sciences</option>
<option value="Business and Management">Business and Management</option>
<option value="Computer Science and IT">Computer Science and IT</option>
<option value="Creative Arts and Design">Creative Arts and Design</option>
<option value="Education and Training">Education and Training</option>
<option value="Engineering">Engineering</option>
<option value="Health and Medicine">Health and Medicine</option>
<option value="Humanities">Humanities</option>
<option value="Law">Law</option>
<option value="Personal Care and Fitness">Personal Care and Fitness</option>
<option value="Social Studies and Media">Social Studies and Media</option>
<option value="Travel and Hospitality">Travel and Hospitality</option>
<option value="A-Levels">A-Levels</option>
<option value="Foundation">Foundation</option>
<option value="American Degree Program">American Degree Program</option>
<option value="Certificate">Certificate</option>
<option value="MBA">MBA</option>
<option value="Architecture and Construction">Architecture and Construction</option>
<option value="Australian Matriculation (AUSMAT)">Australian Matriculation (AUSMAT)</option>
</select>
</div>

<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-eye"></span></div>
<input name="password" type="text" class="form-control bg-white b-0 b-l" placeholder="Password">
</div>
</div>

<div class="form-group">
<div class="input-group">
<div class="input-icon"><span class="ti-check-box"></span></div>
<input name="password" type="text" class="form-control bg-white b-0 b-l" placeholder="Confirm Password">
</div>
</div>

<div class="form-group"><a href="registration-application.html" class="btn btn_apply w-100">Sign Up</a></div>

<div class="form-group text-center mb-0">
Are you a already member? &nbsp;&nbsp; <a href="sign-in.html" class="theme-cl">Sign In</a>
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
