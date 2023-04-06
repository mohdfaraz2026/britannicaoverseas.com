<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Http\Request;

class DestinationC extends Controller
{
  public function index($id = null)
  {
    $users = User::where('role','!=','admin')->get();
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
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route','countries','users');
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
        'author_id' => 'numeric|nullable',
      ]
    );
    $field = new Destination;
    $field->destination_name = $request['destination_name'];
    $field->destination_slug = slugify($request['destination_name']);
    $field->country = $request['country'];
    $field->author_id = $request['author_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];
    $field->meta_title = $request['meta_title'];
    $field->meta_keyword = $request['meta_keyword'];
    $field->meta_description = $request['meta_description'];
    $field->page_content = $request['page_content'];
    $field->seo_rating = $request['seo_rating'];
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/destinations');
  }
  public function delete($id)
  {
    //echo $id;
    echo $result = Destination::find($id)->delete();
  }
  public function update($id, Request $request)
  {
    $request->validate(
      [
        'destination_name' => 'required|unique:destinations,destination_name,' . $id,
        'country' => 'required',
        'author_id' => 'numeric|nullable',
      ]
    );
    $field = Destination::find($id);
    $field->destination_name = $request['destination_name'];
    $field->destination_slug = slugify($request['destination_name']);
    $field->country = $request['country'];
    $field->author_id = $request['author_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];
    $field->meta_title = $request['meta_title'];
    $field->meta_keyword = $request['meta_keyword'];
    $field->meta_description = $request['meta_description'];
    $field->page_content = $request['page_content'];
    $field->seo_rating = $request['seo_rating'];
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/destinations');
  }

}
