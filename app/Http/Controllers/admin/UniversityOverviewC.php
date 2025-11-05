<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\UniversityOverview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UniversityOverviewC extends Controller
{
  public function index($university_id, $id = null)
  {
    $university = University::find($university_id);
    $rows = UniversityOverview::where('university_id', $university_id)->get();
    if ($id != null) {
      $sd = UniversityOverview::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/university-overview/' . $university_id . '/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/university-overview');
      }
    } else {
      $ft = 'add';
      $url = url('admin/university-overview/' . $university_id . '/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "University Overview";
    $page_route = "university-overview";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route', 'university');
    return view('admin.university-overview')->with($data);
  }
  public function store($university_id, Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'title' => 'required',
        'description' => 'required',
      ]
    );
    $field = new UniversityOverview;

    $thumbnail = upload_file($request->file('thumbnail'), 'university-overview');
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $field->university_id = $request['university_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/university-overview/' . $university_id);
  }
  public function delete($id)
  {
    if ($id) {
      $row = UniversityOverview::findOrFail($id);
      $fileFields = ['thumbnail_path'];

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
  public function update($university_id, $id, Request $request)
  {
    $request->validate(
      [
        'title' => 'required',
        'description' => 'required',
      ]
    );
    $field = UniversityOverview::find($id);
    $field->university_id = $request['university_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];
    $thumbnail = upload_file($request->file('thumbnail'), 'university-overview', $field->thumbnail_path);
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/university-overview/' . $university_id);
  }
}
