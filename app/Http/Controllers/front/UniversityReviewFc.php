<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\DynamicPageSeo;
use App\Models\University;
use App\Models\UniversityReviews;
use Illuminate\Http\Request;

class UniversityReviewFc extends Controller
{
  public function index(Request $request)
  {
    $university_slug = $request->segment(1);
    $university = University::where(['slug' => $university_slug])->first();
    $rows = UniversityReviews::where(['university_id' => $university->id]);

    $rows = $rows->paginate(10)->withQueryString();

    $total = $rows->total();
    $cp = $rows->currentPage();
    $pp = $rows->perPage();
    $i = ($cp - 1) * $pp + 1;

    $page_url = url()->current();

    $wrdseo = ['url' => 'university-reviews'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();

    $title = $university->name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];

    $meta_title = $university->meta_title == '' ? $dseo->meta_title : $university->meta_title;
    $meta_title = replaceTag($meta_title, $tagArray);

    $meta_keyword = $university->meta_keyword == '' ? $dseo->meta_keyword : $university->meta_keyword;
    $meta_keyword = replaceTag($meta_keyword, $tagArray);

    $page_content = $university->page_content == '' ? $dseo->page_content : $university->page_content;
    $page_content = replaceTag($page_content, $tagArray);

    $meta_description = $university->meta_description == '' ? $dseo->meta_description : $university->meta_description;
    $meta_description = replaceTag($meta_description, $tagArray);

    $og_image_path = null;

    $data = compact('university', 'rows', 'i', 'total', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path');
    return view('front.university-reviews')->with($data);
  }
  public function writeReview(Request $request)
  {
    $university_slug = $request->segment(1);
    $university = University::where(['slug' => $university_slug])->first();

    $page_url = url()->current();

    $wrdseo = ['url' => 'university-write-review'];
    $dseo = DynamicPageSeo::where($wrdseo)->first();

    $title = $university->name;
    $site =  'studyabroad.britannicaoverseas.com';
    $tagArray = ['title' => $title, 'currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];

    $meta_title = $university->meta_title == '' ? $dseo->meta_title : $university->meta_title;
    $meta_title = replaceTag($meta_title, $tagArray);

    $meta_keyword = $university->meta_keyword == '' ? $dseo->meta_keyword : $university->meta_keyword;
    $meta_keyword = replaceTag($meta_keyword, $tagArray);

    $page_content = $university->page_content == '' ? $dseo->page_content : $university->page_content;
    $page_content = replaceTag($page_content, $tagArray);

    $meta_description = $university->meta_description == '' ? $dseo->meta_description : $university->meta_description;
    $meta_description = replaceTag($meta_description, $tagArray);

    $og_image_path = null;

    $data = compact('university', 'page_url', 'dseo', 'title', 'site', 'meta_title', 'meta_keyword', 'page_content', 'meta_description', 'og_image_path');
    return view('front.university-write-review')->with($data);
  }
  public function addReview(Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'category_id' => 'required',
        'title' => 'required|unique:blogs,title',
        'description' => 'required',
      ]
    );
    $field = new UniversityReviews;
    if ($request->hasFile('thumbnail')) {
      $fileOriginalName = $request->file('thumbnail')->getClientOriginalName();
      $fileNameWithoutExtention = pathinfo($fileOriginalName, PATHINFO_FILENAME);
      $file_name_slug = slugify($fileNameWithoutExtention);
      $fileExtention = $request->file('thumbnail')->getClientOriginalExtension();
      $file_name = $file_name_slug . '_' . time() . '.' . $fileExtention;
      $move = $request->file('thumbnail')->move('uploads/blogs/', $file_name);
      if ($move) {
        $field->thumbnail_name = $file_name;
        $field->thumbnail_path = 'uploads/blogs/' . $file_name;
      } else {
        session()->flash('emsg', 'Some problem occured. File not uploaded.');
      }
    }
    $field->category_id = $request['category_id'];
    $field->user_id = $request['user_id'];
    $field->title = $request['title'];
    $field->slug = slugify($request['title']);
    $field->description = $request['description'];
    $field->meta_title = $request['meta_title'];
    $field->meta_keyword = $request['meta_keyword'];
    $field->meta_description = $request['meta_description'];
    $field->page_content = $request['page_content'];
    $field->seo_rating = $request['seo_rating'];
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/blogs');
  }
}
