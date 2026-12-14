{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc>{{ url('/') }}</loc></url>
  <url><loc>{{ url('/browse') }}</loc></url>
  @foreach ($listings as $listing)
  <url><loc>{{ $listing->url() }}</loc><lastmod>{{ $listing->updated_at->toDateString() }}</lastmod></url>
  @endforeach
</urlset>
