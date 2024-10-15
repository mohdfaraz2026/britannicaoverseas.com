<?php

namespace App\Http\Controllers\sitemap;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Destination;
use App\Models\Exam;
use App\Models\ExamPage;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Service;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
  public function sitemap(Request $request)
  {
    $utf = '<?xml version="1.0" encoding="UTF-8"?>';
    $data = compact('utf');
    return response()->view('sm.sitemap', $data)->header('Content-Type', 'application/xml; charset=utf-8');
  }
  public function home(Request $request)
  {
    $utf = '<?xml version="1.0" encoding="UTF-8"?>';
    $data = compact('utf');
    return response()->view('sm.home', $data)->header('Content-Type', 'text/xml');
  }
  public function article(Request $request)
  {
    $categories = BlogCategory::all();
    $blogs = Blog::all();
    $utf = '<?xml version="1.0" encoding="UTF-8"?>';
    $data = compact('categories', 'blogs', 'utf');
    return response()->view('sm.blog', $data)->header('Content-Type', 'text/xml');
  }
}
