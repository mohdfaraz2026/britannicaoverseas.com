<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Destination;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
  public function register()
  { /* ... */
  }

  public function boot()
  {
    View::composer('front.layouts.header', function ($view) {
      // Existing menu data
      $menuDestinations = Destination::where('status', 1)
        ->inRandomOrder()->limit(24)->get();

      // --- Math captcha for header modal ---
      if (session()->has('modal_math_question') && session()->has('modal_math_key')) {
        // Reuse after failed submit (flashed by controller)
        $q   = session('modal_math_question');
        $key = session('modal_math_key');
      } else {
        $q   = generateMathQuestion2(); // returns ['label' => 'What is 3 + 4?', 'answer' => 7]
        $key = 'captcha_answer.header_modal.' . uniqid();
        session([$key => $q['answer']]);
      }

      // Pass to the view
      $view->with([
        'menuDestinations' => $menuDestinations,
        'mathQuestion'     => $q,
        'mathCaptchaKey'   => $key,
      ]);
    });
  }
}
