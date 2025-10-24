<?php

namespace App\Http\Controllers\admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Imports\CourseCategoryImport;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class CourseCategoryC extends Controller
{
  public function index($id = null)
  {
    $rows = CourseCategory::get();
    if ($id != null) {
      $sd = CourseCategory::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/course-category/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/course-category');
      }
    } else {
      $ft = 'add';
      $url = url('admin/course-category/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "Course Category";
    $page_route = "course-category";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route');
    return view('admin.course-category')->with($data);
  }
  public function store(Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'category_name' => 'required|unique:course_categories,category_name',
        'svg_icon' => 'nullable|max:1000|mimes:jpg,jpeg,png,gif,webp,svg',
      ]
    );
    $field = new CourseCategory;
    $field->category_name = $request['category_name'];
    $field->category_slug = slugify($request['category_name']);

    CommonHelper::assignSeoFields($field, $request);

    $svg_icon = upload_file($request->file('svg_icon'), 'category', $field->icon_path);
    if ($svg_icon) {
      $field->thumbnail_name = $svg_icon['file_name'];
      $field->icon_path = $svg_icon['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/course-category');
  }
  public function delete($id)
  {
    if ($id) {
      $row = CourseCategory::findOrFail($id);
      // Delete uploaded files if exist
      $fileFields = ['icon_path']; // add all image fields you store

      foreach ($fileFields as $field) {
        if (!empty($row->$field) && Storage::disk('public')->exists($row->$field)) {
          Storage::disk('public')->delete($row->$field);
        }
      }
      $row->delete();
      return response()->json(['success' => true]);
    } else {
      return response()->json(['success' => false]);
    }
  }
  public function update($id, Request $request)
  {
    $request->validate(
      [
        'category_name' => 'required|unique:course_categories,category_name,' . $id,
        'svg_icon' => 'nullable|max:1000|mimes:jpg,jpeg,png,gif,webp,svg',
      ]
    );
    $field = CourseCategory::find($id);
    $field->category_name = $request['category_name'];
    $field->category_slug = slugify($request['category_name']);

    CommonHelper::assignSeoFields($field, $request);

    $svg_icon = upload_file($request->file('svg_icon'), 'category', $field->icon_path);
    if ($svg_icon) {
      $field->thumbnail_name = $svg_icon['file_name'];
      $field->icon_path = $svg_icon['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/course-category');
  }
  public function Import(Request $request)
  {
    // printArray($data->all());
    // die;
    $request->validate([
      'file' => 'required|mimes:xlsx,csv,xls'
    ]);
    $file = $request->file;
    if ($file) {
      try {
        $result = Excel::import(new CourseCategoryImport, $file);
        // session()->flash('smsg', 'Data has been imported succesfully.');
        return redirect('admin/course-category');
      } catch (\Exception $ex) {
        dd($ex);
      }
    }
  }
}
