<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <!--Meta Tag Seo-->
  @stack('seo_meta_tag')
  <!-- Favicons-->
  <link rel="shortcut icon" href="{{ url('front/') }}/assets/img/favicon.png" type="image/x-icon">
  <!-- CSS -->
  <link href="{{ url('front/') }}/assets/css/styles.css" rel="stylesheet">
  <link href="{{ url('front/') }}/assets/css/colors.css" rel="stylesheet">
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
            <a class="nav-brand" href="{{ url('/') }}"><img src="{{ url('front/') }}/assets/img/logo.png" class="logo" alt="" /></a>
            <div class="nav-toggle"></div>
          </div>
          <div class="nav-menus-wrapper" style="transition-property: none;">
            <ul class="nav-menu nav-menu-social align-to-right">
              @if(session()->has('studentLoggedIn'))
              <li class="login_click light"><a href="{{ url('/student/profile/') }}">Profile</a></li>
              @else
              <li class="login_click light"><a href="{{ url('/') }}/sign-in">Sign in</a></li>
              <li class="login_click theme-bg"><a href="{{ url('/') }}/sign-up">Sign up</a></li>
              @endif
            </ul>
            <ul class="nav-menu align-to-right">
              <li class="active">
                <a href="{{ url('/') }}/all-programs">Courses<span class="submenu-indicator"></span></a>
                <ul class="nav-dropdown nav-submenu">
                  <li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
                  <li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
                  <li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
                  <li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
                  <li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
                  <li><a href="{{ url('/') }}/programs-profile">Courses submenu</a></li>
                </ul>
              </li>
              <li><a href="{{ url('/') }}/cities">Universities</a></li>
              <li><a href="{{ url('/') }}/scholarships">Scholarships</a></li>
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