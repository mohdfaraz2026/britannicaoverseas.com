<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DefaultOgImage;
use Illuminate\Http\Request;

class DefaultOgImageC extends Controller
{
  public function index($id = null)
  {
    $rows = DefaultOgImage::get();
    if ($id != null) {
      $sd = DefaultOgImage::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/default-og-image/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/default-og-image');
      }
    } else {
      $ft = 'add';
      $url = url('admin/default-og-image/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "Dynamic Page SEO";
    $page_route = "default-og-image";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route');
    return view('admin.default-og-image')->with($data);
  }
  public function store(Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'page' => 'required|unique:default_og_images,page',
        'file' => 'required|max:5000|mimes:jpg,jpeg,png,gif,webp',
      ]
    );
    $field = new DefaultOgImage;
    $field->page = $request['page'];

    $file = upload_file($request->file('file'), 'seo');
    if ($file) {
      $field->file_name = $file['file_name'];
      $field->file_path = $file['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/default-og-image');
  }
  public function delete($id)
  {
    //echo $id;
    echo $result = DefaultOgImage::find($id)->delete();
  }
  public function update($id, Request $request)
  {
    $request->validate(
      [
        'page' => 'required|unique:default_og_images,page,' . $id,
        'file' => 'nullable|max:5000|mimes:jpg,jpeg,png,gif,webp',
      ]
    );
    $field = DefaultOgImage::find($id);
    $field->page = $request['page'];
    $file = upload_file($request->file('file'), 'seo', $field->file_path);
    if ($file) {
      $field->file_name = $file['file_name'];
      $field->file_path = $file['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/default-og-image');
  }
}
