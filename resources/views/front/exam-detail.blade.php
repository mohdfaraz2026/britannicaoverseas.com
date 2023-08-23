@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.dynamic_page_meta_tag')
@endpush
@section('main-section')
<!-- Breadcrumb -->
<!-- Breadcrumb -->
<div class="image-cover ed_detail_head lg" style="background:url(assets/img/ub.jpg);" data-overlay="8">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12 col-md-12">
        <div class="ed_detail_wrap light">
          <ul class="cources_facts_list">
            <li class="facts-1"><a href="index.html">Home</a></li>
            <li class="facts-1"><a href="exams.html">Exams</a></li>
            <li class="facts-1"><a href="#">Exams Detail Page</a></li>
          </ul>
          <div class="ed_header_caption mb-0">
            <h1 class="ed_title mb-0">Exams Detail Page</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->

<!-- Content -->
<section class="bg-light pt-5 pb-5">
  <div class="container">
    <div class="row">

      <div class="col-lg-8 col-md-8">

        <div class="new-exam-page">

          <div class="new-exam-links arrow_middle">
            <div class="item singles_item"><a href="#">PTE Exam <i class="fa fa-angle-down"></i></a>
              <ul>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
              </ul>
            </div>
            <div class="item singles_item"><a href="#">PTE Results & Score <i class="fa fa-angle-down"></i></a>
              <ul>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
              </ul>
            </div>
            <div class="item singles_item"><a href="#">PTE Exam Dates <i class="fa fa-angle-down"></i></a>
              <ul>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
                <li><a href="#">Dropdown menu here</a></li>
              </ul>
            </div>
            <div class="item singles_item"><a href="#">PTE Syllabus</a></div>
            <div class="item singles_item"><a href="#">PTE Exam Eligibility</a></div>
            <div class="item singles_item"><a href="#">PTE Exam Pattern</a></div>
            <div class="item singles_item"><a href="#">Test Centers</a></div>
            <div class="item singles_item"><a href="#">PTE Exam Fee</a></div>
            <div class="item singles_item"><a href="#">PTE Exam Pattern</a></div>
          </div>

          <div class="sec-heading">
            <h2>A Complete Overview of PTE Exam</h2>
          </div>

          <div class="row align-items-center mb-3">
            <div class="col-8">
              <div class="new-author">
                <div class="img-div">
                  <img src="{{ url('front/') }}/assets/img/user-3.jpg" alt="Britannica Team"><i
                    class="fa fa-check-circle"></i>
                </div>
                <div class="cont-div">
                  <a href="#">Britannica Team </a><span> Updated on - Aug 11, 2023</span>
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

          <img src="{{ url('front/') }}/assets/img/pte-exam.webp">

          <a href="#" class="big-center-btn">PTE Exam Pattern Guide</a>

          <div class="edu_wraper">

            <p><a href="#">PTE</a> (Pearson Test of English) is a standardized English language test that assesses
              the English language proficiency of non-native English speakers. The PTE exam scores simplify work,
              study, or visa applications and are accepted by governments and universities worldwide.</p>

            <p>The goal of the PTE results is to prove whether a student is proficient enough to attend college or
              migrate to an English-speaking country.</p>

            <p>There are no <a href="#">PTE exam eligibility criteria</a> in terms of age or academic qualification.
              It can be taken by any non-native English speaker irrespective of age or educational qualification.
              Applicants aged below 16 years need to submit a parental consent form at the time of registration. The
              consent form can be downloaded from the official website of the PTE Academic. There is also no limit
              on the number of times an applicant can take the PTE. However, candidates must take the exam with a
              gap of five days.</p>

            <div id="accordionExample" class="accordion circullum">
              <div class="card mt-4 mb-4 shadow-0">
                <div id="headingOne" class="card-header border-0 pl-4 pr-4 bg-light">
                  <h3 class="mb-0"><a href="#" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false"
                      aria-controls="collapseOne" class="d-block position-relative text-dark collapsible-link ">Table of
                      Content</a></h3>
                </div>
                <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse">
                  <div class="card-body pl-4 pr-4 bg-light">

                    <div class="table-of-content">
                      <ul>
                        <li><a href="#Importance-of-PTE-Examination">Importance of PTE Examination</a></li>
                        <li><a href="#Types-of-PTE-Exam">Types of PTE Exam</a>
                          <ul>
                            <li><a href="#PTE-Academic-Test">PTE Academic Test</a></li>
                            <li><a href="#PTE-General-Test">PTE General Test</a></li>
                            <li><a href="#PTE-Young-Learners">PTE Young Learners</a></li>
                          </ul>
                        </li>
                        <li><a href="#Experts-Guides-for-PTE-Exam-Preparation">Expert's Guides for PTE Exam
                            Preparation</a></li>
                        <li><a href="#PTE-Exam-Eligibility-Criteria">PTE Exam Eligibility Criteria</a></li>
                        <li><a href="#How-to-Register-for-the-PTE-Examination?">How to Register for the PTE
                            Examination?</a></li>
                        <li><a href="#What-is-the-PTE-Examination-Fee?">What is the PTE Examination Fee?</a></li>
                        <li><a href="#PTE-Academic-Exam-Key-Highlights">PTE Academic Exam: Key Highlights</a>
                          <ul>
                            <li><a href="#PTE-Academic-UKVI">PTE Academic UKVI</a></li>
                          </ul>
                        </li>
                        <li><a href="#PTE-Important-Dates-2023">PTE Important Dates 2023</a></li>
                        <li><a href="#PTE-Exam-Format-and-Syllabus">PTE Exam Format and Syllabus</a>
                          <ul>
                            <li><a href="#Speaking-and-Writing-Section-Format-and-Syllabus">Speaking and Writing
                                Section: Format and Syllabus</a></li>
                            <li><a href="#PTE-Reading-Section-Format-and-Syllabus">PTE Reading Section: Format and
                                Syllabus</a></li>
                            <li><a href="#PTE-Listening-Syllabus-and-Format">PTE Listening: Syllabus and Format</a>
                            </li>
                          </ul>
                        </li>
                        <li><a href="#PTE-Examination-Band-Score">PTE Examination Band Score</a></li>
                        <li><a href="#How-to-Get-the-Results-of-the-PTE-Examination?">How to Get the Results of the
                            PTE Examination?</a></li>
                        <li><a href="#PTE-Important-Examination-Tips">PTE Important Examination Tips</a></li>
                        <li><a href="#Frequently-Asked-Questions">Frequently Asked Questions</a></li>
                        <li><a href="#Popular-Study-Abroad-Destinations">Popular Study Abroad Destinations</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <p>PTE is accepted by countries like Australia, Canada, Germany, Russia, Ireland, New Zealand, the USA,
              and the UK. The governments of these countries rely on PTE scores as general eligibility for visa and
              immigration services to non-native English speakers. Over 3,000 universities worldwide grant admission
              to students based on their PTE scores.</p>

            <p>The examination is taken on a computer in a secure test center environment. PTE Academic measures
              your English speaking, listening, reading, and writing skills in a single test. It is the only
              computerized test where all the writing, speaking, reading, and listening sections are tested within
              two hours. Unlike IELTS or TOEFL, PTE applicants don’t need to appear for the face-to-face interview
              for the speaking section.</p>

            <p>Applicants can check their results within 48 hours of taking the examination by visiting the official
              website. Applicants preparing for the test should know everything about the examination to prepare
              better.</p>

            <div class="new-article">
              Read More about <a href="#">PTE Exam Accepted Countries</a> | <a href="#">PTE Exam for Australia</a> |
              <a href="#">PTE Accepted Universities in UK</a> | <a href="#">PTE accepted universities in Canada</a>
              | <a href="#">PTE accepted universities in USA</a>
            </div>

            <div id="Importance-of-PTE-Examination">
              <h2>Importance of PTE Examination</h2>
              <p>A good PTE score is required to be eligible for immigration, study, and work in an English-speaking
                country. Language skills are important to survive, communicate, learn and get comfortable in an
                English-speaking environment.</p>

              <p><strong>PTE test scores are accepted globally:</strong> PTE examination scores are accepted
                globally. Over 600 organizations and 50 countries worldwide allow immigration and study with the
                help of PTE scores. It opens up various opportunities for non-native English speakers to enroll in
                overseas programs, settle down, or work abroad.</p>

              <p><strong>PTE test scores for higher education:</strong> A student who is a certified English speaker
                is preferred by leading business schools, colleges, and universities worldwide. Meritorious students
                from a non-English speaking country can easily enroll in a reputed university in an English-speaking
                country with the help of a PTE test score. The score and eligibility requirements vary with the rank
                and repute of the university. The PTE score requirements of the top 100 universities will be higher.
              </p>

              <p><strong>PTE exam scores for visa applications:</strong> English language proficiency is a critical
                selection criterion for visa and immigration agencies in Australia, the UK, and others. The language
                test helps them screen and select applications easily. Visas for work, study, PR, and immigration
                are awarded only to those with a valid English language test result.</p>

              <p><strong>Global employers accept PTE exam scores:</strong> Countries like Germany, the USA, the UK,
                Canada, Australia, and Ireland have a robust job market. However, PTE scores are essential for
                international job seekers in these countries. Employees must be able to communicate in English to
                work in an English-speaking environment and to be understood by everyone else around.</p>
            </div>

            <iframe src="https://www.youtube.com/embed/Rn3WlJaTdng" title="YouTube video player" frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen></iframe>

            <div id="Types-of-PTE-Exam">
              <h2>Types of PTE Exam</h2>
              <p>There are three types of PTE exams:</p>
              <ul>
                <li>PTE Academic Test</li>
                <li>PTE General Test</li>
                <li>PTE Young Learners</li>
              </ul>
            </div>

            <div id="PTE-Academic-Test">
              <h3>PTE Academic Test</h3>
              <p>It is a computer-based examination and measures an applicant’s proficiency in English reading,
                speaking, writing, and listening. PTE Academic is a two-hour test accepted in over 3,000
                universities globally. It is also used for immigration services in the UK, Australia, and New
                Zealand. The examination is conducted frequently, and its result is also declared in a short span.
              </p>
            </div>

            <div id="PTE-General-Test">
              <h3>PTE General Test</h3>
              <p>It measures the applicant’s communication skills and not overall proficiency. The test has two
                sections: a written section and a spoken interview. The examination is evaluated by examiners in the
                UK. One can take the PTE General Test in May, June, August, November, and December.</p>
            </div>

            <div id="PTE-Young-Learners">
              <h3>PTE-Young-Learners</h3>
              <p>The examination is delivered by Edexcel and is available for students aged between six to 13. It is
                organized into two parts, spoken, and written. PTE Young Learners has an emphasis on real-life
                scenarios rather than on knowledge of specific language items and vocabulary.</p>
              <p><a href="#">PTE Exam Duration</a> is of 2 hrs. 15 min and includes 52-64 questions.</p>
            </div>

            <div id="Experts-Guides-for-PTE-Exam-Preparation" class="mt-3">
              <h2>Expert's Guides for PTE Exam Preparation</h2>
              <div class="row mt-3">
                <div class="col-lg-5">
                  <div class="card shadow-0">
                    <img src="{{ url('front/') }}/assets/img/PTE_Exam_Pattern_Guide.webp" class="img-fluid" alt="">
                    <div class="card-header bg-light pl-4 pr-4">
                      <a href="#" class="btn btn_apply w-100">Download E-Book</a>
                    </div>
                  </div>
                </div>

                <div class="col-lg-5">
                  <div class="card shadow-0">
                    <img src="{{ url('front/') }}/assets/img/PTE__Syllabus.webp" class="img-fluid" alt="">
                    <div class="card-header bg-light pl-4 pr-4">
                      <a href="#" class="btn btn_apply w-100">Download E-Book</a>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <div id="PTE-Exam-Eligibility-Criteria">
              <h2><a href="#">PTE Exam Eligibility Criteria</a></h2>
              <p>The PTE test has no official eligibility criteria and is intended for non-native English speakers
                planning to get admission to academic institutions in English-speaking countries. There is no
                minimum educational qualification required to take the examination. However, applicants for PTE need
                to have a valid national ID to register and appear for the examination. It can be a passport,
                national photo ID proof, or a military identification card. Valid documents for PTE exam
                registration should also be carried along on the examination day.</p>
              <p>Applicants must have an international credit or debit card for payment via an online payment
                gateway. There is no maximum or minimum age limit.</p>
            </div>

            <div id="How-to-Register-for-the-PTE-Examination?" class="mt-3">
              <h2>How to Register for the PTE Examination?</h2>
              <p><a href="#">PTE examination registration</a> can be done via the website, email, or phone. Indian
                students can register by phone by contacting the test center at 00080 0440 2020. However, online
                registration is the most popular and convenient way. Here are the steps to register for <strong>PTE
                  exam online</strong>:</p>
              <ul>
                <li>Visit the official website of PTE.</li>
                <li>Create your test taker account by providing personal details.</li>
                <li>Once you complete the PTE registration process, you will receive your login details like
                  username and password within 48 hours via email.</li>
                <li>The next step is to locate your nearest PTE Test Centers in India.</li>
                <li>Select the date and time to appear for the exam.</li>
                <li>After this, you will be redirected to the payment gateway. Pay the registration fee and confirm
                  your PTE exam booking.</li>
                <li>A confirmation email will be sent to your email address.</li>
              </ul>
            </div>

            <div id="PTE-Academic-Exam-Key-Highlights" class="mt-3">
              <h2>PTE Academic Exam: Key Highlights</h2>
              <p>PTE Academic is a computer-based test that measures language proficiency in three parts:</p>
              <ul>
                <li>Speaking and Writing</li>
                <li>Reading</li>
                <li>Listening</li>
              </ul>

              <p>Following are the key highlights of the exam:</p>

              <ul>
                <li>It is a two-hour long test.</li>
                <li>It is held without any breaks.</li>
                <li>Has 20 question types.</li>
                <li>Number of questions to be attempted is 52 to 64.</li>
              </ul>

              <p>Complete understanding of <a href="#">PTE Exam Pattern</a></p>
            </div>

            <div id="PTE-Academic-UKVI" class="mt-3">
              <h3>PTE Academic UKVI</h3>
              <p>It is approved by the UK Home Office and recognized by 99% of all UK universities and colleges. PTE
                Academic UKVI is a single test and can be booked at short notice, results of which are usually made
                available within 48 hours of taking it.</p>
              <p>It is relevant for UK visas that require a four-skill (speaking, writing, listening, reading)
                language test.</p>
              <p>The test can be used to either study or work in the UK. PTE Academic UKVI can be taken to get
                skilled worker visas, innovator visas, Tier 2 Minister of Religion visas, and start-up visas.</p>
              <p>As a student, you can take PTE Academic UKVI:</p>

              <ul>
                <li>If you are applying for a student route visa and planning to pursue a below degree level
                  program.</li>
                <li>If you wish to pursue a degree level or higher program at an institute that doesn't qualify as a
                  Higher Education Institution (HEI).</li>
              </ul>

              <div class="new-article">
                Know More in Detail about : <a href="#">PTE Speaking Test</a> | <a href="#">PTE Reading Test</a> |
                <a href="#">PTE Listening Test</a> | <a href="#">PTE Writing Test</a> | <a href="#">PTE Essay
                  Writing</a>
              </div>

            </div>

            <div id="PTE-Important-Dates-2023" class="mt-3">
              <h2>PTE Important Dates 2023</h2>
              <p>The PTE exam is conducted on multiple dates throughout the year. To know more about the dates, <a
                  href="#">check here</a>.</p>
            </div>

            <div id="PTE-Exam-Format-and-Syllabus" class="mt-3">
              <h2>PTE Exam Format and Syllabus</h2>
              <p>The PTE Academic examination has three test sections, Speaking & Writing, Reading, and Listening.
                The examination has 20 unique question types.</p>
              <p>Below is the complete format and <a href="#">syllabus of PTE</a>.:</p>
            </div>

            <div id="Speaking-and-Writing-Section-Format-and-Syllabus" class="mt-3">
              <h3>Speaking and Writing Section: Format and Syllabus</h3>
              <p>The speaking and writing test is taken together in the PTE Academic examination. It requires 54-67
                minutes, and the number of questions ranges from 28 to 36. Here’s the syllabus and format: </p>
              <ul>
                <li>Personal Introduction: A total of one minute is given for the same.</li>
                <li>Read Aloud: 6-7 questions</li>
                <li>Repeat Sentence: 10-12 questions.</li>
                <li>Describe Image: 3-4 questions.</li>
                <li>Re-Tell Lecture: 1-2 questions.</li>
                <li>Answer Short Question: 5-6 questions.</li>
                <li>Summarize Written Text: 1-2 questions.</li>
                <li>Write Essay: 1-2 questions.</li>
              </ul>
            </div>

            <div id="PTE-Reading-Section-Format-and-Syllabus" class="mt-3">
              <h3>PTE Reading Section: Format and Syllabus</h3>
              <ul>
                <li>Reading & Writing: 5-6 questions.</li>
                <li>Multiple Choice, Multiple Answer: 1-2 questions.</li>
                <li>Re-order Paragraphs: 2-3 questions.</li>
                <li>Fill in the Blanks- reading: 4-5 questions</li>
                <li>Multiple Choice, Single Answer: 1-2 questions.</li>
              </ul>
              <p>The total number of questions ranges from 13 to 18, and approximately 29-30 minutes are allowed for
                the section.</p>
            </div>

            <div id="PTE-Listening-Syllabus-and-Format" class="mt-3">
              <h3>PTE Listening: Syllabus and Format</h3>
              <ul>
                <li>Summarize Spoken Text: 1-2 questions.</li>
                <li>Multiple Choice, Multiple Answers: 1-2 questions.</li>
                <li>Fill in the Blanks: 2-3 questions.</li>
                <li>Highlight Correct Summary: 1-2 questions.</li>
                <li>Multiple Choice, Single Answer: 1-2 questions.</li>
                <li>Select Missing Word: 1-2 questions.</li>
                <li>Highlight Incorrect Words: 2-3 questions.</li>
                <li>Write from Dictation: 3-4 questions.</li>
              </ul>
              <p>The total number of questions ranges from 12 to 20, and approximately 30-43 minutes are allowed for
                the section.</p>
              <p><a href="#">How to prepare PTE exam at home ? </a></p>
            </div>

            <div id="PTE-Examination-Band-Score" class="mt-3">
              <h2>PTE Examination Band Score</h2>
              <p>The PTE exam score ranges from 10 to 90. All the examination sections have separate scores that are
                added together to get a final band or score in PTE. Since it is an English language proficiency
                test, factors like grammar, fluency, pronunciation, vocabulary, comprehension skills and retention
                skills are important to get a good score.</p>
              <table>
                <tbody>
                  <tr>
                    <th>PTE Score Range</th>
                    <th>PTE Score Statement</th>
                  </tr>
                  <tr>
                    <td>89-90</td>
                    <td>Expert</td>
                  </tr>
                  <tr>
                    <td>83-85</td>
                    <td>Very good</td>
                  </tr>
                  <tr>
                    <td>74-84</td>
                    <td>Very good</td>
                  </tr>
                  <tr>
                    <td>73-77</td>
                    <td>Good</td>
                  </tr>
                  <tr>
                    <td>64-72</td>
                    <td>Good</td>
                  </tr>
                  <tr>
                    <td>58-63</td>
                    <td>Competent</td>
                  </tr>
                  <tr>
                    <td>50-57</td>
                    <td>Competent</td>
                  </tr>
                  <tr>
                    <td>42-49</td>
                    <td>Modest</td>
                  </tr>
                  <tr>
                    <td>35-41</td>
                    <td>Modest</td>
                  </tr>
                  <tr>
                    <td>30-34</td>
                    <td>Limited</td>
                  </tr>
                  <tr>
                    <td>0-30</td>
                    <td>Limited</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div id="How-to-Get-the-Results-of-the-PTE-Examination?" class="mt-3">
              <h2>How to Get the Results of the PTE Examination?</h2>
              <p>To check your <a href="#">PTE results and scores</a>, you need to simply sign in to your my PTE
                account, which was created for registration. You can see your digital score report and share it with
                your chosen institutions. You can do it straight away or later. Results are available online within
                five working days from the test.</p>
              <a href="#" class="big-center-btn">Crack PTE Exam in First Attempt</a>
            </div>

            <div id="How-to-Get-the-Results-of-the-PTE-Examination?" class="mt-3">
              <h2>PTE Important Examination Tips</h2>
              <p>The PTE examination is not too simple and requires applicants to prepare for all the sections with
                equal seriousness. Follow the tips below to get the ideal score in just one attempt.</p>
              <p><strong>Understand the format well:</strong> The format for each of the three sections are very
                different. Writing and speaking have different types of questions. It is important to have a
                concrete idea of the format, pattern, and types of questions you can expect on the day of the
                examination. You can practice well only when you know the format and syllabus.</p>

              <p><strong>Ensure correct grammar:</strong> You cannot make any grammatical errors while writing. Make
                sure you know your tenses well. Submit grammatically correct tasks.</p>

              <p><strong>Build good vocabulary:</strong> When you are eager to settle down in a country where the
                primary language is English, you need to have a good vocabulary.</p>

              <p><strong>Pronunciation is very important:</strong> Start speaking and listening to English every
                day. You usually pronounce the way you hear and write the way you pronounce. So, it is important to
                know the right pronunciation, or you are bound to make spelling errors.</p>

              <p><strong>Practice spelling:</strong> You cannot make spelling mistakes. Avoid long and complicated
                words if you are unsure of the correct spelling, but do not make mistakes.</p>

              <p><strong>Time yourself:</strong> Your time is divided into thinking, preparing answers, and writing.
                If you don’t manage your time, you will end up submitting an incomplete test.</p>

              <p><strong>Make use of the rule of elimination:</strong> The strategy will help you narrow down your
                options as much as possible.</p>

              <p><strong>Follow all the instructions:</strong> This is a way of testing your skills too. It
                evaluates your ability to understand English instructions.</p>

              <p>Here is a complete guide on PTE Exam Preparation</p>

              <a href="#" class="big-center-btn">Get Updates About PTE</a>
            </div>

            <div id="Frequently-Asked-Questions" class="mt-3 card shadow-0 bg-light pt-4 pr-4 pl-4">
              <h3>Frequently Asked Questions</h3>
              <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 p-0">
                  <div class="container">
                    <div id="accordionExample" class="accordion circullum">
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne1" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne1" aria-expanded="false" aria-controls="faqcollapseOne1"
                              class="d-block position-relative collapsible-link py-1">What is the PTE exam?</a>
                          </div>
                        </div>
                        <div id="faqcollapseOne1" aria-labelledby="faqheadingOne1" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dfsdfsdfdsfsdf
                          </div>
                        </div>
                      </div>
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne2" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne2" aria-expanded="false" aria-controls="faqcollapseOne2"
                              class="d-block position-relative collapsible-link py-1">What is the full form of PTE
                              exam?</a></div>
                        </div>
                        <div id="faqcollapseOne2" aria-labelledby="faqheadingOne2" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dsfsdfsdfdsfdfs
                          </div>
                        </div>
                      </div>
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne3" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne3" aria-expanded="false" aria-controls="faqcollapseOne3"
                              class="d-block position-relative collapsible-link py-1">How to book the PTE exam with
                              a voucher?</a></div>
                        </div>
                        <div id="faqcollapseOne3" aria-labelledby="faqheadingOne2" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dsfsdfsdfdsfdfs
                          </div>
                        </div>
                      </div>
                      <div class="card mb-0 shadow-0">
                        <div id="faqheadingOne4" class="card-header bg-light border-0 b-b pl-0 pr-4">
                          <div class="mb-0 accordion_title"><a href="#" data-toggle="collapse"
                              data-target="#faqcollapseOne4" aria-expanded="false" aria-controls="faqcollapseOne4"
                              class="d-block position-relative collapsible-link py-1">How to clear the PTE exam?</a>
                          </div>
                        </div>
                        <div id="faqcollapseOne4" aria-labelledby="faqheadingOne2" data-parent="#accordionExample"
                          class="collapse">
                          <div class="card-body bg-light pt-3 pl-0 pr-0">
                            dsfsdfsdfdsfdfs
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div id="Popular-Study-Abroad-Destinations" class="mt-3">
              <h3>Popular Study Abroad Destinations</h3>

              <div class="row mt-3 arrow_slide three_slide arrow_middle">
                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in Canada</h4>
                      <a href="#" class="btn btn_apply w-100">Study in Canada</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in USA</h4>
                      <a href="#" class="btn btn_apply w-100">Study in USA</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in UK</h4>
                      <a href="#" class="btn btn_apply w-100">Study in UK</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in Malaysia</h4>
                      <a href="#" class="btn btn_apply w-100">Study in Malaysia</a>
                    </div>
                  </div>
                </div>

                <div class="singles_items">
                  <div class="card shadow-0 mb-0">
                    <img src="https://studyabroad.britannicaoverseas.com/front/assets/img/d2.jpg" class="img-fluid"
                      alt="">
                    <div class="card-header bg-light border-0 pl-4 pr-4">
                      <h4>Study in Russia</h4>
                      <a href="#" class="btn btn_apply w-100">Study in Russia</a>
                    </div>
                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-4">

        <div class="single_widgets widget_category">
          <h5 class="title">Important Exams</h5>
          <ul>
            <li><a href="#">IELTS Exam<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">TOEFL Exam<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">GRE Exam<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">GMAT Exam<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">SAT Exam<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">ACT Exam<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">Duolingo English Test<span><i class="ti-arrow-right"></i></span></a></li>
          </ul>
        </div>

        <div class="single_widgets widget_category">
          <h5 class="title">Important Resources for PTE Exam</h5>
          <ul>
            <li><a href="#">PTE Eligibility Criteria<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Exam Syllabus<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Exam Dates<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Test Centers<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Results & Scores<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Exam Pattern<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Exam Registration<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Accepted Universities in USA<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Accepted Universities in Canada<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Speaking Test<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Reading Test<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Listening Test<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Writing Test<span><i class="ti-arrow-right"></i></span></a></li>
            <li><a href="#">PTE Accepted Universities in UK<span><i class="ti-arrow-right"></i></span></a></li>
          </ul>
        </div>


      </div>

    </div>

  </div>
</section>
<!-- Content -->
<!-- Content -->
@endsection