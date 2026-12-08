{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($urls as $url)
  <url>
    <loc>{{ str_replace(rtrim(config('app.url'), '/'), rtrim(config('firm.public_url'), '/'), $url['loc']) }}</loc>
    <changefreq>{{ $url['changefreq'] }}</changefreq>
    <priority>{{ $url['priority'] }}</priority>
    <lastmod>{{ now()->toAtomString() }}</lastmod>
  </url>
@endforeach
</urlset>
