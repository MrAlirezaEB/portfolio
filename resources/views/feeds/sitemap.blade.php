{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $name)
    <url><loc>{{ route($name) }}</loc></url>
@endforeach
@foreach ($posts as $post)
    <url><loc>{{ route('blog.show', $post) }}</loc><lastmod>{{ $post->updated_at->toAtomString() }}</lastmod></url>
@endforeach
@foreach ($shows as $show)
    <url><loc>{{ route('podcasts.show', $show) }}</loc><lastmod>{{ $show->updated_at->toAtomString() }}</lastmod></url>
@endforeach
@foreach ($projects as $project)
    <url><loc>{{ route('projects.show', $project) }}</loc><lastmod>{{ $project->updated_at->toAtomString() }}</lastmod></url>
@endforeach
</urlset>
