{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:content="http://purl.org/rss/1.0/modules/content/">
<channel>
    <title>{{ $title }}</title>
    <link>{{ route('blog.index') }}</link>
    <description>{{ $description }}</description>
    <language>{{ str_replace('_', '-', app()->getLocale()) }}</language>
    <lastBuildDate>{{ $updated->toRfc2822String() }}</lastBuildDate>
    <atom:link href="{{ url('/feed.xml') }}" rel="self" type="application/rss+xml"/>
@foreach ($posts as $post)
    <item>
        <title>{{ $post->title }}</title>
        <link>{{ route('blog.show', $post) }}</link>
        <guid isPermaLink="true">{{ route('blog.show', $post) }}</guid>
        <pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
@if ($post->category)
        <category>{{ $post->category->name }}</category>
@endif
        <description>{{ $post->excerpt }}</description>
        <content:encoded><![CDATA[{!! str_replace(']]>', ']]]]><![CDATA[>', Str::markdown($post->body)) !!}]]></content:encoded>
    </item>
@endforeach
</channel>
</rss>
