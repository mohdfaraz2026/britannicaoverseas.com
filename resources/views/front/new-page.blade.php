@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')


<body class="red-skin">
  <!-- Breadcrumb -->
  <div class="image-cover ed_detail_head lg" style="background:#f4f4f4 url(front/assets/img/new-page-img.jpg);" data-overlay="8">
    <div class="container">
      <div class="row">

        <div class="col-lg-7 col-md-9">
          <div class="ed_detail_wrap light">

            <div class="ed_header_caption job-heading">
             <ul class="cources_facts_list">
              <li class="facts-1"><a href="https://studyabroad.britannicaoverseas.com/">Home</a></li>
              <li class="facts-1"><a href="https://studyabroad.britannicaoverseas.com/services">Jobs</a>
              </li>
              <li class="facts-1">Nursing Jobs in Malaysia
              </li>
            </ul>
            <h2 class="ed_title">Nursing Job Recruitment In Malaysia For Indian Nurse</h2>
            <p>Malaysian nursing jobs are integral to the nation’s healthcare landscape, with nurses playing a vital role in delivering quality patient care.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->

<!-- Content -->
<section class="bg-light pt-40 pb-40">
  <div class="container">
    <div class="row">

      <div class="col-lg-8 col-md-8">
        <div class="nursing-image">
          <div class="thumb">
            <div class="sec-heading heading-padding">
              <h2>Latest Nursing Jobs In Malaysia For Indian Nurses & Foreigners - Britannica Overseas</h2>
            </div>
            <div class="row align-items-center mb-3">
              <div class="col-8">
                <div class="new-author">
                  <div class="img-div">
                    <img src="https://studyabroad.britannicaoverseas.com/uploads/users/britannica-author_1691754396.jpg" alt="Britannica Team"><i class="fa fa-check-circle"></i>
                  </div>
                  <div class="cont-div">
                    <a href="#">Britannica Team </a><span> Updated on - Sep 20, 2023</span>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <!--a href="#" class="new-share">Share <i class="fa fa-share-alt"></i></a-->
                <div class="share-button">
                  <div class="share-button__back">
                    <a class="share__link" href="#"><i class="ti-facebook share__icon"></i></a>
                    <a class="share__link" href="#"><i class="ti-twitter share__icon"></i></a>
                    <a class="share__link" href="#"><i class="ti-instagram share__icon"></i></a>
                    <a class="share__link" href="#"><i class="ti-linkedin share__icon"></i></a>
                  </div>
                  <div class="share-button__front">
                    <p class="share-button__text">Share <i class="fa fa-share-alt"></i></p>
                  </div>
                </div>
              </div>
            </div>
            <div class="img">
              <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/banner-brita.jpg">
            </div>

          </div>
        </div>
        <div class="enquiry-sec">
          <a href="#" class="big-center-btn enquiry-width open-button btn btn-modern dark"onclick="openForm()">Enquire Now<span><i class="ti-arrow-right"></i></span></a>
       </div> 
      
       <!-- The form -->
       <div class="form-popup" id="myForm">
        <form action="/action_page.php" class="form-container form-heading">
          <h5 class="title mb-3 text-center"><span>Get Free </span> Demo</h5>
          <div class="col-lg-12">
              <div class="form-group">
                <div class="input-group form-input">
                  <input name="name" type="text" class="form-control b-0" placeholder="Full Name*" value="" required="">
                </div>
                <div class="input-group form-input mt-3">
                   <input class="form-control b-0 " type="text" placeholder="+91 (702) 123-4567"   value="+91">
                </div>
              </div>
            </div>
            
            <div class="col-lg-12">
              <div class="form-group">
                <div class="input-group form-input">
                  <input name="email" type="email" class="form-control b-0" placeholder="Email ID" value="" required="">
                </div>
              </div>
              <div class="form-group form-input">
        <select name="current_qualification_level" id="current_qualification_level" class="form-control bg-white">
        <option value="">Select Option</option>
        <option value="Nursing Jobs in UK">Nursing Jobs in UK</option>
        <option value="Nursing Jobs In Malaysia">Nursing Jobs In Malaysia</option>
        <option value="OET Coaching">OET Coaching</option>
        <option value="Nursing Counselling">Nursing Counselling</option>
        <option value="Radiotherapist Job">Radiotherapist Job</option>
        <option value="I am ready for the Job">I am ready for the Job</option>
    </select>
                <span class="text-danger">
                </span>
              </div>
              <div class="form-group form-input">
    <select name="current_qualification_level" id="current_qualification_level" class="form-control bg-white">
        <option value="">Select State</option>
        <option value="Andhra Pradesh">Andhra Pradesh</option>
        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
        <option value="Assam">Assam</option>
        <option value="Bihar">Bihar</option>
        <option value="Chhattisgarh">Chhattisgarh</option>
        <option value="Goa">Goa</option>
        <option value="Gujarat">Gujarat</option>
        <option value="Haryana">Haryana</option>
        <option value="Himachal Pradesh">Himachal Pradesh</option>
        <option value="Jharkhand">Jharkhand</option>
        <option value="Karnataka">Karnataka</option>
        <option value="Kerala">Kerala</option>
        <option value="Madhya Pradesh">Madhya Pradesh</option>
        <option value="Maharashtra">Maharashtra</option>
        <option value="Manipur">Manipur</option>
        <option value="Meghalaya">Meghalaya</option>
        <option value="Mizoram">Mizoram</option>
        <option value="Nagaland">Nagaland</option>
        <option value="Odisha">Odisha</option>
        <option value="Punjab">Punjab</option>
        <option value="Rajasthan">Rajasthan</option>
        <option value="Sikkim">Sikkim</option>
        <option value="Tamil Nadu">Tamil Nadu</option>
        <option value="Telangana">Telangana</option>
        <option value="Tripura">Tripura</option>
        <option value="Uttar Pradesh">Uttar Pradesh</option>
        <option value="Uttarakhand">Uttarakhand</option>
        <option value="West Bengal">West Bengal</option>
    </select>
    <button type="submit" class="btn">Submit</button>
    <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
</div>
            </div>
         
        </form>
      </div>
      <div class="edu_wraper box-style mt-5">
          <h3>Latest Nursing Jobs In Malaysia For Indian Nurses & Foreigners - Britannica Overseas</h3>

        <p>Malaysian nursing jobs are integral to the nation’s healthcare landscape, with nurses playing a vital role in delivering quality patient care. Statistics indicate that a significant percentage of the healthcare workforce in Malaysia comprises dedicated and skilled nursing professionals. The demand for nurses remains robust, reflecting the importance placed on their contributions to the healthcare system.</p>
        <p>The Health Ministry is implementing diverse initiatives to augment the count of medical officers in government hospitals. As of 2021, the nurse-to-patient ratio in Malaysia has improved to 1:283, showcasing progress from the 1:302 ratio recorded in 2017.
        In response to the anticipated demand, the nation’s healthcare system is expected to need around 113,472 nurses by 2025. The Health Ministry, in collaboration with the Higher Education Minister, is proactively addressing the restriction on new private nursing colleges to enhance the influx of local nurses.</p>
        <p>In response to the anticipated demand, the Malaysian government has introduced flexibility in the recruitment of international nurses for both public and private hospitals, ensuring timely fulfillment of healthcare staffing needs.</p>
      </div>

      <!-- All Info Show in Tab -->
      <div class="tab_box_info mt-4">
        <ul class="nav nav-pills mb-3 light" id="pills-tab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="overview-tab" data-toggle="pill" href="#overview" role="tab" aria-controls="overview" aria-selected="true">Overview</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="curriculum-tab" data-toggle="pill" href="#curriculum" role="tab" aria-controls="curriculum" aria-selected="false">Salary</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" id="reviews-tab" data-toggle="pill" href="#reviews" role="tab" aria-controls="reviews" aria-selected="false">Benefit</a>
          </li>
          
        </ul>

        <div class="tab-content" id="pills-tabContent">

          <!-- Overview Detail -->
          <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
            <!-- Overview -->
            <div class="edu_wraper box-style">
              <h4 class="edu_title">Why Choose Nursing Jobs In Malaysia?</h4>
              <p>The allure of Malaysian nursing jobs extends beyond remuneration and benefits. The country’s healthcare institutions foster a supportive work environment, emphasizing work-life balance and creating a conducive space for career advancement.</p>    
              <h4>Nursing Job Opportunities At Malaysia For Indian Nurses</h4>
              <p>An APHM survey conducted in November 2022 across 103 private hospitals nationwide revealed a demand for an extra nurses between 2023 and 2025. This requirement primarily pertains to basic nursing positions. With a diverse and multicultural society, Indian nurses in Malaysia often find themselves welcomed into a vibrant community, enhancing their overall experience.</p>
            </div>
          </div>

          <!-- Curriculum Detail -->
          <div class="tab-pane fade" id="curriculum" role="tabpanel" aria-labelledby="curriculum-tab">
            <div class="edu_wraper box-style">

              <div id="accordionExample" class="accordion shadow circullum">

                <!-- Part 1 -->
                <div class="card">
                  <div id="headingOne" class="card-header bg-white shadow-sm border-0">
                    <h6 class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="d-block position-relative text-dark collapsible-link py-2">See Also: UK NHS Nursing Jobs</a></h6>
                  </div>
                  <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse show">
                    <div class="card-body pl-3 pr-3">
                      <p>Malaysian nursing jobs not only provide financial stability and professional growth but also offer a holistic and enriching work environment that values the crucial role nurses play in the healthcare sector.</p>
                      <ul class="lists-3 pra-pl">
                        <li>Global Exposure:</li>
                        <p>Experience working in a multicultural environment with professionals from diverse backgrounds.</p>
                        <li>Competitive Compensation:</li>
                        <p>Competitive salaries, housing allowances, and medical coverage.</p>
                        <li>Career Advancement:</li>
                        <p>Emphasis on professional development and opportunities for career growth.</p>
                        <li>Work-Life Balance:</li>
                        <p>Malaysia promotes a balanced lifestyle, ensuring personal time alongside a fulfilling career.</p>
                        <li>Growing Demand:</li>
                        <p>Increasing demand for skilled healthcare professionals, providing job security.</p>
                        <li>Professional Support:</li>
                        <p>Supportive work environment, encouraging collaboration and teamwork among healthcare professionals.</p>
                      </ul>
                    </div>

                  </div>
                </div>

                <!-- Part 2 -->
                <div class="card">
                  <div id="headingTwo" class="card-header bg-white shadow-sm border-0">
                    <h6 class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" class="d-block position-relative collapsed text-dark collapsible-link py-2">Average Staff Nurse Salary In Malaysia For Indian</a></h6>
                  </div>
                  <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample" class="collapse">
                    <div class="card-body pl-3 pr-3">
                      <P>In Malaysia, nurse salaries vary based on experience and specialization. Entry-level staff nurses typically earn between RM 2,500 to RM 3,500 per month, while mid-level nurses with 2-5 years of experience can expect salaries ranging from RM 3,500 to RM 6,000 monthly. Experienced nurses with more than 5 years in the field may earn RM 6,000 and above per month.</P>
                      <h6>Salaries Can Also Vary Based On Location And Other Circumstances.</h6>
                      <ul class="lists-3 pra-pl">
                        <li>Entry-level nurses: RM 2,000–2,500 per month</li>

                        <li>Nurses with 1–4 years of experience: RM 2,500–3,500 per month</li>

                        <li>Nurses with 5–9 years of experience: RM 3,500–4,500 per month</li>

                        <li>Nurses with 10+ years of experience: RM 4,500–6,000 per month</li>

                        <li>Staff nurses: RM 4,800 per month</li>

                        <li>Registered nurses: RM 2,500–5,000 per month</li>
                        <li>Senior staff nurses: RM 3,500–6,000 per month</li>
                        <li>Specialized nurses: Higher salaries</li>

                        <p>Specialized nurses, such as those working in critical care units or with specific expertise, may command higher salaries, ranging from RM 4,000 to RM 8,000 or more per month. It’s important to note that these figures are approximate, and actual salaries can vary depending on factors such as the region, healthcare facility, and individual qualifications.</p>
                      </ul>
                    </div>
                  </div>
                </div>

                <!-- Part 3 -->
                <div class="card">
                  <div id="headingThree" class="card-header bg-white shadow-sm border-0">
                    <h6 class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" class="d-block position-relative collapsed text-dark collapsible-link py-2">Why Choose Nursing Jobs In Malaysia With Britannica Overseas Education</a></h6>
                  </div>
                  <div id="collapseThree" aria-labelledby="headingThree" data-parent="#accordionExample" class="collapse">
                    <div class="card-body pl-3 pr-3">
                      <p>Choosing nursing positions in Malaysia with Britannica Overseas is a strategic move for healthcare professionals seeking a rewarding global career. With over 10 years of expertise, Britannica Overseas ensures a wealth of experience in successful placements. Malaysia’s healthcare system offers competitive compensation, structured career development, and a diverse cultural environment. Nurses benefit from the continuous demand for skilled professionals, ensuring job security. The high quality of life and comprehensive support from Britannica Overseas make Malaysia an appealing destination for those looking for a fulfilling international healthcare career.</p>
                      <h5>How Britannica Support You</h5>
                      <p>Embark on a seamless and secure immigration process to Malaysia for work with Britannica Overseas Education. With a dedicated local office in Malaysia, we serve as the bridge connecting you to both the public healthcare system and private hospitals. Our extensive network across the country ensures a safe and efficient process, assisting nurses in securing coveted positions. Explore why discerning Indian nurses prioritize Britannica for their Malaysian career:</p>
                      <ul class="lists-3 pra-pl">
                        <li>Endless Avenues Await:

                        </li>
                        <p>Malaysia’s healthcare landscape offers a spectrum of nursing roles, spanning critical care to mental health. Britannica Overseas, your dedicated support service, adeptly aligns your professional ambitions with promising positions, ensuring a pathway to a fulfilling career.</p>

                        <li>Seamless Transitions Assured:</li>
                        <p>As your support partner, Britannica Overseas, backed by a proficient team and a dedicated local office, navigates the entire process seamlessly. From managing regulatory requirements to securing your preferred role, we handle the paperwork, allowing you to focus on your professional journey.</p>

                        <li>Professional Advancement Awaits:</li>
                        <p>With Britannica Overseas, Malaysia unfolds a tapestry of opportunities for continuous education and career growth for nurses. Elevate your skills and contribute significantly to patient care in a dynamic and evolving healthcare environment.</p>

                        <li>Cultural Immersion Awaits:</li>
                        <p>As your support service, Britannica Overseas encourages you to immerse yourself in Malaysia’s rich cultural tapestry, fostering a multicultural experience in healthcare. It’s more than just a job; it’s an extraordinary adventure that awaits you.</p>

                        <li>Visa Application Made Effortless:</li>
                        <p>Count on Britannica Overseas to navigate the intricacies of visa applications seamlessly. Experience the freedom of a hassle-free process as you embark on your Malaysian journey with confidence. Your healthcare career begins here, with steadfast support from Britannica Overseas.</p>

                        <li>Tailored Assistance At Every Step:</li>


                        <p>Britannica Overseas Support Services ensures personalized support for Malaysian nurses, encompassing interview preparation, accommodation assistance, and continuous guidance. You’re never alone in your journey; Britannica Overseas, your dedicated support partner, is committed to supporting you at every step. Explore the possibilities with confidence and embark on your healthcare career with unwavering support.</p>
                      </ul>
                    </div>
                  </div>
                </div>

                <!-- Part 04 -->
                <div class="card">
                  <div id="headingFour" class="card-header bg-white shadow-sm border-0">
                    <h6 class="mb-0 accordion_title"><a href="#" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour" class="d-block position-relative collapsed text-dark collapsible-link py-2">Malaysia Nursing Job Eligibility Criteria For Indian & International Nurses</a></h6>
                  </div>
                  <div id="collapseFour" aria-labelledby="headingFour" data-parent="#accordionExample" class="collapse">
                    <div class="card-body pl-3 pr-3">
                      <ul class="lists-3 pra-pl">
                        <li>A recognized nursing degree or diploma from an accredited institution.</li>

                        <li>Registration with the nursing regulatory body of the home country.</li>

                        <li>Minimum years of clinical experience as a registered nurse, which may vary based on the specific job requirements.</li>

                        <li>A valid and unrestricted nursing license from the home country, and compliance with the licensing requirements of the Malaysian Nursing Board.</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Instructor Detail -->


          <!-- Reviews Detail -->
          <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">


           
            <!-- Submit Reviews -->
            <div class="edu_wraper box-style">
              <h4 class="edu_title">Submit Reviews</h4>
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

                    <div class="col-lg-12 col-md-12 col-sm-12">
                      <div class="form-group">
                        <label>Review</label>
                        <textarea class="form-control ht-140" placeholder="Review"></textarea>
                      </div>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                      <div class="form-group">
                        <button type="submit" class="btn btn-theme">Submit Review</button>
                      </div>
                    </div>

                  </div>
                </form>
              </div>
            </div>

          </div>


        </div>
      </div>

    </div>
    <div class="col-lg-4 col-md-4">
      <div class="single_widgets widget_category new-page-heading">
        <h5 class="title"><span>Important</span> Exams</h5>
        <ul>
          <li>
            <a href="https://studyabroad.britannicaoverseas.com/exam/ielts/overview">
              IELTS<span><i class="ti-arrow-right"></i></span>
            </a>
          </li>
          <li>
            <a href="https://studyabroad.britannicaoverseas.com/exam/toefl/overview">
              TOEFL<span><i class="ti-arrow-right"></i></span>
            </a>
          </li>
          <li>
            <a href="https://studyabroad.britannicaoverseas.com/exam/oet/overview">
              OET<span><i class="ti-arrow-right"></i></span>
            </a>
          </li>
          <li>
            <a href="https://studyabroad.britannicaoverseas.com/exam/nhs/overview">
              NHS<span><i class="ti-arrow-right"></i></span>
            </a>
          </li>
        </ul>
      </div>
      <div class=" booking-form  single_widgets form-heading widget_category">
        <h5 class="title mb-3 text-center"><span>Get Free </span> Demo</h5>
        <div class="row align-items-center booking p-0">
          <form action="" method="post" class="tab-width">
            <div class="col-lg-12">
              <div class="form-group">
                <div class="input-group form-input">
                  <input name="name" type="text" class="form-control b-0" placeholder="Full Name*" value="" required="">
                </div>
                <div class="input-group form-input mt-3">
                   <input class="form-control b-0 " type="text" placeholder="+91 (702) 123-4567"   value="+91">
                </div>
              </div>
            </div>
            
            <div class="col-lg-12">
              <div class="form-group">
                <div class="input-group form-input">
                  <input name="email" type="email" class="form-control b-0" placeholder="Email ID" value="" required="">
                </div>
              </div>
              <div class="form-group form-input">
                <select name="current_qualification_level" id="current_qualification_level" class="form-control bg-white">
                  <option value="">Select Option</option>
                  <option value="">Nursing Jobs in UK</option>
                  <option value="">Nursing Jobs In Malaysia</option>
                  <option value="">OET Coaching</option>
                  <option value="">Nursing Counselling</option>
                  <option value="">Radiotherapist Job</option>
                  <option value="">I am ready for the Job</option>

                </select>
                <span class="text-danger">
                </span>
              </div>
              <div class="form-group form-input">
                <select name="current_qualification_level" id="current_qualification_level" class="form-control bg-white">
                  <option value="">Select State</option>
                  <option value="">Andhra Pradesh</option>
                  <option value="">Arunachal Pradesh</option>
                  <option value="">Assam</option>
                  <option value="">Bihar</option>
                  <option value="">Chhattisgarh</option>
                  <option value="">Goa</option>
                  <option value="">Gujarat</option>
                  <option value="">Haryana</option>
                  <option value="">Himachal Pradesh</option>
                  <option value="">Jharkhand</option>
                  <option value="">Karnataka</option>
                  <option value="">Kerala</option>
                  <option value="">Madhya Pradesh</option>
                  <option value="">Maharashtra</option>
                  <option value="">Manipur</option>
                  <option value="">Meghalaya</option>
                  <option value="">Mizoram</option>
                  <option value="">Nagaland</option>
                  <option value="">Odisha</option>
                  <option value="">Punjab</option>
                  <option value="">Rajasthan</option>
                  <option value="">Sikkim</option>
                  <option value="">Tamil Nadu</option>
                  <option value="">Telangana</option>
                  <option value="">Tripura</option>
                  <option value="">Uttar Pradesh</option>
                  <option value="">Uttarakhand</option>
                  <option value="">West Bengal</option>
                </select>
                <span class="text-danger">
                </span>
              </div>
            </div>


            <div class="col-lg-12">
              <div class="inline_edu_last demo-btn">
                <a href="#" class="btn btn-theme enroll-btn">Submit Now<i class="ti-angle-right"></i></a>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>

  </div>

</div>
</section>
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="sec-heading center">
          <h2>Let’s <span class="theme-cl"> help you live</span> your dream</h2>
        </div>
      </div>
    </div>
    <div class="row mt-3 arrow_slide five_slide arrow_middle _wrk_prc_wrap active">
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/c1_1693905223.jpg" class="img-fluid" alt="UK">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            UK</h4>
            <a href="https://studyabroad.britannicaoverseas.com/uk" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/canada_1694003866.jpg" class="img-fluid" alt="Canada">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            Canada</h4>
            <a href="https://studyabroad.britannicaoverseas.com/canada" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/australia_1694003416.jpg" class="img-fluid" alt="Australia">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            Australia</h4>
            <a href="https://studyabroad.britannicaoverseas.com/australia" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/germany_1694003453.jpg" class="img-fluid" alt="Germany">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            Germany</h4>
            <a href="https://studyabroad.britannicaoverseas.com/germany" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/cyprus_1694003541.jpg" class="img-fluid" alt="Cyprus">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            Cyprus</h4>
            <a href="https://studyabroad.britannicaoverseas.com/cyprus" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/netherlands_1694003580.jpg" class="img-fluid" alt="Netherlands">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            Netherlands</h4>
            <a href="https://studyabroad.britannicaoverseas.com/netherlands" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/singapore_1694003784.jpg" class="img-fluid" alt="Singapore">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            Singapore</h4>
            <a href="https://studyabroad.britannicaoverseas.com/singapore" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/usa_1694003802.jpg" class="img-fluid" alt="USA">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            USA</h4>
            <a href="https://studyabroad.britannicaoverseas.com/usa" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/new-zealand_1694003819.jpg" class="img-fluid" alt="New Zealand">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            New Zealand</h4>
            <a href="https://studyabroad.britannicaoverseas.com/new-zealand" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
      <div class="singles_items">
        <div class="card shadow-0 mb-0">
          <img src="https://studyabroad.britannicaoverseas.com/uploads/destination/india_1694003915.jpg" class="img-fluid" alt="India">
          <div class="card-header bg-light border-0 pl-4 pr-4">
            <h4 class="text-center" style="font-size:15px; font-weight:600;">Study in
            India</h4>
            <a href="https://studyabroad.britannicaoverseas.com/india" class="btn btn_apply w-100" style="height:40px">View
            Details</a>
          </div>
        </div>
      </div>
    </div>

    <div class="row justify-content-center mt-4">
      <a href="universities" class="btn btn-modern float-none">View all Destinations<span><i
        class="ti-arrow-right"></i></span></a>
      </div>
    </div>
  </section>
  <section class="bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12 mb-3">
          <div class="sec-heading center">
            <h2>Study <span class="theme-cl">Abroad Exams</span> with Britannica</h2>
          </div>
        </div>
      </div>

      <div class="row">

        <div class="col-lg-4 col-md-4 col-sm-6">
          <div class="education_block_grid style_2 mb-4">
            <div class="education_block_body">
              <div class="course-short">IELTS</div>
              <h4 class="bl-title"><a href="exam-detail">International English Language Testing System</a></h4>
            </div>
            <div class="cources_info_style3">
              <p class="mb-0">International English Language Testing System (IELTS) is an international standardized
              test that measures the level...</p>
            </div>
            <div class="education_block_footer align-items-center p-3">
              <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                class="fa fa-arrow-right ml-1"></i></a></div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="education_block_grid style_2 mb-4">
              <div class="education_block_body">
                <div class="course-short">TOEFL</div>
                <h4 class="bl-title"><a href="exam-detail">Test of English as a Foreign Language</a></h4>
              </div>
              <div class="cources_info_style3">
                <p class="mb-0">Test of English as a Foreign Language (TOEFL) is an international standardised test
                conducted to assess the level of English fluency of non-native speakers...</p>
              </div>
              <div class="education_block_footer align-items-center p-3">
                <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                  class="fa fa-arrow-right ml-1"></i></a></div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-6">
              <div class="education_block_grid style_2 mb-4">
                <div class="education_block_body">
                  <div class="course-short">PTE</div>
                  <h4 class="bl-title"><a href="exam-detail">Pearson Test of English [PTE]</a></h4>
                </div>
                <div class="cources_info_style3">
                  <p class="mb-0">PTE (Pearson Test of English) is an English language proficiency test conducted by
                  Pearson PCL group in association with Edexcel. Any person whose na...</p>
                </div>
                <div class="education_block_footer align-items-center p-3">
                  <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                    class="fa fa-arrow-right ml-1"></i></a></div>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="education_block_grid style_2 mb-4">
                  <div class="education_block_body">
                    <div class="course-short">GRE</div>
                    <h4 class="bl-title"><a href="exam-detail">Graduate Record Examination</a></h4>
                  </div>
                  <div class="cources_info_style3">
                    <p class="mb-0">Graduate Record Examination (GRE) is an international standardized test required for
                    admission into Graduate schools in the US...</p>
                  </div>
                  <div class="education_block_footer align-items-center p-3">
                    <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                      class="fa fa-arrow-right ml-1"></i></a></div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-6">
                  <div class="education_block_grid style_2 mb-4">
                    <div class="education_block_body">
                      <div class="course-short">GMAT</div>
                      <h4 class="bl-title"><a href="exam-detail">Graduate Management Admission Test</a></h4>
                    </div>
                    <div class="cources_info_style3">
                      <p class="mb-0">Graduate Management Admission Test (GMAT) is conducted by GMAC for admission to nearly
                      5400 management courses in various Business...</p>
                    </div>
                    <div class="education_block_footer align-items-center p-3">
                      <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                        class="fa fa-arrow-right ml-1"></i></a></div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="education_block_grid style_2 mb-4">
                      <div class="education_block_body">
                        <div class="course-short">SAT</div>
                        <h4 class="bl-title"><a href="exam-detail">Scholastic Aptitude Test</a></h4>
                      </div>
                      <div class="cources_info_style3">
                        <p class="mb-0">SAT is an international standardized test required for admission into most of the
                        colleges in the United States. It is also accepted...</p>
                      </div>
                      <div class="education_block_footer align-items-center p-3">
                        <div class="education_block_author"><a href="#" class="card-btn">Click more info <i
                          class="fa fa-arrow-right ml-1"></i></a></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row justify-content-center">
                    <a href="#" class="btn btn-modern float-none">View all Exams<span><i
                      class="ti-arrow-right"></i></span></a>
                    </div>
                  </div>
                </section>

                <section class="new-testi">
                  <div class="container">
                    <div class="row">
                      <div class="col-lg-12 col-sm-12 text-center">
                        <h2>What our <span class="theme-cl">students</span> are saying</h2>
                      </div>
                    </div>

                    <div class="row mt-3 edu_cat_2 cat-3">
                      <div class="col-lg-3 rating-box">
                        <div class="rating _wrk_prc_wrap active">
                          <p>42,150+ reviews</p>
                          <div class="testi-rate">
                            <i class="fa fa-star filled"></i>
                            <i class="fa fa-star filled"></i>
                            <i class="fa fa-star filled"></i>
                            <i class="fa fa-star filled"></i>
                            <i class="fa fa-star filled"></i>
                          </div>
                          <h3>4.9/5</h3>
                          <div class="row justify-content-center"><a href="#" class="btn btn-modern float-none">Get free
                            counselling <span><i class="ti-arrow-right"></i></span></a></div>
                          </div>
                        </div>

                        <div class="col-lg-9 text-center">
                          <div class="reviews_third" id="reviews-slide">

                            <div class="testimonial-wraps">
                              <div class="testimonial-icon">
                                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
                                <h4>Student Name</h4>
                              </div>
                              <div class="facts-detail">
                                <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                                velit nisi.</p>
                                <h5>Student from Delhi</h5>
                              </div>
                            </div>

                            <div class="testimonial-wraps">
                              <div class="testimonial-icon">
                                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
                                <h4>Student Name</h4>
                              </div>
                              <div class="facts-detail">
                                <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                                velit nisi.</p>
                                <h5>Student from Delhi</h5>
                              </div>
                            </div>

                            <div class="testimonial-wraps">
                              <div class="testimonial-icon">
                                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
                                <h4>Student Name</h4>
                              </div>
                              <div class="facts-detail">
                                <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                                velit nisi.</p>
                                <h5>Student from Delhi</h5>
                              </div>
                            </div>

                            <div class="testimonial-wraps">
                              <div class="testimonial-icon">
                                <div class="testimonial-icon-thumb"><span class="quotes"><i class="fas fa-quote-left"></i></span></div>
                                <h4>Student Name</h4>
                              </div>
                              <div class="facts-detail">
                                <p>Faucibus tristique felis potenti ultrices ornare rhoncus semper hac facilisi Rutrum tellus lorem sem
                                velit nisi.</p>
                                <h5>Student from Delhi</h5>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>

                    </div>
                  </section>

<!-- <section class="edu_cat_2 cat-10 pt-40 mt-5 pb-40">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12">
        <div class="prc_wrap">
          <div class="prc_wrap_header">
            <h4 class="property_block_title">Malaysia Nursing Jobs Benefits & Perks</h4>
          </div>
          <div class="prc_wrap-body text-bold">
            <p><span>Competitive Salary : </span>Competitive and market-aligned salaries, often complemented by periodic salary reviews.</p>
            <ul class="lists-3">
              <li>Staff Nurse (Entry-Level): RM 2,500 to RM 3,500 (Monthly Salary)</li>

              <li>Staff Nurse (Mid-Level): RM 3,500 to RM 5,500 (Monthly Salary)</li>

              <li>Senior Staff Nurse or Charge Nurse: RM 5,500 to RM 7,000 (Monthly Salary)</li>

              <li>Nurse Manager or Nursing Supervisor: RM 7,000 to RM 10,000 (Monthly Salary)</li>
            </ul>
            <div class="text-prnt">
              <p><span>Accommodation Assistance : </span>Some employers may provide assistance or accommodation options for nurses, particularly for those relocating from abroad.</p>
              <p><span>Health Insurance : </span>Comprehensive health insurance coverage, including medical, dental, and vision benefits for nurses and, in some cases, their families.</p>
              <p><span>Annual Leave and Holidays : </span>Generous annual leave allowances and public holidays, allowing nurses to maintain a healthy work-life balance.</p>
              <p><span>Professional Development : </span>Opportunities for continuous professional development, including access to training programs, workshops, and conferences to enhance nursing skills.</p>
              <p><span>Retirement Benefits : </span>Contributory retirement savings plans or pension schemes to support nurses in planning for their future.</p>
              <p><span>Bonuses and Incentives : </span>Performance-based bonuses, incentives, or recognition programs to reward nurses for their dedication and exceptional service.</p>
              <p><span>Uniforms and Work Attire : </span>Provision of uniforms, work attire, or stipends to assist with the cost of professional clothing.</p>
              <p><span>Transportation Allowance : </span>Some employers may offer transportation allowances or subsidies to support commuting expenses.</p>
              <p><span>Employee Assistance Programs (EAP) : </span>Access to counseling services, mental health support, and wellness programs to promote the overall well-being of nurses.</p>
              <p><span>Shift Differentials : </span>Additional compensation for nurses working evening, night, or weekend shifts, acknowledging the demands of non-traditional working hours.</p>
              <p><span>Employee Discounts : </span>Discounts on healthcare services, facilities, or partnerships with local businesses to provide additional perks to nursing staff.</p>
              <p><span>Support for Relocation : </span>Assistance with relocation, including visa processing, initial accommodation, and orientation support for nurses moving to Malaysia for work.</p>
            </div>
          </div>
        </div>    
      </div>
    </div>
  </div>
</section> -->

<!-- ============================ Course Detail ================================== -->

<!-- ============================== Start Newsletter ================================== -->
<section class="newsletter theme-bg inverse-theme">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-md-8 col-sm-12">
        <div class="text-center">
          <h2>Join Thousand of Happy Students!</h2>
          <p>Subscribe our newsletter & get latest news and updation!</p>
          <form class="sup-form">
            <input type="email" class="form-control sigmup-me" placeholder="Your Email Address" required="required">
            <input type="submit" class="btn btn-theme" value="Get Started">
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer End -->

<a id="back2Top" class="top-scroll" title="Back to top" href="#"><i class="ti-arrow-up"></i></a>
</div>


<style type="text/css">
  section{
    padding: 40px 0px 40px!important;
  }
  .job-heading h2{
    font-size: 27px;
  }
  .btn.btn-modern {
    float: none;
  }
  .pt-40 {padding-top: 40px;}
  .pb-40 {padding-bottom: 40px;}
  .text-bold p span {
    font-weight: 600;
    color: #000;
  }
  .text-prnt {
    margin: 20px 0px 20px;
  }
  .text-prnt p {
    line-height: normal;
    color: #000;
    font-size: 14px;
  }
  .btn.btn-modern.dark:hover, .btn.btn-modern.dark:focus {
    background: #ffffff;
    color: #da0b4e!important;
}
.img{
  margin: 0px 0px 40px;
}
  select.form-control:not([size]):not([multiple]) {
    height: 50px;
  }
  .demo-btn {text-align: center;
    display: block;}


    .form-heading h5 {
      font-size: 22px;
    }
    .form-heading span{
      color: #da0b4e;
    }
    .img img {width: 100%}
    .form-input input {height: 38px;}
    .form-input select  {height: 40px!important;}
    .booking-form  {box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
     border-radius: 5px;}
     .pra-pl p {padding-left: 24px;}
     .box-style{box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;}
     .heading-padding h2 {
      padding: 10px;
      color: #da0b4e;
      font-size: 28px;
    }
    .open-button {
      background-color: #e4004a;
      color: white;
      padding: 10px 16px;
      border: none;
      cursor: pointer;
      opacity: 1;
      bottom: 23px;
      right: 28px;
      width: 280px;
    }

/* The popup form - hidden by default */
.form-popup {
  display: none;
  bottom: 0;
  right: 15px;
  border: 3px solid #f1f1f1;
  z-index: 9;
  position: fixed;
}

/* Add styles to the form container */
.form-container {
  max-width: 300px;
  padding: 10px;
  background-color: white;
}

/* Full-width input fields */
.form-container input[type=text], .form-container input[type=password] {
  width: 100%;
  padding: 15px;
  border: none;
}

/* When the inputs get focus, do something */
.form-container input[type=text]:focus, .form-container input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}

/* Set a style for the submit/login button */
.form-container .btn {
  background-color: #da0b4e;
  color: white;
  padding: 10px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
 margin-top: 10px;
}
.tab-width {
  width: 100%;
}
/* Add a red background color to the cancel button */
.form-container .cancel {
  background-color: #000;
}

/* Add some hover effects to buttons */
.form-container .btn:hover, .open-button:hover {
  opacity: 1;
}
.new-page-heading h5 {font-size: 25px; text-align: center;}
.new-page-heading span  {color: #da0b4e!important;}
.form-heading h5 {
    font-size: 25px;
}
</style>
<script>
  function openForm() {
    document.getElementById("myForm").style.display = "block";
  }

  function closeForm() {
    document.getElementById("myForm").style.display = "none";
  }
</script>

<!-- All Js -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/select2.min.js"></script>
<script src="assets/js/slick.js"></script>
<script src="assets/js/jquery.counterup.min.js"></script>
<script src="assets/js/counterup.min.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
@endsection
