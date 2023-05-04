<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentFc extends Controller
{
  public function profile()
  {
    $id = session()->get('student_id');
    $student = Student::find($id);
    $data = compact('student');
    return view('front.student.profile')->with($data);
  }
  public function editProfile()
  {
    $id = session()->get('student_id');
    $student = Student::find($id);
    $data = compact('student');
    return view('front.student.edit-profile')->with($data);
  }
  public function updateProfile(Request $request)
  {
    $request->validate(
      [
        'name' => 'required|regex:/^[a-zA-Z ]*$/',
        'gender' => 'required|in:Male,Female,Other',
        'c_code' => 'required|numeric',
        'mobile' => 'required|numeric',
        'dob' => 'required|date',
        'nationality' => 'required',
        'city' => 'regex:/^[a-zA-Z ]*$/',
        'state' => 'regex:/^[a-zA-Z ]*$/',
        'country' => 'regex:/^[a-zA-Z ]*$/',
      ]
    );
    $field = Student::find($request['id']);
    $field->name = $request['name'];
    $field->gender = $request['gender'];
    $field->dob = $request['dob'];
    $field->nationality = $request['nationality'];
    $field->c_code = $request['c_code'];
    $field->mobile = $request['mobile'];
    $field->city = $request['city'];
    $field->state = $request['state'];
    $field->country = $request['country'];
    $field->save();
    session()->flash('smsg', 'Record has been updated successfully.');
    return redirect('profile');
  }
  public function viewChangePassword()
  {
    $id = session()->get('student_id');
    $student = Student::find($id);
    $data = compact('student');
    return view('front.student.change-password')->with($data);
  }
  public function changePassword(Request $request)
  {
    $id = session()->get('student_id');
    $student = Student::find($id);

    $request->validate(
      [
        'old_password' => 'required|in:' . $student->password,
        'new_password' => 'required|min:8',
        'confirm_new_password' => 'required|min:8|same:new_password',
      ]
    );
    $field = Student::find($request['id']);
    $field->password = $request['new_password'];
    $field->save();
    session()->flash('smsg', 'Password has been changed.');
    return redirect('student/change-password');
  }
  public function appliedCollege()
  {
    $id = session()->get('student_id');
    $student = Student::find($id);
    $data = compact('student');
    return view('front.student.applied-colleges')->with($data);
  }
  public function shortlist()
  {
    $id = session()->get('student_id');
    $student = Student::find($id);
    $data = compact('student');
    return view('front.student.shortlist')->with($data);
  }
  public function settings()
  {
    $id = session()->get('student_id');
    $student = Student::find($id);
    $data = compact('student');
    return view('front.student.account-settings')->with($data);
  }
}
