@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<div class="image-cover ed_detail_head lg" style="background:url(assets/img/ub.jpg);" data-overlay="8">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12 col-md-12">
        <div class="ed_detail_wrap light">
          <ul class="cources_facts_list">
            <li class="facts-1"><a href="index.html">Home</a></li>
            <li class="facts-1"><a href="#">Team</a></li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">Mohd Abdul Rafay</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Content -->
<section class="bg-light pb-3">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-12">
        <!-- all universities -->
        <div class="dashboard_container bg-transparent shadow-0">
          <div class="dashboard_container_body">
            <div id="accordionExample" class="accordion shadow circullum">
              <div class="card mb-3 p-4">
                <div class="row align-items-center">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div>
                      <div class="dashboard_container_body p-4 bg-light">
                        <div class="viewer_detail_wraps">
                          <div class="viewer_detail_thumb">
                            <img src="https://www.britannicaoverseas.com/uploads/destination/usa_1694003802.jpg" class="img-fluid" alt="">
                            <div class="viewer_status">Active</div>
                          </div>
                          <div class="caption">
                            <div class="viewer_package_status">6 year experience</div>
                            <div class="viewer_header">
                              <h4>Mohd Abdul Rafay</h4>
                              <span class="viewer_location">Designation : Web Designer, Canada</span>
                              <span class="viewer_location">Branch Name : Gurugram , Hariyana</span>

                            </div>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">
                    <h4 class="b-b pb-2 pt-4 theme-cl1">About Abdul Rafay</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the</p>
                  </div>
                  <div class="col-lg-6 mt-3 mb-3">
                    <h4 class="b-b pb-2 theme-cl1">Highlights</h4>
                    <ul class="lists-3 mt-3">
                      <li>Engaged with content development and SEO</li>
                      <li>Studied B.Sc. from the University of Calcutta</li>
                      <li>Formerly worked in an esteemed E-commerce sector</li>
                      <li>Engaged with content development and SEO</li>
                      <li>Studied B.Sc. from the University of Calcutta</li>
                      <li>Formerly worked in an esteemed E-commerce sector</li>
                      <li>Studied B.Sc. from the University of Calcutta</li>
                    </ul>
                  </div>
                  <div class="col-lg-6 mt-3 mb-3">
                    <h4 class="b-b pb-2 theme-cl1">Education</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                      since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                    since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                  </div>
                  <div class="col-md-12">
                    <h4 class="b-b pb-2 theme-cl1 mt-4">Skills</h4>
                    <div class="rating-bars">
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">HTML</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating high" data-rating="4.7">
                            <span class="rating-bars-rating-inner" style="width: 85%;"></span>
                          </span>
                          <strong>85%</strong>
                        </span>
                      </div>
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">CSS</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating good" data-rating="3.9">
                            <span class="rating-bars-rating-inner" style="width: 75%;"></span>
                          </span>
                          <strong>75%</strong>
                        </span>
                      </div>
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">SEO</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating mid" data-rating="3.2">
                            <span class="rating-bars-rating-inner" style="width: 52.2%;"></span>
                          </span>
                          <strong>53%</strong>
                        </span>
                      </div>
                      <div class="rating-bars-item">
                        <span class="rating-bars-name">PHP</span>
                        <span class="rating-bars-inner">
                          <span class="rating-bars-rating poor" data-rating="2.0">
                            <span class="rating-bars-rating-inner" style="width:20%;"></span>
                          </span>
                          <strong>20%</strong>
                        </span>
                      </div>
                    </div>
                    <h4 class="b-b pb-2 theme-cl1 mt-4">Experience</h4>
                    <p class="font-size-16">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                    <h4 class="b-b pb-2 theme-cl1 mt-4">Language</h4>
                    <ul class="list-btn">
                      <li><span>Hindi</span></li>
                      <li><span>English</span></li>
                      <li><span>Portuguese</span></li>
                      <li><span>Spanish</span></li>
                      <li><span>Armenian</span></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</section>
<section class="pt-4 pb-5">
  <div class="log-space">
    <div class="container">
      <div class="row no-gutters position-relative log_rads">
        <div class="d-none d-md-block col-lg-6 col-md-5 bg-cover" style="background:#1f2431 url(https://www.britannicaoverseas.com/front/assets/img/log.png)no-repeat;">
          <div class="lui_9okt6">
            <div class="_loh_revu97">
              <div id="reviews-login" class="slick-initialized slick-slider">

                <!-- Single Reviews -->
                <div aria-live="polite" class="slick-list draggable"><div class="slick-track"  role="listbox"><div class="_loh_r96 slick-slide slick-current slick-active" data-slick-index="0" aria-hidden="false">
                  <div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
                  <div class="_loh_r92">
                    <h4>Good Services</h4>
                  </div>
                  <div class="_loh_r93">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                    labore et dolore magna aliqua.</p>
                  </div>
                  <div class="_loh_foot_r93">
                    <h4>Adam Wilsom</h4>
                    <span>Mak Founder</span>
                  </div>
                </div></div></div>

              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-7 position-static p-2">
          <div class="log_wraps booking">
            <form action="https://www.britannicaoverseas.com/book-demo/save-info" method="post">
              <input type="hidden" name="_token" value="yA8V9WRRueIjwbTj0gT1AyKPRL2H1Jx95oDn0ULh">
              <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" value="03AFcWeA79zE_bTRz-zigcY9vjvk1XfW_SNCl65nSMFpUQwYLOPWAcQYTbN-Em3BWKEqOdVeF7xieT5nVs6wQ9-FdkD8YA1vNeNugi7At5L96Yewsh1FM-VeafifIFtrhxzwAK7TaJdaqNEsQLj0bu16PAdwcoSis2EGQpy_btB--pHgyg90C9HlNuDPYuMJLy5Qw5Zeo-kwAVYO4Aa94BL4XSqBn0xqVpYFsiX-lCe7TBLC3hRTtDW4T6yUtPpXZPPQNqwVUru1INcpNTArSDb2fvGBww7-HGXUVBOFom7rnP5NTJVnyZgyzELFc87R5BLOlQ90t19OocHaAUmlp1rdjjZvutZg_CrAE-zomQUNzsqWtqiu4cnZ4wVwbvzXpCfwwM2HhuDvPNEDWNnTAHSDd5Xnivv3UVDJKvwJLQkxm2D_ZIXUKhKIi-jCIazBnF1dOWhaXuocn35qK_houwdtv_iOW_zLfxSV4zDzOgtLjmMtOuBQe-hTgpn6pi6zQIQtHQvQI3SFgeYiwKiuKF-9Go5dExmUysWU1gmOmj1xn73xs2C0x_1DAKJ4eixJh9_hdjnx7P0_ctyjwTWd2OHwMNZIl_GYznEKmESnEjqGpDbx3Pa-Aziv-HoGjVRB3xAKnRjvttwH8yFyGta0DmpqvUhFxZ1gHbBDu-kkLsIKGoLQr59VUjdkAyEwt_4apuWRT5GSb47oGol1UgoI1CIIva4OrDDH7BSaxQMiAQXHghbBSxipBWPxGY9sIs2ap0y3otXxiVEQUnql7gLwrrK7kq3H1cTiJQUfU1UpS6PzyiVUSyaRQ_iI4NG_64uL-aOSLan4JvSfULldJ--8zle0Tsa_O1eYL8WnL1ZEpEJeV6hIyh0Z6xi5_RvLEL-0YRwQ2jX2QKNck5heUBr8tCNNH44iBoCUa3RcWC8ERyUsPwN05KS5yfnAkMVGFJWoqNBJNUjaTsTlomj39U4dso2pBu-qtXfK5-tENU9zCHcASWztZL9w0Es0VR-fYM9ABns3uYAd8D8CMH0jJ6PT2UrTN7Iw5o_En294et2X5Q3ZUOtKx9VZ21HK8O80B36bGAXlP72iOCBqB_uwqyldN6S11KgzeAKhCnsqg4i6T5PTA2OR0j-AdndZZxyOSDmy0sFRk6FJUx-SmpNYinwopObkLAo-qkk-bnipRM7SlWDma8dVRZ5VrGhK_hDTEjs0ihk6k4GBbOelw75fhHNDtdzV_IE1k1i6-dg7c0XmpEHL2X1YPAMh3HtMbxMezUnSKMJBr0xJtS2_aIFanP0D6b2t8-4Pw5PJ7B3ZFpWtaaxETW4P_THuh76D3QD7Q6maC--lr4hYAQOMrucdHtD85_r1mEzOQdN59gHQvRtaiR7Fmk9ug_TpzHUAP7gnFTODbadsBuqCD8RAnkAnQ-1OBz_lqR2fd4mcxkPJxQ_m-x_LNWKyIb0ZXQ03nkds_6xJPLVXCzrTVhhLEe35n2HDwRHACDn6L3dwHWjQwsr3bSQdbDJknDUalVXWbmhCwh3wBhJ1WnSeNiWK_k_LQjqjGsaDSz-zRh1ayQ7McND840MTdhEssMjnnqeYB5BQyq-pyyIwipEA-DFfaGNuaXFwRVDbfOxgdLs3QJvmFDbaDH4tKXTVZYWJt4IXhyW-D3GvvIvZJ0_HIws2T-bnLM-2fBDCH1fz4DjXpd1UAbVcRW15kr4UuzANLaCxjN8n4VEGjw7IGAfKyIyY5nil9XKvc4ztg9eOtbewJW_g">
              <div class="row align-items-center">

                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Degree you’re planning to study</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-book"></span></div>
                      <select name="degree_planning_to_study" class="form-control b-0 pl-0 bg-white" required="">
                        <option value="">Select type of degree</option>
                        <option value="PG / Master's Degree">PG / Master's Degree
                        </option>
                        <option value="Grade 10">Grade 10
                        </option>
                        <option value="Foundation / Pre-U / A-level">Foundation / Pre-U / A-level
                        </option>
                        <option value="Diploma">Diploma
                        </option>
                        <option value="Post Graduate Certificate / Diploma">Post Graduate Certificate / Diploma
                        </option>
                        <option value="Under Graduate">Under Graduate
                        </option>
                        <option value="Integrated Masters">Integrated Masters
                        </option>
                        <option value="Doctorate / PhD">Doctorate / PhD
                        </option>
                        <option value="Top-up Degree">Top-up Degree
                        </option>
                        <option value="UG Certificate">UG Certificate
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>When are you going to study abroad?</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-calendar"></span></div>
                      <select name="year_planning_to_study" class="form-control b-0 pl-0 bg-white">
                        <option value="">Select year</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Are you Interested in Paid Counselling?</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-user"></span></div>
                      <select name="intrested_in_paid_counselling" class="form-control b-0 pl-0 bg-white">
                        <option value="">Select type of counselling</option>
                        <option value="Yes">
                          Yes
                        </option>
                        <option value="No">No
                        </option>
                        <option value="Not Sure">Not
                        Sure</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Name</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-user"></span></div>
                      <input name="name" type="text" class="form-control b-0 pl-0" placeholder="Enter Name" value="" required="">
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Email ID</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-email"></span></div>
                      <input name="email" type="email" class="form-control b-0 pl-0" placeholder="eg: example@gmail.com" value="" required="">
                    </div>
                    <div class="mini">You will recieve a verification code on this Email id</div>
                  </div>
                </div>

                <div class="col-12">
                  <label>Enter your mobile number</label>
                  <div class="row">
                    <div class="col-3 pr-0">
                      <select name="c_code" class="form-control bg-white p-2">
                        <option value="1">
                        +(1) CAN </option>
                        <option value="1">
                        +(1) USA </option>
                        <option value="1">
                        +(1)  </option>
                        <option value="7">
                        +(7) KAZ </option>
                        <option value="20">
                        +(20) EGY </option>
                        <option value="27">
                        +(27) ZAF </option>
                        <option value="30">
                        +(30) GRC </option>
                        <option value="31">
                        +(31) NLD </option>
                        <option value="32">
                        +(32) BEL </option>
                        <option value="33">
                        +(33) FRA </option>
                        <option value="34">
                        +(34) ESP </option>
                        <option value="36">
                        +(36) HUN </option>
                        <option value="39">
                        +(39) VAT </option>
                        <option value="39">
                        +(39) ITA </option>
                        <option value="40">
                        +(40) ROM </option>
                        <option value="41">
                        +(41) CHE </option>
                        <option value="43">
                        +(43) AUT </option>
                        <option value="44">
                        +(44) GBR </option>
                        <option value="45">
                        +(45) DNK </option>
                        <option value="46">
                        +(46) SWE </option>
                        <option value="47">
                        +(47) NOR </option>
                        <option value="47">
                        +(47) SJM </option>
                        <option value="48">
                        +(48) POL </option>
                        <option value="49">
                        +(49) DEU </option>
                        <option value="51">
                        +(51) PER </option>
                        <option value="52">
                        +(52) MEX </option>
                        <option value="53">
                        +(53) CUB </option>
                        <option value="54">
                        +(54) ARG </option>
                        <option value="55">
                        +(55) BRA </option>
                        <option value="56">
                        +(56) CHL </option>
                        <option value="57">
                        +(57) COL </option>
                        <option value="58">
                        +(58) VEN </option>
                        <option value="60">
                        +(60) MYS </option>
                        <option value="61">
                        +(61) AUS </option>
                        <option value="61">
                        +(61)  </option>
                        <option value="62">
                        +(62) IDN </option>
                        <option value="63">
                        +(63) PHL </option>
                        <option value="64">
                        +(64) NZL </option>
                        <option value="65">
                        +(65) SGP </option>
                        <option value="66">
                        +(66) THA </option>
                        <option value="70">
                        +(70) RUS </option>
                        <option value="81">
                        +(81) JPN </option>
                        <option value="82">
                        +(82) KOR </option>
                        <option value="84">
                        +(84) VNM </option>
                        <option value="86">
                        +(86) CHN </option>
                        <option value="90">
                        +(90) TUR </option>
                        <option value="91" selected="">
                        +(91) IND </option>
                        <option value="92">
                        +(92) PAK </option>
                        <option value="93">
                        +(93) AFG </option>
                        <option value="94">
                        +(94) LKA </option>
                        <option value="95">
                        +(95) MMR </option>
                        <option value="98">
                        +(98) IRN </option>
                        <option value="211">
                        +(211) SSD </option>
                        <option value="212">
                        +(212) MAR </option>
                        <option value="212">
                        +(212) ESH </option>
                        <option value="213">
                        +(213) DZA </option>
                        <option value="216">
                        +(216) TUN </option>
                        <option value="218">
                        +(218) LBY </option>
                        <option value="220">
                        +(220) GMB </option>
                        <option value="221">
                        +(221) SEN </option>
                        <option value="222">
                        +(222) MRT </option>
                        <option value="223">
                        +(223) MLI </option>
                        <option value="224">
                        +(224) GIN </option>
                        <option value="225">
                        +(225) CIV </option>
                        <option value="226">
                        +(226) BFA </option>
                        <option value="227">
                        +(227) NER </option>
                        <option value="228">
                        +(228) TGO </option>
                        <option value="229">
                        +(229) BEN </option>
                        <option value="230">
                        +(230) MUS </option>
                        <option value="231">
                        +(231) LBR </option>
                        <option value="232">
                        +(232) SLE </option>
                        <option value="233">
                        +(233) GHA </option>
                        <option value="234">
                        +(234) NGA </option>
                        <option value="235">
                        +(235) TCD </option>
                        <option value="236">
                        +(236) CAF </option>
                        <option value="237">
                        +(237) CMR </option>
                        <option value="238">
                        +(238) CPV </option>
                        <option value="239">
                        +(239) STP </option>
                        <option value="240">
                        +(240) GNQ </option>
                        <option value="241">
                        +(241) GAB </option>
                        <option value="242">
                        +(242) COG </option>
                        <option value="242">
                        +(242) COD </option>
                        <option value="244">
                        +(244) AGO </option>
                        <option value="245">
                        +(245) GNB </option>
                        <option value="246">
                        +(246)  </option>
                        <option value="248">
                        +(248) SYC </option>
                        <option value="249">
                        +(249) SDN </option>
                        <option value="250">
                        +(250) RWA </option>
                        <option value="251">
                        +(251) ETH </option>
                        <option value="252">
                        +(252) SOM </option>
                        <option value="253">
                        +(253) DJI </option>
                        <option value="254">
                        +(254) KEN </option>
                        <option value="255">
                        +(255) TZA </option>
                        <option value="256">
                        +(256) UGA </option>
                        <option value="257">
                        +(257) BDI </option>
                        <option value="258">
                        +(258) MOZ </option>
                        <option value="260">
                        +(260) ZMB </option>
                        <option value="261">
                        +(261) MDG </option>
                        <option value="262">
                        +(262) REU </option>
                        <option value="263">
                        +(263) ZWE </option>
                        <option value="264">
                        +(264) NAM </option>
                        <option value="265">
                        +(265) MWI </option>
                        <option value="266">
                        +(266) LSO </option>
                        <option value="267">
                        +(267) BWA </option>
                        <option value="268">
                        +(268) SWZ </option>
                        <option value="269">
                        +(269) COM </option>
                        <option value="269">
                        +(269)  </option>
                        <option value="290">
                        +(290) SHN </option>
                        <option value="291">
                        +(291) ERI </option>
                        <option value="297">
                        +(297) ABW </option>
                        <option value="298">
                        +(298) FRO </option>
                        <option value="299">
                        +(299) GRL </option>
                        <option value="350">
                        +(350) GIB </option>
                        <option value="351">
                        +(351) PRT </option>
                        <option value="352">
                        +(352) LUX </option>
                        <option value="353">
                        +(353) IRL </option>
                        <option value="354">
                        +(354) ISL </option>
                        <option value="355">
                        +(355) ALB </option>
                        <option value="356">
                        +(356) MLT </option>
                        <option value="357">
                        +(357) CYP </option>
                        <option value="358">
                        +(358) FIN </option>
                        <option value="359">
                        +(359) BGR </option>
                        <option value="370">
                        +(370) LTU </option>
                        <option value="371">
                        +(371) LVA </option>
                        <option value="372">
                        +(372) EST </option>
                        <option value="373">
                        +(373) MDA </option>
                        <option value="374">
                        +(374) ARM </option>
                        <option value="375">
                        +(375) BLR </option>
                        <option value="376">
                        +(376) AND </option>
                        <option value="377">
                        +(377) MCO </option>
                        <option value="378">
                        +(378) SMR </option>
                        <option value="380">
                        +(380) UKR </option>
                        <option value="381">
                        +(381)  </option>
                        <option value="385">
                        +(385) HRV </option>
                        <option value="386">
                        +(386) SVN </option>
                        <option value="387">
                        +(387) BIH </option>
                        <option value="389">
                        +(389) MKD </option>
                        <option value="420">
                        +(420) CZE </option>
                        <option value="421">
                        +(421) SVK </option>
                        <option value="423">
                        +(423) LIE </option>
                        <option value="500">
                        +(500) FLK </option>
                        <option value="501">
                        +(501) BLZ </option>
                        <option value="502">
                        +(502) GTM </option>
                        <option value="503">
                        +(503) SLV </option>
                        <option value="504">
                        +(504) HND </option>
                        <option value="505">
                        +(505) NIC </option>
                        <option value="506">
                        +(506) CRI </option>
                        <option value="507">
                        +(507) PAN </option>
                        <option value="508">
                        +(508) SPM </option>
                        <option value="509">
                        +(509) HTI </option>
                        <option value="590">
                        +(590) GLP </option>
                        <option value="591">
                        +(591) BOL </option>
                        <option value="592">
                        +(592) GUY </option>
                        <option value="593">
                        +(593) ECU </option>
                        <option value="594">
                        +(594) GUF </option>
                        <option value="595">
                        +(595) PRY </option>
                        <option value="596">
                        +(596) MTQ </option>
                        <option value="597">
                        +(597) SUR </option>
                        <option value="598">
                        +(598) URY </option>
                        <option value="599">
                        +(599) ANT </option>
                        <option value="670">
                        +(670)  </option>
                        <option value="672">
                        +(672)  </option>
                        <option value="672">
                        +(672) NFK </option>
                        <option value="673">
                        +(673) BRN </option>
                        <option value="674">
                        +(674) NRU </option>
                        <option value="675">
                        +(675) PNG </option>
                        <option value="676">
                        +(676) TON </option>
                        <option value="677">
                        +(677) SLB </option>
                        <option value="678">
                        +(678) VUT </option>
                        <option value="679">
                        +(679) FJI </option>
                        <option value="680">
                        +(680) PLW </option>
                        <option value="681">
                        +(681) WLF </option>
                        <option value="682">
                        +(682) COK </option>
                        <option value="683">
                        +(683) NIU </option>
                        <option value="684">
                        +(684) WSM </option>
                        <option value="686">
                        +(686) KIR </option>
                        <option value="687">
                        +(687) NCL </option>
                        <option value="688">
                        +(688) TUV </option>
                        <option value="689">
                        +(689) PYF </option>
                        <option value="690">
                        +(690) TKL </option>
                        <option value="691">
                        +(691) FSM </option>
                        <option value="692">
                        +(692) MHL </option>
                        <option value="850">
                        +(850) PRK </option>
                        <option value="852">
                        +(852) HKG </option>
                        <option value="853">
                        +(853) MAC </option>
                        <option value="855">
                        +(855) KHM </option>
                        <option value="856">
                        +(856) LAO </option>
                        <option value="880">
                        +(880) BGD </option>
                        <option value="886">
                        +(886) TWN </option>
                        <option value="960">
                        +(960) MDV </option>
                        <option value="961">
                        +(961) LBN </option>
                        <option value="962">
                        +(962) JOR </option>
                        <option value="963">
                        +(963) SYR </option>
                        <option value="964">
                        +(964) IRQ </option>
                        <option value="965">
                        +(965) KWT </option>
                        <option value="966">
                        +(966) SAU </option>
                        <option value="967">
                        +(967) YEM </option>
                        <option value="968">
                        +(968) OMN </option>
                        <option value="970">
                        +(970)  </option>
                        <option value="971">
                        +(971) ARE </option>
                        <option value="972">
                        +(972) ISR </option>
                        <option value="973">
                        +(973) BHR </option>
                        <option value="974">
                        +(974) QAT </option>
                        <option value="975">
                        +(975) BTN </option>
                        <option value="976">
                        +(976) MNG </option>
                        <option value="977">
                        +(977) NPL </option>
                        <option value="992">
                        +(992) TJK </option>
                        <option value="994">
                        +(994) AZE </option>
                        <option value="995">
                        +(995) GEO </option>
                        <option value="996">
                        +(996) KGZ </option>
                        <option value="998">
                        +(998) UZB </option>
                        <option value="1242">
                        +(1242) BHS </option>
                        <option value="1246">
                        +(1246) BRB </option>
                        <option value="1264">
                        +(1264) AIA </option>
                        <option value="1268">
                        +(1268) ATG </option>
                        <option value="1284">
                        +(1284) VGB </option>
                        <option value="1340">
                        +(1340) VIR </option>
                        <option value="1345">
                        +(1345) CYM </option>
                        <option value="1441">
                        +(1441) BMU </option>
                        <option value="1473">
                        +(1473) GRD </option>
                        <option value="1649">
                        +(1649) TCA </option>
                        <option value="1664">
                        +(1664) MSR </option>
                        <option value="1670">
                        +(1670) MNP </option>
                        <option value="1671">
                        +(1671) GUM </option>
                        <option value="1684">
                        +(1684) ASM </option>
                        <option value="1758">
                        +(1758) LCA </option>
                        <option value="1767">
                        +(1767) DMA </option>
                        <option value="1784">
                        +(1784) VCT </option>
                        <option value="1787">
                        +(1787) PRI </option>
                        <option value="1809">
                        +(1809) DOM </option>
                        <option value="1868">
                        +(1868) TTO </option>
                        <option value="1869">
                        +(1869) KNA </option>
                        <option value="1876">
                        +(1876) JAM </option>
                        <option value="7370">
                        +(7370) TKM </option>
                      </select>
                    </div>
                    <div class="col-9 pl-1">
                      <div class="form-group mb-0">
                        <div class="input-group">
                          <div class="input-icon"><span class="ti-mobile"></span></div>
                          <input name="mobile" type="text" class="form-control b-0 bg-white pl-0" placeholder="eg. 12345 78901" value="" required="">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mini">You will recieve a verification code on this number</div>
                </div>

                <div class="col-lg-12 mt-4">
                  <div class="form-group"><button class="slot-btn btn btn_apply w-100" type="submit">Book Your Slot</button></div>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style type="text/css">

  .list-btn li  {padding: 0px 10px 0px;
    margin: 15px 0px 15px;
    display: inline-flex;}

    .list-btn li span {
      padding: 13px 18px 13px;
      background: #f4f8fa;
      border-radius: 18px;
      font-weight: 600;
    }

    .list-btn li :hover{

      background: rgba(218, 11, 78,0.2) ;
    }

    .btn.btn_apply.w-100 {
      background: #da0b4e;
      height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 4px;
      color: #ffffff;
    }
    .viewer_location {display: block;}

    .customize-tab.tabs_creative .nav-link {
      font-weight: 600;
      display: block;
      background: #edf0f5;
      border-radius: 4px;
      border: 1px solid #edf0f5 !important;
      margin-right: 0.5rem;
      padding: 8px 30px 8px;
    }
  </style>
  @endsection
