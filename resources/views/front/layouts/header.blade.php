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
  <style>
    .hide-this {
      display: none;
    }
  </style>

  <!-- organization schema code -->
  <script type="application/ld+json"> {"@context":"https://schema.org","@type":"Organization","@id":"https://www.britannicaoverseas.com/#organization","name":"Britannica Overseas Education","url":"https://www.britannicaoverseas.com/","logo":"https://www.britannicaoverseas.com/front/assets/img/logo.png","address":{"@type":"PostalAddress","streetAddress":"B-16 Ground Floor, Mayfield Garden, Sector 50","addressLocality":"Gurugram","addressRegion":"Haryana","postalCode":"122002","addressCountry":"India"},"contactPoint":{"@type":"ContactPoint","contactType":"contact","telephone":"+919818560331","email":"info.britannicaoverseas.com"},"sameAs":["https://www.facebook.com/britannicaoverseasedu","https://twitter.com/BritannicaOEdu","https://www.youtube.com/channel/UCK2eeC1CkS3YkYrGnnzBUEQ","https://in.pinterest.com/Britannicaoverseas/","https://www.linkedin.com/company/britannicaoverseas/","https://www.instagram.com/britannicaoverseas/","https://www.tumblr.com/britannicaoverseas/"]}
</script>
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-PXNZKF7');
  </script>
  <!-- End Google Tag Manager -->
  <!-- Favicons-->
  @stack('breadcrumb_schema')
  <style>
    .hide-this {
      display: none;
    }
  </style>
  <style>
    .sItems ul li a,
    .sItems ul li.active {
      padding: 8px 15px;
      display: block
    }

    .sItems {
      width: 100%;
      height: 118px;
      overflow: auto;
      top: 0
    }

    .sItems ul li {
      border-bottom: 1px solid #eee
    }

    .sItems ul li.active {
      font-size: 15px;
      text-align: left;
      background: #ff57221c;
      color: #da0b4e;
      text-transform: uppercase;
      font-weight: 600
    }

    .sItems ul li a:hover {
      background: #da0b4e;
      color: #fff
    }
  </style>
</head>

<body class="red-skin">
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PXNZKF7" height="0" width="0"
      style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <div id="main-wrapper">
    <!-- Top header-->
<!-- <button data-toggle="modal" data-target="#britannicamodal" >.</button> -->
   <!-- Modal -->
   <!-- <div class="modal all-malaysia fade" id="britannicamodal" tabindex="-1" role="dialog" aria-labelledby="britannicamodalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <img src="{{ url('front/') }}/assets/img/logo.webp" class="logo-max" alt="Education Malaysia Education Logo">
          <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>

            <div class="row">
              
              <div class="col-12 col-sm-12 col-md-12">
                <div class="all-fieldss">

                <h2 class="malaysiastudys" >Study Abroad – Get Up to 100% Scholarships!  <span>( Limited Time Only! )</span></h2>

                  <form class="row">
                   
                    <div class="col-12 col-sm-6 col-md-6">
                      <div class="form-group">
                        <div>
                        <input type="text" class="form-control" id="fullName" name="name"
                          placeholder="Full Name">
                        <span class="text-danger error-name span-bs"></span>
                        </div>
                      </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-6">
                      <div class="form-group">
                        <div>
                        <input type="email" class="form-control" id="email" name="email"
                          placeholder="Email Address">
                        <span class="text-danger error-email span-bs"></span>
                        </div>
                      </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-6" >
                      <div class="form-group">
                       
                        
                         <select name="country_code" id="country_code" class="form-control">
                            <option value="">Country Code</option>
                            <option value="1">
                                +1 (UNITED STATES MINOR OUTLYING ISLANDS)
                              </option>
                                                        <option value="1">
                                +1 (UNITED STATES)
                              </option>
                          </select>
                          <span class="text-danger error-country_code span-bs"></span>
                         </div>
                        

                      </div>
                      <div class="col-12 col-sm-6 col-md-6">
                      <div class="form-group" >
                         <input type="tel" class="form-control" id="phone" name="mobile"
                            placeholder="Mobile Number">
                          <span class="text-danger error-mobile span-bs"></span>
                         </div>
                      </div>

                    <div class="col-12 col-sm-12 col-md-12">
                      <div class="form-group">
                      <div >
                      <select class="form-control" id="rcountry" name="country">
                          <option value="">Select Country</option>
                          <option value="">Select Country</option>
                                                      <option value="AFGHANISTAN">AFGHANISTAN</option>
                                                      <option value="ALBANIA">ALBANIA</option>
                                                      <option value="ALGERIA">ALGERIA</option>
                                                      <option value="AMERICAN SAMOA">AMERICAN SAMOA</option>
                        </select>
                        <span class="text-danger error-country span-bs"></span>
                      </div>
                      </div>
                    </div>

                    <div class="col-12 col-sm-12 col-md-12">
                      <div class="form-group">
                      <div>
                      <select class="form-control" id="highest_qualification" name="highest_qualification">
                          <option value="">Select your qualification</option>
                          <option>High School</option>
                                      <option>Diploma</option>
                                      <option>Bachelor's Degree</option>
                                      <option>Master's Degree</option>
                                      <option>PhD</option>
                        </select>
                        <span class="text-danger error-highest_qualification span-bs"></span>
                      </div>
                      </div>
                    </div>

                    <div class="col-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <div>
                        <select class="form-control" id="program" name="interested_program">
                          <option value="">Select a program</option>
                          <option>MBBS</option>
                          <option>Pharmacy</option>
                          <option>Engineering</option>
                          <option>Business Administration</option>
                          <option>Other</option>
                        </select>
                        <span class="text-danger error-interested_program span-bs"></span>
                        </div> 
                      </div>
                    </div>

                

                    <div class="col-12">
                      <button type="submit" class="btn btn-primary w-100" id="submitBtn">Submit</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div> -->

    <div class="header header-light head-shadow"  >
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
              @endif
            </ul>
            <ul class="nav-menu align-to-right">

              <li class="mega-dropdown"><a href="#">Study Destination<span class="submenu-indicator"></span></a>
                <ul class="nav-dropdown nav-submenu mega-dropdown-menu">
                  <div class="row">
                    @foreach ($menuDestinations->chunk(4) as $chunk)
                      {{-- Split into columns of 5 items --}}
                      <div class="col-12 col-sm-12 col-md-3">
                        <ul>
                          @foreach ($chunk as $destination)
                            <li>
                              <a href="{{ url('/') }}/{{ $destination->destination_slug }}">
                                <img src="{{ asset('country/fm/' . slugify($destination->getIso->iso) . '.png') }}"
                                  alt=" {{ $destination->destination_name }} flag">
                                {{ $destination->destination_name }}
                              </a>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    @endforeach
                  </div>
                </ul>
              </li>

              <li><a href="{{ route('universities') }}">Universities</a></li>
              <li><a href="{{ route('blog') }}">Blog</a></li>
              <li><a href="{{ url('/') }}/exams">Exams</a></li>
              <li><a href="{{ route('services') }}">Services</a></li>
            </ul>
          </div>
        </nav>
      </div>
    </div>
    <div class="clearfix"></div>
    <!-- Top header-->
