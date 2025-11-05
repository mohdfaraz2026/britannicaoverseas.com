<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamContent;
use Illuminate\Http\Request;

class ExamContentC extends Controller
{
  public function index($exam_id, $id = null)
  {
    $exam = Exam::find($exam_id);
    $rows = ExamContent::where('exam_id', $exam_id)->get();
    if ($id != null) {
      $sd = ExamContent::find($id);
      if (!is_null($sd)) {
        $ft = 'edit';
        $url = url('admin/exam-content/' . $exam_id . '/update/' . $id);
        $title = 'Update';
      } else {
        return redirect('admin/exam-content');
      }
    } else {
      $ft = 'add';
      $url = url('admin/exam-content/' . $exam_id . '/store');
      $title = 'Add New';
      $sd = '';
    }
    $page_title = "Exam Content";
    $page_route = "exam-content";
    $data = compact('rows', 'sd', 'ft', 'url', 'title', 'page_title', 'page_route', 'exam');
    return view('admin.exam-content')->with($data);
  }
  public function store($exam_id, Request $request)
  {
    // printArray($request->all());
    // die;
    $request->validate(
      [
        'title' => 'required',
        'description' => 'required',
      ]
    );
    $field = new ExamContent;
    $field->exam_id = $request['exam_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];

    $thumbnail = upload_file($request->file('thumbnail'), 'services');
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'New record has been added successfully.');
    return redirect('admin/exam-content/' . $exam_id);
  }
  public function delete($id)
  {
    //echo $id;
    echo $result = ExamContent::find($id)->delete();
  }
  public function update($exam_id, $id, Request $request)
  {
    $request->validate(
      [
        'title' => 'required',
        'description' => 'required',
      ]
    );
    $field = ExamContent::find($id);
    $field->exam_id = $request['exam_id'];
    $field->title = $request['title'];
    $field->description = $request['description'];

    $thumbnail = upload_file($request->file('thumbnail'), 'services', $field->thumbnail_path);
    if ($thumbnail) {
      $field->thumbnail_name = $thumbnail['file_name'];
      $field->thumbnail_path = $thumbnail['file_path'];
    }
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('admin/exam-content/' . $exam_id);
  }
}
