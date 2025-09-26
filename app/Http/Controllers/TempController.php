<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\CourseCategory;
use App\Models\CourseSpecialization;
use App\Models\Destination;
use App\Models\DestinationArticle;
use App\Models\DynamicPageSeo;
use App\Models\Exam;
use App\Models\ExamTab;
use App\Models\PageBanner;
use App\Models\Service;
use App\Models\StaticPageSeo;
use App\Models\StudentDocument;
use App\Models\University;
use App\Models\UniversityGallery;
use App\Models\UniversityOverview;
use App\Models\UniversityPhoto;
use App\Models\UploadFiles;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempController extends Controller
{
  public function index()
  {
    $today = Carbon::now();
    $basePath = "uploads/universities/" . $today->format("Y/m/d");

    // fetch all universities
    $universities = University::all();

    foreach ($universities as $university) {
      $updateData = [];

      // Handle logo_path
      if ($university->logo_path && Storage::disk('public')->exists($university->logo_path)) {
        $fileName = basename($university->logo_path);
        $newPath  = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($university->logo_path, $newPath);

        // Save new path
        $updateData['logo_path'] = $newPath;
      }

      // Handle banner_path
      if ($university->banner_path && Storage::disk('public')->exists($university->banner_path)) {
        $fileName = basename($university->banner_path);
        $newPath  = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($university->banner_path, $newPath);

        // Save new path
        $updateData['banner_path'] = $newPath;
      }

      // Update DB if any field changed
      if (!empty($updateData)) {
        $university->update($updateData);
      }
    }

    return "Files moved and database updated successfully.";
  }
  public function moveGalleries()
  {
    $today = Carbon::now();
    $basePath = "uploads/university-gallery/" . $today->format("Y/m/d");

    // Fetch all gallery records
    $galleries = UniversityGallery::all();

    foreach ($galleries as $gallery) {
      if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
        $fileName = basename($gallery->image_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($gallery->image_path, $newPath);

        // Update DB
        $gallery->update(['image_path' => $newPath]);
      }
    }

    return "Gallery images moved and database updated successfully.";
  }
  public function moveOverviews()
  {
    $today = Carbon::now();
    $basePath = "uploads/university-overviews/" . $today->format("Y/m/d");

    // Fetch all overview records
    $overviews = UniversityOverview::all();

    foreach ($overviews as $overview) {
      if ($overview->thumbnail_path && Storage::disk('public')->exists($overview->thumbnail_path)) {
        $fileName = basename($overview->thumbnail_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($overview->thumbnail_path, $newPath);

        // Update DB
        $overview->update(['thumbnail_path' => $newPath]);
      }
    }

    return "University overview thumbnails moved and database updated successfully.";
  }
  public function moveUploadFiles()
  {
    $today = Carbon::now();
    $basePath = "uploads/files/" . $today->format("Y/m/d");

    // Fetch all upload files
    $files = UploadFiles::all();

    foreach ($files as $file) {
      if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
        $fileName = basename($file->file_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($file->file_path, $newPath);

        // Update DB
        $file->update(['file_path' => $newPath]);
      }
    }

    return "Upload files moved and database updated successfully.";
  }
  public function moveStudentDocuments()
  {
    $today = Carbon::now();
    $basePath = "uploads/student-documents/" . $today->format("Y/m/d");

    // Fetch all student documents
    $documents = StudentDocument::all();

    foreach ($documents as $document) {
      if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
        $fileName = basename($document->file_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($document->file_path, $newPath);

        // Update DB
        $document->update(['file_path' => $newPath]);
      }
    }

    return "Student documents moved and database updated successfully.";
  }
  public function moveServiceThumbnails()
  {
    $today = Carbon::now();
    $basePath = "uploads/services/" . $today->format("Y/m/d");

    // Fetch all service records
    $services = Service::all();

    foreach ($services as $service) {
      if ($service->thumbnail_path && Storage::disk('public')->exists($service->thumbnail_path)) {
        $fileName = basename($service->thumbnail_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($service->thumbnail_path, $newPath);

        // Update DB
        $service->update(['thumbnail_path' => $newPath]);
      }
    }

    return "Service thumbnails moved and database updated successfully.";
  }
  public function moveExamThumbnails()
  {
    $today = Carbon::now();
    $basePath = "uploads/exams/" . $today->format("Y/m/d");

    // Fetch all exam records
    $exams = Exam::all();

    foreach ($exams as $exam) {
      if ($exam->thumbnail_path && Storage::disk('public')->exists($exam->thumbnail_path)) {
        $fileName = basename($exam->thumbnail_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($exam->thumbnail_path, $newPath);

        // Update DB
        $exam->update(['thumbnail_path' => $newPath]);
      }
    }

    return "Exam thumbnails moved and database updated successfully.";
  }
  public function moveExamTabImages()
  {
    $today = Carbon::now();
    $basePath = "uploads/exam-tabs/" . $today->format("Y/m/d");

    // Fetch all exam_tab records
    $tabs = ExamTab::all();

    foreach ($tabs as $tab) {
      if ($tab->image_path && Storage::disk('public')->exists($tab->image_path)) {
        $fileName = basename($tab->image_path);
        $newPath = $basePath . "/" . $fileName;

        // Move file
        Storage::disk('public')->move($tab->image_path, $newPath);

        // Update DB
        $tab->update(['image_path' => $newPath]);
      }
    }

    return "Exam tab images moved and database updated successfully.";
  }
  public function moveBlogThumbnails()
  {
    $today = Carbon::now();
    $basePath = "uploads/blogs/" . $today->format("Y/m/d");

    $blogs = Blog::all();

    foreach ($blogs as $blog) {
      if ($blog->thumbnail_path && Storage::disk('public')->exists($blog->thumbnail_path)) {
        $fileName = basename($blog->thumbnail_path);
        $newPath = $basePath . "/" . $fileName;

        Storage::disk('public')->move($blog->thumbnail_path, $newPath);

        $blog->update(['thumbnail_path' => $newPath]);
      }
    }

    return "Blog thumbnails moved and database updated successfully.";
  }
  public function moveDestinationImages()
  {
    $today = Carbon::now();
    $basePath = "uploads/destinations/" . $today->format("Y/m/d");

    $destinations = Destination::all();

    foreach ($destinations as $destination) {
      $updateData = [];

      // Handle thumbnail_path
      if ($destination->thumbnail_path && Storage::disk('public')->exists($destination->thumbnail_path)) {
        $fileName = basename($destination->thumbnail_path);
        $newPath = $basePath . "/" . $fileName;
        Storage::disk('public')->move($destination->thumbnail_path, $newPath);
        $updateData['thumbnail_path'] = $newPath;
      }

      // Handle og_img_path
      if ($destination->og_img_path && Storage::disk('public')->exists($destination->og_img_path)) {
        $fileName = basename($destination->og_img_path);
        $newPath = $basePath . "/" . $fileName;
        Storage::disk('public')->move($destination->og_img_path, $newPath);
        $updateData['og_img_path'] = $newPath;
      }

      // Update DB if any field changed
      if (!empty($updateData)) {
        $destination->update($updateData);
      }
    }

    return "Destination images moved and database updated successfully.";
  }
  public function moveDestinationArticleImages()
  {
    $today = Carbon::now();
    $basePath = "uploads/destination-articles/" . $today->format("Y/m/d");

    $articles = DestinationArticle::all();

    foreach ($articles as $article) {
      if ($article->image_path && Storage::disk('public')->exists($article->image_path)) {
        $fileName = basename($article->image_path);
        $newPath = $basePath . "/" . $fileName;

        Storage::disk('public')->move($article->image_path, $newPath);

        $article->update(['image_path' => $newPath]);
      }
    }

    return "Destination article images moved and database updated successfully.";
  }
  public function moveUserProfilePictures()
  {
    $today = Carbon::now();
    $basePath = "uploads/users/" . $today->format("Y/m/d");

    $users = User::all();

    foreach ($users as $user) {
      if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
        $fileName = basename($user->profile_picture);
        $newPath = $basePath . "/" . $fileName;

        Storage::disk('public')->move($user->profile_picture, $newPath);

        $user->update(['profile_picture' => $newPath]);
      }
    }

    return "User profile pictures moved and database updated successfully.";
  }
}
