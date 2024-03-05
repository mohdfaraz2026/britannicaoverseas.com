<!DOCTYPE html>
<html lang="en">

<head>
  <!--Meta Tag Seo-->
  @stack('seo_meta_tag')
  @stack('pagination_tag')
  <!-- CSS -->
  <link href="{{ url('front/') }}/assets/css/styles.css" rel="stylesheet">
  <link rel="preload" href="{{ url('front/') }}/assets/css/colors.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'">

  <script src="https://www.google.com/recaptcha/api.js?render={{ gr_site_key() }}"></script>

  <style>
    .hide-this {
      display: none;
    }
  </style>
  <!-- organization schema code -->
  <script type="application/ld+json"> {"@context":"https://schema.org","@type":"Organization","@id":"https://www.britannicaoverseas.com/#organization","name":"Britannica Overseas Education","url":"https://www.britannicaoverseas.com/","logo":"https://www.britannicaoverseas.com/front/assets/img/logo.png","address":{"@type":"PostalAddress","streetAddress":"B-16 Ground Floor, Mayfield Garden, Sector 50","addressLocality":"Gurugram","addressRegion":"Haryana","postalCode":"122002","addressCountry":"India"},"contactPoint":{"@type":"ContactPoint","contactType":"contact","telephone":"+919818560331","email":"info.britannicaoverseas.com"},"sameAs":["https://www.facebook.com/britannicaoverseasedu","https://twitter.com/BritannicaOEdu","https://www.youtube.com/channel/UCK2eeC1CkS3YkYrGnnzBUEQ","https://in.pinterest.com/Britannicaoverseas/","https://www.linkedin.com/company/britannicaoverseas/","https://www.instagram.com/britannicaoverseas/","https://www.tumblr.com/britannicaoverseas/"]}
</script>

  <!-- Favicons-->
  @stack('breadcrumb_schema')
  <style>
    .hide-this {
      display: none;
    }
  </style>
  <style>
    .sItems {
      width: 100%;
      height: 118px;
      overflow: auto;
      top: 0px;
    }

    .sItems ul {}

    .sItems ul li {
      border-bottom: 1px solid #eee;
    }

    .sItems ul li.active {
      font-size: 15px;
      text-align: left;
      padding: 8px 15px;
      display: block;
      background: #ff57221c;
      color: #da0b4e;
      text-transform: uppercase;
      font-weight: 600;
    }

    .sItems ul li a {
      padding: 8px 15px;
      display: block
    }

    .sItems ul li a:hover {
      background: #da0b4e;
      color: #fff
    }
  </style>
</head>

<body class="red-skin">
  <div id="main-wrapper">
    <!-- Top header-->
    <div class="header header-light head-shadow">
      <div class="container">
        <nav id="navigation" class="navigation navigation-landscape">
          <div class="nav-header">
            <a class="nav-brand" href="{{ url('/') }}"><img src="{{ url('front/') }}/assets/img/logo.webp"
                class="logo" alt="Britannica Overseas Education Logo" /></a>
            <div class="nav-toggle"></div>
          </div>
          <div class="nav-menus-wrapper" style="transition-property: none;">
            <ul class="nav-menu nav-menu-social align-to-right">
              @if (session()->has('studentLoggedIn'))
                <li class="login_click light"><a href="{{ url('/student/profile/') }}">Profile</a></li>
              @else
                <li class="login_click light"><a href="{{ url('/') }}/sign-in">Login</a></li>
                <!--<li class="login_click theme-bg"><a href="{{ url('/') }}/sign-up">Sign up</a></li>-->
              @endif
            </ul>
            <ul class="nav-menu align-to-right">

              <li class="mega-dropdown"><a href="#">Courses<span class="submenu-indicator"></span></a>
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

              <li class="mega-dropdown"><a href="#">Study Destination<span class="submenu-indicator"></span></a>
                <ul class="nav-dropdown nav-submenu mega-dropdown-menu">
                  <div class="row">
                    <div class="col-md-4">
                      <ul>
                        <li><a href="{{ url('/') }}/uk"><img
                              src="{{ url('front/') }}/assets/img/flags/unitedkingdomflag.svg" alt="UK flag">Study in
                            United Kingdom</a></li>
                        <li><a href="{{ url('/') }}/canada"><img
                              src="{{ url('front/') }}/assets/img/flags/canadaflag.svg" alt="Canada flag">Study in
                            Canada</a></li>
                        <li><a href="{{ url('/') }}/australia"><img
                              src="{{ url('front/') }}/assets/img/flags/australiaflag.svg" alt="Australia flag">Study
                            in Australia</a></li>
                        <li><a href="{{ url('/') }}/germany"><img
                              src="{{ url('front/') }}/assets/img/flags/germanyflag.png" alt="Germany flag">Study in
                            Germany</a></li>
                          <li><a href="{{ url('/') }}/south-korea"><img
                        src="{{ url('front/') }}/assets/img/flags/South-Korea.svg" alt="Korea flag">Study in South Korea</a>
                        </li>
                      </ul>
                    </div>
                    <div class="col-md-4">
                      <ul>
                        <li><a href="{{ url('/') }}/cyprus"><img
                              src="{{ url('front/') }}/assets/img/flags/cyprusflag.png" alt="Cyprus flag">Study in
                            Cyprus</a></li>
                        <li><a href="{{ url('/') }}/netherlands"><img
                              src="{{ url('front/') }}/assets/img/flags/netherlandsflag.png"
                              alt="Netherlands flag">Study in Netherlands</a></li>
                        <li><a href="{{ url('/') }}/singapore"><img
                              src="{{ url('front/') }}/assets/img/flags/singapore.svg" alt="singapore flag">Study in
                            Singapore</a></li>
                        <li><a href="{{ url('/') }}/usa"><img
                              src="{{ url('front/') }}/assets/img/flags/usaflag.svg" alt="usa flag">Study in USA</a>
                        </li>
                      </ul>
                    </div>
                    <div class="col-md-4">
                      <ul>
                        <li><a href="{{ url('/') }}/new-zealand"><img
                              src="{{ url('front/') }}/assets/img/flags/newzealandflag.svg"
                              alt="Newzealand flag">Study
                            in New Zealand</a></li>
                        <li><a href="{{ url('/') }}/india"><img
                              src="{{ url('front/') }}/assets/img/flags/indiaflag.png" alt="India flag">Study in
                            India</a></li>
                        <li><a href="{{ url('/') }}/malaysia"><img
                              src="{{ url('front/') }}/assets/img/flags/malaysia.svg" alt="Malaysia flag">Study in
                            Malaysia</a></li>
                        <li><a href="{{ url('/') }}/hungary"><img
                              src="{{ url('front/') }}/assets/img/flags/hungary.svg" alt="hungary flag">Study in
                            Hungary</a></li>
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
