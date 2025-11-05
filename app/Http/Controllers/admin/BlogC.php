<?php

namespace App\Http\Controllers\admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Http\Request;

class BlogC extends Controller
{
  public function index($id = null)
  {
    $users = User::all();
    $category = BlogCategory::all();
    $rows = Blog::get();
    if ($id != null) {
      $sd = Blog::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/blogs/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/blogs');
      }
    } else {
      $ft = 'add';
      $url = url('admin/blogs/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "Blogs";
    $page_route = "blogs";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route', 'category', 'users');
    return view('admin.blogs')->with($data);
  }
  public function store(Request $request)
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
    $field = new Blog;
    $field->category_id = $request['category_id'];
    $field->user_id = $request['user_id'];
    $field->title = $request['title'];
    $field->slug = slugify($request['title']);
    $field->description = $request['description'];

    CommonHelper::assignSeoFields($field, $request);

    $thumbnail = upload_file($request->file('thumbnail'), 'blogs');
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }

    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/blogs');
  }
  public function delete($id)
  {
    //echo $id;
    echo $result = Blog::find($id)->delete();
  }
  public function update($id, Request $request)
  {
    $request->validate(
      [
        'category_id' => 'required',
        'title' => 'required|unique:blogs,title,' . $id,
        'description' => 'required',
      ]
    );
    $field = Blog::find($id);


    $field->category_id = $request['category_id'];
    $field->user_id = $request['user_id'];
    $field->title = $request['title'];
    $field->slug = slugify($request['title']);
    $field->description = $request['description'];

    CommonHelper::assignSeoFields($field, $request);

    $thumbnail = upload_file($request->file('thumbnail'), 'blogs', $field->thumbnail_path);
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }

    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/blogs');
  }
}
