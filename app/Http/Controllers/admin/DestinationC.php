<?php

namespace App\Http\Controllers\admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationC extends Controller
{
  protected $page_route;
  public function __construct()
  {
    $this->page_route = 'destinations';
  }
  public function index($id = null)
  {
    $users = User::where('role', '!=', 'admin')->get();
    $countries = Country::all();
    $rows = Destination::get();
    if ($id != null) {
      $sd = Destination::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/destinations/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/destinations');
      }
    } else {
      $ft = 'add';
      $url = url('admin/destinations/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "Destination";
    $page_route = "destinations";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route', 'countries', 'users');
    return view('admin.destinations')->with($data);
  }
  public function store(Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'destination_name' => 'required|unique:destinations,destination_name',
        'country' => 'required',
        'author_id' => 'required',
      ]
    );
    $field = new Destination;
    $field->destination_name = $request['destination_name'];
    $field->destination_slug = slugify($request['destination_slug']);
    $field->country = $request['country'];
    $field->author_id = $request['author_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];

    CommonHelper::assignSeoFields($field, $request);

    $thumbnail = upload_file($request->file('thumbnail'), $this->page_route, $field->thumbnail_path);
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $og_image = upload_file($request->file('og_img'), $this->page_route, $field->og_img_path);
    if ($og_image) {
      $field->og_img_name = $og_image['file_name'];
      $field->og_img_path = $og_image['file_path'];
    }

    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/destinations');
  }
  public function delete($id)
  {
    if ($id) {
      $row = Destination::findOrFail($id);
      // Delete uploaded files if exist
      $fileFields = ['thumbnail_path', 'og_img_path']; // add all image fields you store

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
        'destination_name' => 'required|unique:destinations,destination_name,' . $id,
        'country' => 'required',
        'author_id' => 'required',
      ]
    );
    $field = Destination::find($id);
    $field->destination_name = $request['destination_name'];
    $field->destination_slug = slugify($request['destination_slug']);
    $field->country = $request['country'];
    $field->author_id = $request['author_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];

    CommonHelper::assignSeoFields($field, $request);

    $thumbnail = upload_file($request->file('thumbnail'), $this->page_route, $field->thumbnail_path);
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $og_image = upload_file($request->file('og_img'), $this->page_route, $field->og_img_path);
    if ($og_image) {
      $field->og_img_name = $og_image['file_name'];
      $field->og_img_path = $og_image['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/destinations');
  }
}
