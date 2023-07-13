@php
$page = Request::segment(2);
@endphp
<div class="container">
  <div class="new-links">
    <ul class="vertically-scrollbar">
      <li class="{{ $page==''?'active':'' }}"><a href="{{ url($university->slug) }}">Overview</a></li>
      <li class="{{ $page=='courses'?'active':'' }}"><a href="{{ url($university->slug.'/courses') }}">Courses &
          Fees</a></li>
      @foreach ($university->getAllTabContent as $tabS)
      <li class="{{ $page==$tabS->tab_slug?'active':'' }}">
        <a href="{{ url($university->slug.'/'.$tabS->tab_slug) }}">
          {{ $tabS->tab_name }}
        </a>
      </li>
      @endforeach
      <li class="{{ $page=='ranking'?'active':'' }}"><a href="{{ url($university->slug.'/ranking') }}">Ranking</a></li>
      <li><a href="{{ url($university->slug) }}#photogallery">Gallery</a></li>
      <li class="{{ $page=='scholarship'?'active':'' }}"><a
          href="{{ url($university->slug.'/scholarship') }}">Scholarship</a></li>
      <li class="{{ $page=='reviews'?'active':'' }}"><a href="{{ url($university->slug.'/reviews') }}">Reviews</a></li>
    </ul>
  </div>
</div>