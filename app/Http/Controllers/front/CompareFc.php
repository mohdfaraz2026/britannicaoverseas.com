<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompareFc extends Controller
{
  public function index(Request $request)
  {
    return view('front.compare');
  }
}
