<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Level;
use Illuminate\Http\Request;

class BookDemoC extends Controller
{
  public function index(Request $request)
  {
    $levels = Level::all();
    $countries = Country::where('phonecode', '!=', '0')->orderBy('phonecode')->get();
    $data = compact('levels', 'countries');
    return view('front.book-demo')->with($data);
  }
  public function saveInfo(Request $request)
  {
    printArray($request->toArray());
  }
}
