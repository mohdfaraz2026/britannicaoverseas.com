<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class StudentServiceFc extends Controller
{
  public function index(Request $request)
  {
    $destinations = Destination::where(['status' => 1])->limit(10)->get();
    $data = compact('destinations');
    return view('front.student-services')->with($data);
  }
}
