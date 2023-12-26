@php
use App\Models\Seo;
$page_url = url()->current();
$url = Request::segment(1)??'home';
$seo = Seo::where(['url' => $url])->first();
$site = url('/');
$tagArray = ['currentmonth' => date('M'), 'currentyear' => date('Y'), 'site' => $site];

$meta_title = $seo->meta_title??'';
$meta_title = replaceTag($meta_title, $tagArray);

$meta_keyword = $seo->meta_keyword??'';
$meta_keyword = replaceTag($meta_keyword, $tagArray);

$meta_description = $seo->meta_description??'';
$meta_description = replaceTag($meta_description, $tagArray);

$page_content = $seo->page_content??'';
$page_content = replaceTag($page_content, $tagArray);

$seo_rating = $seo->seo_rating??'';
$og_image_path = $seo->og_image_path??'';
@endphp

<meta name="robots" content="index, follow" />
<title>
  <?php echo ucwords($meta_title); ?>
</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<meta name="description" content="<?php echo $meta_description; ?>">
<meta name="keywords" content="<?php echo $meta_keyword; ?>">
<link rel="canonical" href="<?php echo $page_url; ?>" />
<meta name="page-topic" content="<?php echo $page_content; ?>" />
<meta property="og:title" content="<?php echo $meta_title; ?>" />
<meta property="og:description" content="<?php echo $meta_description; ?>" />
<link rel="shortcut icon" href="{{ asset('/front/') }}/img/favicon.png" type="image/x-icon">
<link rel="apple-touch-icon" href="{{ asset('/front/') }}/img/favicon.png" />
<meta property="og:site_name" content="Britannica Overseas Education" />
<meta property="og:image" content="{{ url('front/img/slider/home-1/germany-banner-2.jpg') }}" />
<meta property="og:locale" content="en_US" />
<meta property="og:url" content="<?php echo $page_url; ?>" />
<meta property="og:image:alt" content="<?php echo $page_content; ?>" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="Britannica Overseas Education" />
<meta name="twitter:creator" content="@BritannicaOEdu" />
<meta name="twitter:url" content="<?php echo $page_url; ?>/" />
<meta name="twitter:title" content="<?php echo $meta_title; ?>" />
<meta name="twitter:description" content="<?php echo $meta_description; ?>" />
<meta name="twitter:image" content="{{ url('front/img/slider/home-1/germany-banner-2.jpg') }}" />
<meta property="twitter:image:type" content="image/jpeg" />
<meta name="google-site-verification" content="SokbVdHyUAjOFBjbYT24LZso--Gh5GaYXY2TKUldJIY" />

<link rel="shortcut icon" href="{{ url('front/') }}/assets/img/favicon.png" type="image/x-icon">
<!-- CSS -->
<link href="{{ url('front/') }}/assets/css/styles.css" rel="stylesheet">
<link href="{{ url('front/') }}/assets/css/colors.css" rel="stylesheet">
<style>
  .hide-this {
    display: none;
  }
</style>
<!-- organization schema code -->
<script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "@id": "https://www.studyabroad.britannicaoverseas.com/#organization",
    "name": "Britannica Overseas Education",
    "url": "https://www.studyabroad.britannicaoverseas.com/",
    "logo": "{{ asset('/front/') }}/img/logo.png",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "B-16 Ground Floor, Mayfield Garden, Sector 50",
      "addressLocality": "Gurugram",
      "addressRegion": "Haryana",
      "postalCode": "122002",
      "addressCountry": "India"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "contactType": "contact",
      "telephone": "+91-9870406867",
      "email": "info@studyabroad.britannicaoverseas.com"
    },
    "sameAs": [
      "https://www.facebook.com/britannicaoverseasedu/",
      "https://twitter.com/BritannicaOEdu",
      "https://in.pinterest.com/britannicaoverseas/",
      "https://www.linkedin.com/company/britannicaoverseas/mycompany/",
      "https://www.instagram.com/britannicaoverseas/",
      "https://www.tumblr.com/britannicaoverseas/"
    ]
  }
</script>