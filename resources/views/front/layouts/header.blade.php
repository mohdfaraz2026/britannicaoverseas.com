<!DOCTYPE html>
<html lang="en">

<head>
<!--Meta Tag Seo-->
@stack('seo_meta_tag')
<!-- Favicons-->
@stack('breadcrumb_schema')
<style>
.hide-this {
display: none;
}
</style>
</head>

<body class="red-skin">
<!-- Preloader -->
{{-- <div id="preloader">
<div class="preloader"><span></span><span></span></div>
</div> --}}
<!-- Main wrapper -->
<div id="main-wrapper">
<!-- Top header-->
<div class="header header-light head-shadow">
<div class="container">
<nav id="navigation" class="navigation navigation-landscape">
<div class="nav-header">
<a class="nav-brand" href="{{ url('/') }}"><img src="{{ url('front/') }}/assets/img/logo.png"
class="logo" alt="Britannica Overseas Education Logo" /></a>
<div class="nav-toggle"></div>
</div>
<div class="nav-menus-wrapper" style="transition-property: none;">
<ul class="nav-menu nav-menu-social align-to-right">
@if (session()->has('studentLoggedIn'))
<li class="login_click light"><a href="{{ url('/student/profile/') }}">Profile</a></li>
@else
<li class="login_click light"><a href="{{ url('/') }}/sign-in">Sign in</a></li>
<li class="login_click theme-bg"><a href="{{ url('/') }}/sign-up">Sign up</a></li>
@endif
</ul>
<ul class="nav-menu align-to-right">
<!--li class="active">
<a href="{{ url('/') }}/all-programs">Courses<span class="submenu-indicator"></span></a>
<ul class="nav-dropdown nav-submenu">
<li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
<li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
<li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
<li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
<li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
<li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
</ul>
</li-->

<li class="mega-dropdown"><a href="">Courses<span class="submenu-indicator"></span></a>
<ul class="nav-dropdown nav-submenu mega-dropdown-menu">
<div class="row">
<div class="col-md-4">
<ul>
<li><a href="#"><i class="ti-arrow-right"></i> MBA</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Management</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Data Science</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Business Analytics</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Artificial Intelligence & Machine
learning</a></li>
</ul>
</div>
<div class="col-md-4">
<ul>
<li><a href="#"><i class="ti-arrow-right"></i> Computer Science</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Information Technology</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Cybersecurity</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Accounting</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Bachelors Management</a></li>
</ul>
</div>
<div class="col-md-4">
<ul>
<li><a href="#"><i class="ti-arrow-right"></i> Bachelors Technology</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Project Management</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Marketing</a></li>
<li><a href="#"><i class="ti-arrow-right"></i> Entreprenuership</a></li>
</ul>
</div>
</div>
</ul>
</li>

<li class="mega-dropdown"><a href="">Study Destination<span class="submenu-indicator"></span></a>
<ul class="nav-dropdown nav-submenu mega-dropdown-menu">
<div class="row">
<div class="col-md-4">
<ul>
<li><a href="uk"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/unitedkingdomflag.svg">Study in United Kingdom</a></li>
<li><a href="canada"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/canadaflag.svg">Study in Canada</a></li>
<li><a href="australia"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/australiaflag.svg">Study in Australia</a></li>
<li><a href="germany"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/germanyflag.png">Study in Germany</a></li>
</ul>
</div>
<div class="col-md-4">
<ul>
<li><a href="cyprus"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/cyprusflag.png">Study in Cyprus</a></li>
<li><a href="netherlands"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/netherlandsflag.png">Study in Netherlands</a></li>
<li><a href="singapore"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/singapore.svg">Study in Singapore</a></li>
<li><a href="usa"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/usaflag.svg">Study in USA</a></li>
</ul>
</div>
<div class="col-md-4">
<ul>
<li><a href="new-zealand"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/newzealandflag.svg">Study in New Zealand</a></li>
<li><a href="india"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/indiaflag.png">Study in India</a></li>
<li><a href="malaysia"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/malaysia.svg">Study in Malaysia</a></li>
<li><a href="hungary"><img
src="https://studyabroad.britannicaoverseas.com/front/assets/img/flags/hungary.svg">Study in Hungary</a></li>
</ul>
</div>
</div>
</ul>
</li>

<li><a href="{{ url('/') }}/cities">Universities</a></li>
<li><a href="{{ url('/') }}/#">Study guide</a></li>
<li><a href="{{ url('/') }}/exams">Exams</a></li>
<li><a href="{{ url('/') }}/services">Services</a></li>
</ul>
</div>
</nav>
</div>
</div>
<div class="clearfix"></div>
<!-- Top header-->
