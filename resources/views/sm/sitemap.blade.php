@php
  echo $utf;
@endphp

<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <sitemap>
    <loc>{{ url('/') }}/sitemap-home.xml</loc>
  </sitemap>
  <sitemap>
    <loc>{{ url('/') }}/sitemap-articles.xml</loc>
  </sitemap>
</sitemapindex>
