@php
  use App\Models\ShortlistedProgram;
@endphp
@extends('front.layouts.main')
@push('seo_meta_tag')
  @include('front.layouts.dynamic_page_meta_tag')
@endpush
@section('main-section')
  <!-- Top header-->
  @include('front.university-profile')
  <!-- Breadcrumb -->
  <!-- Menu -->
  @include('front.university-profile-menu')
  <!-- Menu -->
  <!-- Content -->
  <section class="bg-light pt-4 pb-4" style="display:none">
    <div class="container">
      <div class="edu_wraper mb-0">
        <div class="show-more-box-country">
          <div class="text show-more-height">
            <div class="author pt-0">
              <div class="img-div"><img src="{{ url('front/') }}/assets/img/user-3.jpg" alt=""><i
                  class="fa fa-check-circle"></i></div>
              <div class="cont-div"><a href="author.html">Mohd Abdul Rafay</a><span>Updated on - Jan 5, 2023</span></div>
            </div>
            <p>International students from countries like India, China, and Korea contributing to a major part of the
              international population planning to study in Canada. Amongst all the countries, the majority of
              international students in Canada are Indian nationals, followed by Chinese. Indian students in Canada
              secured from 52,645 study permits in 2016 to 115,000 permits in 2021.</p>
            <p><strong>Know:</strong> <a href="#">Why Canada is preferred over USA?</a></p>
            <p>Over the past decade, foreign students have been flocking to study in Canada, especially from Asian
              countries like India and China. Currently, the number of students holding <a href="#">Canada student
                visa</a> is around 650,000. As per IRCC reports, the number of applications to study in Canada in until
              August 2021 is over 730,000, which is more than the enrollment in the entire 2020. In 2020, the number of
              applications to study in Canada decreased to 530,540 as compared to 638,960 in 2019.</p>
            <h5 class="mt-4 mb-0">Study in Canada: Top Colleges for Indian Students</h5>
            <p>Some of the leading universities offering admission to the international students are as follows.</p>
            <div class="table-responsive b-all">
              <table class="style_table table table-striped mb-0">
                <tbody>
                  <tr class="bg-primary text-white">
                    <th>Top Colleges</th>
                    <th>Avg. Annual Fees in INR</th>
                  </tr>
                  <tr>
                    <td><a href="">University of Toronto</a>&nbsp;</td>
                    <td>34.55 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of British Columbia</a></td>
                    <td>27.89 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">McGill University</a></td>
                    <td>9.96 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">McMasters University</a></td>
                    <td>17.81 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Montreal</a></td>
                    <td>14.38 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Alberta</a></td>
                    <td>14.67 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Ottawa</a></td>
                    <td>29.85 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Calgary</a></td>
                    <td>10.08 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Waterloo</a></td>
                    <td>20.86 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">Western University</a></td>
                    <td>18.04 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">Queen’s University</a></td>
                    <td>12.04 lakhs</td>
                  </tr>
                  <tr>
                    <td>Calgary University</td>
                    <td>12.09 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Ottawa</a></td>
                    <td>13.14 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">Dalhousie University</a></td>
                    <td>11.40 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">Simon Fraser University</a></td>
                    <td>16.01 lakhs</td>
                  </tr>
                  <tr>
                    <td><a href="">University of Victoria</a></td>
                    <td>13.58 lakhs</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <h5 class="mt-4">Requirements</h5>
            <p>Apart from offering education excellence through top universities in Canada, the reasons driving
              international student’s desire to study in Canada are manifold. Some of these are discussed in details as:
            </p>
            <ul class="lists-3 mb-3">
              <li>Easy visa policy: Canada welcomes the international student population with open arms. The
                immigration-friendly policies and multi-cultural cities make it easier for students to live abroad.</li>
              <li>Cost-effective quality education: Considered a better study location as compared to the USA, Canada
                ensures that its students receive a quality education at affordable prices. The cost of studying in Canada
                is relatively lower and the scholarship opportunities available are relatively more.</li>
              <li>Plenty of similar job opportunities for natives and immigrants: The job sector in Canada offers both
                natives and immigrants with plenty of options.</li>
              <li>Declining international acceptance rates in the US: The acceptance rate of US F1 visa has seen a decline
                which opens doors for Canada as the next popular study destination.</li>
              <li>Canada’s International Education Strategy (2019-2024) is aiming to promote global ties and diversify the
                education sector.</li>
            </ul>
          </div>
          <div class="show-more">(Show More)</div>
        </div>
      </div>
    </div>
  </section>

  <br>
  <section class="bg-light pt-4 pb-4">
    <div class="container">
      <div class="row">
        <!-- Desktop Filter -->
        <div class="col-lg-3 col-md-3 col-sm-12">
          <form class="form-inline addons hide-23 mb-2">
            <input class="form-control img-fluid" type="search" placeholder="Search Courses" aria-label="Search">
            <button class="btn my-2 my-sm-0" type="submit"><i class="ti-search"></i></button>
          </form>
          <div id="accordionExample" class="accordion shadow circullum hide-23 full-width">
            <div class="card mb-2">
              <div id="headingOne" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"
                    class="d-block position-relative text-dark collapsible-link py-2">Study Level</a></h6>
              </div>
              <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      @foreach ($levels as $row)
                        <li>
                          <input id="level{{ $row->getLevel->id }}" class="checkbox-custom" name="institute_type"
                            type="checkbox"
                            onclick="{{ session()->get('UCF_level') == $row->getLevel->id
                                ? 'removeFilter(`UCF_level`)'
                                : 'ApplyLevelFilter(`' . $row->getLevel->id . '`)' }}"
                            {{ session()->get('UCF_level') == $row->getLevel->id ? 'checked' : '' }}>
                          <label for="level{{ $row->getLevel->id }}"
                            class="checkbox-custom-label">{{ $row->getLevel->level }}</label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingTwo" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo"
                    class="d-block position-relative text-dark collapsible-link py-2">Course Category</a></h6>
              </div>
              <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample" class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      @foreach ($categories as $row)
                        <li>
                          <input id="category{{ $row->getCategory->id }}" class="checkbox-custom" name="institute_type"
                            type="checkbox"
                            onclick="{{ session()->get('UCF_course_category') == $row->getCategory->id ? 'removeFilter(`UCF_course_category`)' : 'ApplyCategoryFilter(`.$row->getCategory->id.`)' }}"
                            {{ session()->get('UCF_course_category') == $row->getCategory->id ? 'checked' : '' }}>
                          <label for="category{{ $row->getCategory->id }}"
                            class="checkbox-custom-label">{{ $row->getCategory->category_name }}</label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingThree" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree"
                    class="d-block position-relative text-dark collapsible-link py-2">Stream</a></h6>
              </div>
              <div id="collapseThree" aria-labelledby="headingThree" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      @foreach ($specializations as $row)
                        <li>
                          <input id="spc{{ $row->getSpecialization->id }}" class="checkbox-custom"
                            name="institute_type" type="checkbox" onclick="<?php echo session()->get('UCF_specialization') == $row->getSpecialization->id
                                ? "
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        removeFilter('UCF_specialization')"
                                : "ApplySpecializationFilter('" . $row->getSpecialization->id . "')";
                            ?>"
                            {{ session()->get('UCF_specialization') == $row->getSpecialization->id ? 'checked' : '' }}>
                          <label for="spc{{ $row->getSpecialization->id }}"
                            class="checkbox-custom-label">{{ $row->getSpecialization->specialization_name }}</label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2" style="display:none">
              <div id="headingFour" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour"
                    class="d-block position-relative text-dark collapsible-link py-2">Intakes</a></h6>
              </div>
              <div id="collapseFour" aria-labelledby="headingFour" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      <li>
                        <input id="23" class="checkbox-custom" name="23" type="checkbox">
                        <label for="23" class="checkbox-custom-label">January</label>
                      </li>
                      <li>
                        <input id="24" class="checkbox-custom" name="24" type="checkbox">
                        <label for="24" class="checkbox-custom-label">Feburary</label>
                      </li>
                      <li>
                        <input id="25" class="checkbox-custom" name="25" type="checkbox">
                        <label for="25" class="checkbox-custom-label">March</label>
                      </li>
                      <li>
                        <input id="26" class="checkbox-custom" name="26" type="checkbox">
                        <label for="26" class="checkbox-custom-label">April</label>
                      </li>
                      <li>
                        <input id="27" class="checkbox-custom" name="27" type="checkbox">
                        <label for="27" class="checkbox-custom-label">May</label>
                      </li>
                      <li>
                        <input id="28" class="checkbox-custom" name="28" type="checkbox">
                        <label for="28" class="checkbox-custom-label">June</label>
                      </li>
                      <li>
                        <input id="29" class="checkbox-custom" name="29" type="checkbox">
                        <label for="29" class="checkbox-custom-label">July</label>
                      </li>
                      <li>
                        <input id="30" class="checkbox-custom" name="30" type="checkbox">
                        <label for="30" class="checkbox-custom-label">August</label>
                      </li>
                      <li>
                        <input id="31" class="checkbox-custom" name="31" type="checkbox">
                        <label for="31" class="checkbox-custom-label">September</label>
                      </li>
                      <li>
                        <input id="32" class="checkbox-custom" name="32" type="checkbox">
                        <label for="32" class="checkbox-custom-label">October</label>
                      </li>
                      <li>
                        <input id="33" class="checkbox-custom" name="33" type="checkbox">
                        <label for="33" class="checkbox-custom-label">November</label>
                      </li>
                      <li>
                        <input id="34" class="checkbox-custom" name="34" type="checkbox">
                        <label for="34" class="checkbox-custom-label">December</label>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingFive" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive"
                    class="d-block position-relative text-dark collapsible-link py-2">Study Mode</a></h6>
              </div>
              <div id="collapseFive" aria-labelledby="headingFive" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      @foreach ($study_modes as $row)
                        <li>
                          <input id="sm{{ $row->id }}" class="checkbox-custom" name="institute_type"
                            type="checkbox" onclick="<?php echo session()->get('UCF_study_mode') == $row->study_mode
                                ? "
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        removeFilter('UCF_study_mode')"
                                : "ApplyFilter('UCF_study_mode','" . $row->study_mode . "')"; ?>"
                            {{ session()->get('UCF_study_mode') == $row->study_mode ? 'checked' : '' }}>
                          <label for="sm{{ $row->id }}"
                            class="checkbox-custom-label">{{ $row->study_mode }}</label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Desktop Filter -->

        <div class="col-lg-9 col-md-12 col-12">
          <div class="dn db-991 mt30 mb0 show-23 mb-3">
            <div id="main2"><a href="javascript:void(0)" class="btn btn-theme filter_open" onClick="openNav()"
                id="open2">Show Filter<span class="ml-2"><i class="ti-arrow-right"></i></span></a></div>
          </div>
          <!-- all universities -->
          <div class="filter-block">
            <h4 class="mb-0"><span class="theme-cl">{{ $total }}</span> Programme offered by <span
                class="theme-cl">{{ $university->name }}</span></h4>
            <div class="portal-filter">
              <div class="heading">Filters Applied</div>
              <ul>
                @if (session()->has('UCF_level'))
                  <li><a onclick="removeFilter('UCF_level')" href="javascript:void(0)">{{ $filter_level->level }}<span
                        class="cross">×</span></a></li>
                @endif
                @if (session()->has('UCF_course_category'))
                  <li><a onclick="removeFilter('UCF_course_category')"
                      href="javascript:void(0)">{{ $filter_category->category_name }}<span class="cross">×</span></a>
                  </li>
                @endif
                @if (session()->has('UCF_specialization'))
                  <li><a onclick="removeFilter('UCF_specialization')"
                      href="javascript:void(0)">{{ $filter_specialization->specialization_name }}<span
                        class="cross">×</span></a></li>
                @endif
                @if (session()->has('UCF_study_mode'))
                  <li><a onclick="removeFilter('UCF_study_mode')"
                      href="javascript:void(0)">{{ session()->get('UCF_study_mode') }}<span class="cross">×</span></a>
                  </li>
                @endif
              </ul>
              @if (session()->has('UCF_level') ||
                      session()->has('UCF_course_category') ||
                      session()->has('UCF_specialization') ||
                      session()->has('UCF_study_mode'))
                <a onclick="removeAllFilter()" href="javascript:void(0)" class="clearAll">Clear All</a>
              @endif
            </div>

            <h4 class="mt-3 mb-2">Showing courses based on your selection</h4>

          </div>

          <div class="dashboard_container">
            <div class="dashboard_container_body">

              @foreach ($rows as $row)
                @php
                  $study_modes = $row->study_mode != null ? json_decode($row->study_mode) : '';
                  $study_modes = $study_modes != null ? implode(', ', $study_modes) : '';
                  $exams = $row->exam_accepted != null ? json_decode($row->exam_accepted) : '';
                  $exams = $exams != null ? implode(', ', $exams) : '';
                  if (session()->has('studentLoggedIn')) {
                      $where = ['program_id' => $row->id, 'student_id' => session()->get('student_id')];
                      $check = ShortlistedProgram::where($where)->count();
                  }
                @endphp

                <!-- Single University -->
                <div class="dashboard_single_course pl-4 pr-4">
                  <div class="dashboard_single_course_caption pl-0 mt-0">

                    <div class="dashboard_single_course_head">
                      <div class="dashboard_single_course_head_flex">
                        <h4 class="dashboard_course_title"><a
                            href="{{ url($university->slug . '/course/' . $row->program_slug) }}">{{ $row->program_name }}</a>

                          @if (session()->has('studentLoggedIn'))
                            <div id="shortlisted_mark{{ $row->id }}"
                              class="woo_buttons float-right {{ $check > 0 ? '' : 'hide-this' }}">
                              <a href="javascript:void(0)" class="btn woo_btn_light" data-toggle="tooltip"
                                data-placement="top" title="Shortlisted">
                                <i style="background-color: red" class="ti-heart"></i>
                              </a>
                            </div>

                            <div id="add_to_shortlist_mark{{ $row->id }}"
                              class="woo_buttons float-right {{ $check > 0 ? 'hide-this' : '' }}">
                              <a href="javascript:void(0)" onclick="shortlistProgram('{{ $row->id }}')"
                                class="btn woo_btn_light" data-toggle="tooltip" data-placement="top"
                                title="Add To Shortlist">
                                <i class="ti-heart"></i>
                              </a>
                            </div>
                          @endif

                        </h4>
                      </div>
                    </div>

                    <div class="row align-items-center">
                      <div class="col-md-12">
                        <div class="row">
                          <div class="col-md-3 col-6 mt-1 mb-1"><span class="theme-cl">Study
                              Mode:</span><br>{{ $study_modes }}</div>
                          <div class="col-md-3 col-6 mt-1 mb-1"><span
                              class="theme-cl">Duration:</span><br>{{ $row->duration }}</div>
                          <div class="col-md-3 col-6 mt-1 mb-1"><span class="theme-cl">Deadline:</span><br>21 Month
                          </div>
                          <div class="col-md-3 col-6 mt-1 mb-1"><span class="theme-cl">
                              Exams Accepted:</span><br><strong>{{ $exams }}</strong>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-12 mt-1"><span class="theme-cl">Intakes:</span><br> May, June, July, August,
                        September, October, November, December</div>
                    </div>

                    <div class="row mt-3 align-items-center">
                      <div class="col-md-12">
                        <a href="{{ url($university->slug . '/course/' . $row->program_slug) }}"
                          class="card-btn2">Apply
                          Now</a>
                        <a href="{{ url($university->slug . '/course/' . $row->program_slug) }}"
                          class="btn btn-modern2">Compare<span><i class="ti-reload"></i></span></a>
                      </div>
                    </div>

                  </div>
                </div>
              @endforeach
              {!! $rows->links('pagination::bootstrap-4') !!}
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- Content -->
  <!-- Mobile Filter -->
  <div id="filter-sidebar" class="filter-sidebar">
    <div class="filt-head">
      <h4 class="filt-first">Filter</h4>
      <a href="javascript:void(0)" class="closebtn" onClick="closeNav()">Close <i class="ti-close ml-1"></i></a>
    </div>
    <div class="show-hide-sidebar">
      <div class="sidebar-widgets">
        <!-- Search Form -->
        <form class="form-inline addons mb-3">
          <input class="form-control" type="search" placeholder="Search Courses" aria-label="Search">
          <button class="btn my-2 my-sm-0" type="submit"><i class="ti-search"></i></button>
          <div id="accordionExample" class="accordion shadow circullum full-width">
            <div class="card mb-2">
              <div id="headingFive2" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseFive2" aria-expanded="true" aria-controls="collapseFive2"
                    class="d-block position-relative text-dark collapsible-link py-2">Study Level</a></h6>
              </div>
              <div id="collapseFive2" aria-labelledby="headingFive2" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      <li>
                        <input id="1" class="checkbox-custom" name="1" type="checkbox">
                        <label for="1" class="checkbox-custom-label">Certificate</label>
                      </li>
                      <li>
                        <input id="2" class="checkbox-custom" name="2" type="checkbox">
                        <label for="2" class="checkbox-custom-label">Pre University</label>
                      </li>
                      <li>
                        <input id="3" class="checkbox-custom" name="3" type="checkbox">
                        <label for="3" class="checkbox-custom-label">Diploma</label>
                      </li>
                      <li>
                        <input id="4" class="checkbox-custom" name="4" type="checkbox">
                        <label for="4" class="checkbox-custom-label">Under Graduate</label>
                      </li>
                      <li>
                        <input id="5" class="checkbox-custom" name="5" type="checkbox">
                        <label for="5" class="checkbox-custom-label">Post Graduate</label>
                      </li>
                      <li>
                        <input id="6" class="checkbox-custom" name="5" type="checkbox">
                        <label for="6" class="checkbox-custom-label">P.hd</label>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingSix" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseSix" aria-expanded="true" aria-controls="collapseSix"
                    class="d-block position-relative text-dark collapsible-link py-2">Course Category</a></h6>
              </div>
              <div id="collapseSix" aria-labelledby="headingSix" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      <li>
                        <input id="7" class="checkbox-custom" name="7" type="checkbox">
                        <label for="7" class="checkbox-custom-label">Applied and Pure Sciences</label>
                      </li>
                      <li>
                        <input id="8" class="checkbox-custom" name="8" type="checkbox">
                        <label for="8" class="checkbox-custom-label">Business and Management</label>
                      </li>
                      <li>
                        <input id="9" class="checkbox-custom" name="9" type="checkbox">
                        <label for="9" class="checkbox-custom-label">Certificate</label>
                      </li>
                      <li>
                        <input id="10" class="checkbox-custom" name="10" type="checkbox">
                        <label for="10" class="checkbox-custom-label">Engineering</label>
                      </li>
                      <li>
                        <input id="11" class="checkbox-custom" name="11" type="checkbox">
                        <label for="11" class="checkbox-custom-label">Foundation</label>
                      </li>
                      <li>
                        <input id="12" class="checkbox-custom" name="12" type="checkbox">
                        <label for="12" class="checkbox-custom-label">Health and Medicine</label>
                      </li>
                      <li>
                        <input id="13" class="checkbox-custom" name="13" type="checkbox">
                        <label for="13" class="checkbox-custom-label">MBA</label>
                      </li>
                      <li>
                        <input id="14" class="checkbox-custom" name="14" type="checkbox">
                        <label for="14" class="checkbox-custom-label">NEWFOUNDLAND & LABRADOR- [3]</label>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingSeven" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseSeven" aria-expanded="true" aria-controls="collapseSeven"
                    class="d-block position-relative text-dark collapsible-link py-2">Stream</a></h6>
              </div>
              <div id="collapseSeven" aria-labelledby="headingSeven" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      <li>
                        <input id="15" class="checkbox-custom" name="15" type="checkbox">
                        <label for="15" class="checkbox-custom-label">Accounting & Finance</label>
                      </li>
                      <li>
                        <input id="16" class="checkbox-custom" name="16" type="checkbox">
                        <label for="16" class="checkbox-custom-label">Anatomy</label>
                      </li>
                      <li>
                        <input id="17" class="checkbox-custom" name="17" type="checkbox">
                        <label for="17" class="checkbox-custom-label">Biochemistry</label>
                      </li>
                      <li>
                        <input id="18" class="checkbox-custom" name="18" type="checkbox">
                        <label for="18" class="checkbox-custom-label">Bioinformatics</label>
                      </li>
                      <li>
                        <input id="19" class="checkbox-custom" name="19" type="checkbox">
                        <label for="19" class="checkbox-custom-label">Biomedical Sciences</label>
                      </li>
                      <li>
                        <input id="20" class="checkbox-custom" name="20" type="checkbox">
                        <label for="20" class="checkbox-custom-label">Biotechnology</label>
                      </li>
                      <li>
                        <input id="21" class="checkbox-custom" name="21" type="checkbox">
                        <label for="21" class="checkbox-custom-label">Business</label>
                      </li>
                      <li>
                        <input id="22" class="checkbox-custom" name="22" type="checkbox">
                        <label for="22" class="checkbox-custom-label">Dentistry</label>
                      </li>
                      <li>
                        <input id="23" class="checkbox-custom" name="23" type="checkbox">
                        <label for="23" class="checkbox-custom-label">Electrical & E. Engineering</label>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingEight" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseEight" aria-expanded="true" aria-controls="collapseEight"
                    class="d-block position-relative text-dark collapsible-link py-2">Intakes</a></h6>
              </div>
              <div id="collapseEight" aria-labelledby="headingEight" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      <li>
                        <input id="23" class="checkbox-custom" name="23" type="checkbox">
                        <label for="23" class="checkbox-custom-label">January</label>
                      </li>
                      <li>
                        <input id="24" class="checkbox-custom" name="24" type="checkbox">
                        <label for="24" class="checkbox-custom-label">Feburary</label>
                      </li>
                      <li>
                        <input id="25" class="checkbox-custom" name="25" type="checkbox">
                        <label for="25" class="checkbox-custom-label">March</label>
                      </li>
                      <li>
                        <input id="26" class="checkbox-custom" name="26" type="checkbox">
                        <label for="26" class="checkbox-custom-label">April</label>
                      </li>
                      <li>
                        <input id="27" class="checkbox-custom" name="27" type="checkbox">
                        <label for="27" class="checkbox-custom-label">May</label>
                      </li>
                      <li>
                        <input id="28" class="checkbox-custom" name="28" type="checkbox">
                        <label for="28" class="checkbox-custom-label">June</label>
                      </li>
                      <li>
                        <input id="29" class="checkbox-custom" name="29" type="checkbox">
                        <label for="29" class="checkbox-custom-label">July</label>
                      </li>
                      <li>
                        <input id="30" class="checkbox-custom" name="30" type="checkbox">
                        <label for="30" class="checkbox-custom-label">August</label>
                      </li>
                      <li>
                        <input id="31" class="checkbox-custom" name="31" type="checkbox">
                        <label for="31" class="checkbox-custom-label">September</label>
                      </li>
                      <li>
                        <input id="32" class="checkbox-custom" name="32" type="checkbox">
                        <label for="32" class="checkbox-custom-label">October</label>
                      </li>
                      <li>
                        <input id="33" class="checkbox-custom" name="33" type="checkbox">
                        <label for="33" class="checkbox-custom-label">November</label>
                      </li>
                      <li>
                        <input id="34" class="checkbox-custom" name="34" type="checkbox">
                        <label for="34" class="checkbox-custom-label">December</label>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-2">
              <div id="headingNine" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
                <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse"
                    data-target="#collapseNine" aria-expanded="true" aria-controls="collapseNine"
                    class="d-block position-relative text-dark collapsible-link py-2">Study Mode</a></h6>
              </div>
              <div id="collapseNine" aria-labelledby="headingNine" data-parent="#accordionExample"
                class="collapse show">
                <div class="scrlbar">
                  <div class="card-body pl-4 pr-4 pb-2">
                    <ul class="no-ul-list mb-3">
                      <li>
                        <input id="35" class="checkbox-custom" name="35" type="checkbox">
                        <label for="35" class="checkbox-custom-label">Full Time</label>
                      </li>
                      <li>
                        <input id="36" class="checkbox-custom" name="36" type="checkbox">
                        <label for="36" class="checkbox-custom-label">Part Time</label>
                      </li>
                      <li>
                        <input id="36" class="checkbox-custom" name="36" type="checkbox">
                        <label for="36" class="checkbox-custom-label">By Research Work</label>
                      </li>
                      <li>
                        <input id="37" class="checkbox-custom" name="37" type="checkbox">
                        <label for="37" class="checkbox-custom-label">By Course Work</label>
                      </li>
                      <li>
                        <input id="38" class="checkbox-custom" name="38" type="checkbox">
                        <label for="38" class="checkbox-custom-label">Mix Mode</label>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <a class="btn btn-theme-2 full-width mb-2 text-white">Filter Result</a>
        </form>
      </div>
    </div>
  </div>
  <!-- Show more -->
  <script>
    $(".show-more").click(function() {
      if ($(".text").hasClass("show-more-height")) {
        $(this).text("(Show Less)");
      } else {
        $(this).text("(Show More)");
      }
      $(".text").toggleClass("show-more-height");
    });
  </script>
  <script>
    function openNav() {
      document.getElementById("filter-sidebar").style.width = "320px";
    }

    function closeNav() {
      document.getElementById("filter-sidebar").style.width = "0";
    }
  </script>
  <script>
    function ApplyLevelFilter(val) {
      //alert(val);
      $.ajax({
        url: "{{ url('university-course-list/level') }}",
        method: "GET",
        data: {
          level_id: val
        },
        success: function(result) {
          //alert(result);
          window.open("{{ url($university->slug . '/') }}" + "/" + result, '_SELF');
        }
      })
    }

    function ApplyCategoryFilter(val) {
      //alert(val);
      $.ajax({
        url: "{{ url('university-course-list/category') }}",
        method: "GET",
        data: {
          course_category_id: val
        },
        success: function(result) {
          //alert(result);
          window.open("{{ url($university->slug . '/') }}" + "/" + result, '_SELF');
        }
      })
    }

    function ApplySpecializationFilter(val) {
      //alert(val);
      $.ajax({
        url: "{{ url('university-course-list/specialization') }}",
        method: "GET",
        data: {
          specialization_id: val
        },
        success: function(result) {
          //alert(result);
          window.open("{{ url($university->slug . '/') }}" + "/" + result, '_SELF');
        }
      })
    }

    function ApplyFilter(col, val) {
      //alert(`${col} , ${val}`);
      $.ajax({
        url: "{{ url('university-course-list/apply-filter') }}",
        method: "GET",
        data: {
          col: col,
          val: val,
        },
        success: function(result) {
          //alert(result);
          //window.open("{{ url($university->slug . '/') }}"+ "/courses", '_SELF');
          location.reload(true);
        }
      })
    }


    function removeFilter(a) {
      //alert(a);
      if (a != "") {
        $.ajax({
          url: "{{ url('university-course-list/remove-filter') }}",
          method: "GET",
          data: {
            value: a
          },
          success: function(b) {
            window.open("{{ url($university->slug . '/courses/') }}", '_SELF');
          }
        })
      }
    }

    function removeAllFilter() {
      $.ajax({
        url: "{{ url('university-course-list/remove-all-filter') }}",
        method: "GET",
        success: function(b) {
          window.open("{{ url($university->slug . '/courses/') }}", '_SELF');
        }
      })
    }

    function applyProgram(program_id, btn_id) {
      //alert(id);
      return new Promise(function(resolve, reject) {
        $("#" + btn_id).text('Applying...');
        $.ajax({
          url: "{{ url('/student/apply-program') }}",
          method: "GET",
          data: {
            program_id: program_id,
          },
          success: function(data) {
            //alert(data);
            $("#" + btn_id).attr('class', 'btn btn-success');
            $("#" + btn_id).text('Applied');
          }
        }).fail(err => {
          $("#" + btn_id).attr('class', 'btn btn-danger');
          $("#" + btn_id).text('Failed');
        });
      });
    }

    function shortlistProgram(program_id) {
      //alert(id);
      return new Promise(function(resolve, reject) {
        //$("#" + btn_id).text('Applying...');
        $.ajax({
          url: "{{ url('/student/shortlist-program') }}",
          method: "GET",
          data: {
            program_id: program_id,
          },
          success: function(data) {
            //alert(data);
            $("#shortlisted_mark" + program_id).show();
            $("#add_to_shortlist_mark" + program_id).hide();
          }
        }).fail(err => {
          // $("#" + btn_id).attr('class', 'btn btn-danger');
          // $("#" + btn_id).text('Failed');
        });
      });
    }
  </script>
@endsection
