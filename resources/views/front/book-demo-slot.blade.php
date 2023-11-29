@extends('front.layouts.main')
@push('seo_meta_tag')
  @include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
  <section class="p-0">
    <div class="log-space">
      <div>
        <div class="row no-gutters position-relative log_rads">
          <div class="d-none d-md-block col-lg-6 col-md-5 bg-cover"
            style="background:#1f2431 url({{ url('front') }}/assets/img/log.png)no-repeat;">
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
                      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.</p>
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
            <div class="log_wraps booking">
              <div class="row  align-items-center">

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Select date</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-calendar"></span></div>
                      <input name="date" type="date" class="form-control b-0 pl-0" placeholder="Select a date"
                        value="" required="">
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Select time</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-timer"></span></div>
                      <input name="time" type="time" class="form-control b-0 pl-0" placeholder="Select a slot"
                        value="" required="">
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>First name</label>
                    <div class="input-group">
                      <input name="text" type="text" class="form-control b-0"
                        placeholder="Your first name type here" value="" required="">
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Last name</label>
                    <div class="input-group">
                      <input name="text" type="text" class="form-control b-0" placeholder="Your last name type here"
                        value="" required="">
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group mb-0">
                    <label>Courses you’re interested in</label>
                    <div class="input-group">
                      <div class="input-icon"><span class="ti-search"></span></div>
                      <select name="experience" class="form-control b-0 pl-0 bg-white" style="color:#647b9c; height:48px">
                        <option value="">Select your course</option>
                        <option value="">Course Name 1</option>
                        <option value="">Course Name 1</option>
                        <option value="">Course Name 1</option>
                        <option value="">Course Name 1</option>
                        <option value="">Course Name 1</option>
                      </select>
                    </div>
                  </div>
                  <div class="mini">You can choose up to 2 courses<br>
                    <div class="course-btns">
                      <a href="javascript:void(0)" class="course-btn">Data Science and Business Intelligence <span
                          class="cross">×</span></a>
                      <a href="javascript:void(0)" class="course-btn">Data Science and Business Intelligence <span
                          class="cross">×</span></a>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Where are you in your study abroad journey?</label>
                    <div class="input-group">
                      <select name="experience" class="form-control b-0 bg-white" style="color:#647b9c; height:48px">
                        <option value="">Select stage</option>
                        <option value="">Just starting, research phase</option>
                        <option value="">Shortlisting colleges, planning tests</option>
                        <option value="">Tests done, finalising shortlist</option>
                        <option value="">Applied to a few colleges</option>
                        <option value="">Applications done, awaiting admit</option>
                        <option value="">Admits Received</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group"><button class="slot-btn">Finish Booking</button></div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
