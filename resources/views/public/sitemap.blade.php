{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($staticUrls as $item)
    <url>
        <loc>{{ $item['loc'] }}</loc>
        <changefreq>{{ $item['changefreq'] }}</changefreq>
        <priority>{{ $item['priority'] }}</priority>
    </url>
@endforeach
@foreach($news as $item)
    <url>
        <loc>{{ route('news.show', $item->slug) }}</loc>
        @if($item->updated_at)
        <lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
@endforeach
@foreach($galleries as $item)
    <url>
        <loc>{{ route('gallery.show', $item->slug) }}</loc>
        @if($item->updated_at)
        <lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
@endforeach
@foreach($budgets as $item)
    <url>
        <loc>{{ route('budget.show', $item->tahun_anggaran) }}</loc>
        @if($item->updated_at)
        <lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>yearly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach
@foreach($services as $item)
    <url>
        <loc>{{ route('services.show', $item->slug) }}</loc>
        @if($item->updated_at)
        <lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach
</urlset>
