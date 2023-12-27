<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\DynamicPageSeo;
use App\Models\InstituteType;
use App\Models\StudyMode;
use App\Models\University;
use App\Models\UniversityProgram;
use Illuminate\Http\Request;

class UniversityProgramListFc extends Controller
{
  public function index(Request $request)
  {
    $destination_slug = $request->segment(1);
    $destination = Destination::where(['destination_slug' => $destination_slug])->firstOrFail();
    $destinationId = $destination->id;

    $seg2 = $request->segment(2);

    $query = UniversityProgram::query();

    $query->whereHas('getUniversity', function ($subQuery) use ($destination) {
      $subQuery->where('destination_id', $destination->id);
    });

    if (session()->has('FilterState')) {
      $query->whereHas('getUniversity', function ($subQuery) {
        $subQuery->where('state_slug', session()->get('FilterState'));
      });
    }

    if (session()->has('FilterLevel')) {
      $query->where('level_id', session()->get('FilterLevel'));
    }


    $allRows = $query->get();
    $uniqueUniversityIds = $allRows->pluck('university_id')->unique();
    $totalUniqueUniversityIds = $uniqueUniversityIds->count();

    $rows = $query->paginate(20)->withQueryString();

    $total = $rows->total();
    $cp = $rows->currentPage();
    $pp = $rows->perPage();
    $i = ($cp - 1) * $pp + 1;

    $destinations = University::whereHas('getPrograms', function ($query) {
      $query->whereExists(function ($subQuery) {
        $subQuery->select('id')->from('university_programs')->whereColumn('university_id', 'universities.id');
      });
    })->where('status', 1)->select('destination_id')->groupBy('destination_id')->get();

    $levelListForFilter = UniversityProgram::whereHas('getUniversity', function ($query) use ($destinationId) {
      $query->where('destination_id', $destinationId);
    })->select('level_id')->groupBy('level_id')->get();

    $categoryListForFilter = UniversityProgram::whereHas('getUniversity', function ($query) use ($destinationId) {
      $query->where('destination_id', $destinationId);
    })->select('course_category_id')->groupBy('course_category_id')->get();

    $spcListForFilter = UniversityProgram::whereHas('getUniversity', function ($query) use ($destinationId) {
      $query->where('destination_id', $destinationId);
    })->select('specialization_id')->groupBy('specialization_id')->get();

    // printArray($levelListForFilter->toArray());
    // die;

    $instTYpe = University::select('institute_type_id')->where(['destination_id' => $destination->id, 'status' => 1])->where('institute_type_id', '!=', null)->groupBy('institute_type_id')->get();

    $states = University::select('state', 'state_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('state', '!=', null)->distinct()->get();

    $cities = University::select('city', 'city_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('city', '!=', null)->distinct();
    if (session()->has('FilterState')) {
      $cities = $cities->where(['state_slug' => session()->get('FilterState')]);
    }
    $cities = $cities->get();

    $studyModes = StudyMode::orderBy('study_mode')->get();

    $page_url = url()->current();
    $wrdseo = ['url' => 'university-list'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();
    $title = 'universities';
    $d_name = $destination->destination_name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'destination' => $d_name, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];
    $meta_title = replaceTag($dseo->meta_title, $tagArray);
    $meta_keyword = replaceTag($dseo->meta_keyword, $tagArray);
    $page_content = replaceTag($dseo->page_content, $tagArray);
    $meta_description = replaceTag($dseo->meta_description, $tagArray);
    $og_image_path = null;

    $data = compact('destination', 'rows', 'i', 'instTYpe', 'seg2', 'states', 'total', 'cities', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path', 'destinations', 'levelListForFilter', 'categoryListForFilter', 'spcListForFilter', 'studyModes', 'totalUniqueUniversityIds');
    return view('front.universities')->with($data);
  }
  public function universitybyInstType(Request $request)
  {
    $destination_slug = $request->segment(1);
    $destination = Destination::where(['destination_slug' => $destination_slug])->first();

    $seg2 = $institute_type_slug = $request->segment(2);
    $institute_type = InstituteType::where(['slug' => $institute_type_slug])->first();

    $request->session()->put('FilterInstituteType', $institute_type->id);

    $rows = University::where(['destination_id' => $destination->id, 'institute_type_id' => $institute_type->id, 'status' => 1]);

    if (session()->has('FilterState')) {
      $rows = $rows->where(['state_slug' => session()->get('FilterState')]);
    }
    if (session()->has('FilterCity')) {
      $rows = $rows->where(['city_slug' => session()->get('FilterCity')]);
    }

    $rows = $rows->paginate(10)->withQueryString();

    $currentInstType = $institute_type->type;

    $total = $rows->total();
    $cp = $rows->currentPage();
    $pp = $rows->perPage();
    $i = ($cp - 1) * $pp + 1;

    $instTYpe = University::select('institute_type_id')->where(['destination_id' => $destination->id, 'status' => 1])->where('institute_type_id', '!=', null)->groupBy('institute_type_id')->get();

    $states = University::select('state', 'state_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('state', '!=', null)->distinct()->get();

    $cities = University::select('city', 'city_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('city', '!=', null)->distinct();
    if (session()->has('FilterState')) {
      $cities = $cities->where(['state_slug' => session()->get('FilterState')]);
    }
    $cities = $cities->get();

    $page_url = url()->current();
    $wrdseo = ['url' => 'university-list'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();
    $title = 'universities';
    $d_name = $destination->destination_name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'destination' => $d_name, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];
    $meta_title = replaceTag($dseo->meta_title, $tagArray);
    $meta_keyword = replaceTag($dseo->meta_keyword, $tagArray);
    $page_content = replaceTag($dseo->page_content, $tagArray);
    $meta_description = replaceTag($dseo->meta_description, $tagArray);
    $og_image_path = null;

    $data = compact('destination', 'rows', 'i', 'instTYpe', 'institute_type', 'states', 'seg2', 'total', 'cities', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path', 'currentInstType');
    return view('front.universities')->with($data);
  }
  public function universitybyState(Request $request)
  {
    $destination_slug = $request->segment(1);
    $destination = Destination::where(['destination_slug' => $destination_slug])->first();

    $seg2 = $request->segment(2);
    $state_slug = str_replace('-universities', '', $seg2);

    $request->session()->put('FilterState', $state_slug);

    $rows = University::where(['destination_id' => $destination->id, 'state_slug' => $state_slug, 'status' => 1]);
    $currentInstType = null;
    if (session()->has('FilterInstituteType')) {
      $ist = InstituteType::find(session()->get('FilterInstituteType'));
      $currentInstType = $ist->type;
      $rows = $rows->where(['institute_type_id' => session()->get('FilterInstituteType')]);
    }
    if (session()->has('FilterCity')) {
      $rows = $rows->where(['city_slug' => session()->get('FilterCity')]);
    }

    $rows = $rows->paginate(10)->withQueryString();



    $total = $rows->total();
    $cp = $rows->currentPage();
    $pp = $rows->perPage();
    $i = ($cp - 1) * $pp + 1;

    $instTYpe = University::select('institute_type_id')->where(['destination_id' => $destination->id, 'status' => 1])->where('institute_type_id', '!=', null)->groupBy('institute_type_id')->get();

    $states = University::select('state', 'state_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('state', '!=', null)->distinct()->get();

    $cities = University::select('city', 'city_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('city', '!=', null)->distinct();
    if (session()->has('FilterState')) {
      $cities = $cities->where(['state_slug' => session()->get('FilterState')]);
    }
    $cities = $cities->get();

    $page_url = url()->current();
    $wrdseo = ['url' => 'university-list'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();
    $title = 'universities';
    $d_name = $destination->destination_name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'destination' => $d_name, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];
    $meta_title = replaceTag($dseo->meta_title, $tagArray);
    $meta_keyword = replaceTag($dseo->meta_keyword, $tagArray);
    $page_content = replaceTag($dseo->page_content, $tagArray);
    $meta_description = replaceTag($dseo->meta_description, $tagArray);
    $og_image_path = null;

    $data = compact('destination', 'rows', 'i', 'instTYpe', 'states', 'total', 'cities', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path', 'currentInstType');
    return view('front.universities')->with($data);
  }
  public function universitybyCity(Request $request)
  {
    $destination_slug = $request->segment(1);
    $destination = Destination::where(['destination_slug' => $destination_slug])->first();

    $seg2 = $request->segment(2);
    $city_slug = str_replace('-universities', '', $seg2);

    $request->session()->put('FilterCity', $city_slug);

    $rows = University::where(['destination_id' => $destination->id, 'city_slug' => $city_slug, 'status' => 1]);
    $currentInstType = null;
    if (session()->has('FilterInstituteType')) {
      $ist = InstituteType::find(session()->get('FilterInstituteType'));
      $currentInstType = $ist->type;
      $rows = $rows->where(['institute_type_id' => session()->get('FilterInstituteType')]);
    }
    if (session()->has('FilterState')) {
      $rows = $rows->where(['state_slug' => session()->get('FilterState')]);
    }

    $rows = $rows->paginate(10)->withQueryString();

    $total = $rows->total();
    $cp = $rows->currentPage();
    $pp = $rows->perPage();
    $i = ($cp - 1) * $pp + 1;

    $instTYpe = University::select('institute_type_id')->where(['destination_id' => $destination->id, 'status' => 1])->where('institute_type_id', '!=', null)->groupBy('institute_type_id')->get();

    $states = University::select('state', 'state_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('state', '!=', null)->distinct()->get();

    $cities = University::select('city', 'city_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('city', '!=', null)->distinct();

    if (session()->has('FilterState')) {
      $cities = $cities->where(['state_slug' => session()->get('FilterState')]);
    }
    $cities = $cities->get();

    $page_url = url()->current();
    $wrdseo = ['url' => 'university-list'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();
    $title = 'universities';
    $d_name = $destination->destination_name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'destination' => $d_name, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];
    $meta_title = replaceTag($dseo->meta_title, $tagArray);
    $meta_keyword = replaceTag($dseo->meta_keyword, $tagArray);
    $page_content = replaceTag($dseo->page_content, $tagArray);
    $meta_description = replaceTag($dseo->meta_description, $tagArray);
    $og_image_path = null;

    $data = compact('destination', 'rows', 'i', 'instTYpe', 'states', 'total', 'cities', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path', 'currentInstType');
    return view('front.universities')->with($data);
  }

  public function filterUniversity($filter, Request $request)
  {
    $destination_slug = $request->segment(1);
    $destination = Destination::where(['destination_slug' => $destination_slug])->first();

    $filter = $filter;
    $institute_type = InstituteType::where(['slug' => $filter])->first();

    $request->session()->put('FilterInstituteType', $institute_type->id);

    $rows = University::where(['destination_id' => $destination->id, 'institute_type_id' => $institute_type->id, 'status' => 1]);

    if (session()->has('FilterState')) {
      $rows = $rows->where(['state_slug' => session()->get('FilterState')]);
    }
    if (session()->has('FilterCity')) {
      $rows = $rows->where(['city_slug' => session()->get('FilterCity')]);
    }

    $rows = $rows->paginate(10)->withQueryString();

    $currentInstType = $institute_type->type;

    $total = $rows->total();
    $cp = $rows->currentPage();
    $pp = $rows->perPage();
    $i = ($cp - 1) * $pp + 1;

    $instTYpe = University::select('institute_type_id')->where(['destination_id' => $destination->id, 'status' => 1])->where('institute_type_id', '!=', null)->groupBy('institute_type_id')->get();

    $states = University::select('state', 'state_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('state', '!=', null)->distinct()->get();

    $cities = University::select('city', 'city_slug')->where(['destination_id' => $destination->id, 'status' => 1])->where('city', '!=', null)->distinct();
    if (session()->has('FilterState')) {
      $cities = $cities->where(['state_slug' => session()->get('FilterState')]);
    }
    $cities = $cities->get();

    $page_url = url()->current();
    $wrdseo = ['url' => 'university-list'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();
    $title = 'universities';
    $d_name = $destination->destination_name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'destination' => $d_name, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];
    $meta_title = replaceTag($dseo->meta_title, $tagArray);
    $meta_keyword = replaceTag($dseo->meta_keyword, $tagArray);
    $page_content = replaceTag($dseo->page_content, $tagArray);
    $meta_description = replaceTag($dseo->meta_description, $tagArray);
    $og_image_path = null;

    $data = compact('destination', 'rows', 'i', 'instTYpe', 'institute_type', 'states', 'seg2', 'total', 'cities', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path', 'currentInstType');
    return view('front.universities')->with($data);
  }


  public function removeFilter(Request $request)
  {
    session()->forget($request->value);
  }
  public function removeAllFilter(Request $request)
  {
    session()->forget('FilterInstituteType');
    session()->forget('FilterState');
    session()->forget('FilterCity');
  }
}
