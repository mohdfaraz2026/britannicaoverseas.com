<?php

namespace App\Http\Controllers\admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceC extends Controller
{
  public function index($id = null)
  {
    $rows = Service::get();
    if ($id != null) {
      $sd = Service::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/services/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/services');
      }
    } else {
      $ft = 'add';
      $url = url('admin/services/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "Services";
    $page_route = "services";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route');
    return view('admin.services')->with($data);
  }
  public function store(Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'title' => 'required|unique:services,title',
        'thumbnail' => 'required|max:5000|mimes:jpg,jpeg,png,gif,webp',
        'shortnote' => 'required',
      ]
    );
    $field = new Service;
    $field->title = $request['title'];
    $field->slug = slugify($request['title']);
    $field->shortnote = $request['shortnote'];
    CommonHelper::assignSeoFields($field, $request);

    $thumbnail = upload_file($request->file('thumbnail'), 'services');
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/services');
  }
  public function delete($id)
  {
    //echo $id;
    echo $result = Service::find($id)->delete();
  }
  public function update($id, Request $request)
  {
    $request->validate(
      [
        'title' => 'required|unique:services,title,' . $id,
        'thumbnail' => 'nullable|max:5000|mimes:jpg,jpeg,png,gif,webp',
        'shortnote' => 'required',
      ]
    );
    $field = Service::find($id);
    $field->title = $request['title'];
    $field->slug = slugify($request['title']);
    $field->shortnote = $request['shortnote'];
    CommonHelper::assignSeoFields($field, $request);

    $thumbnail = upload_file($request->file('thumbnail'), 'services', $field->thumbnail_path);
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/services');
  }
}
