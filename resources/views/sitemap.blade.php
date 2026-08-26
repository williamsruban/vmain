<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($posts as $post)
        <url>
            @if (request()->getHttpHost() === 'www.vnetindia.com')
				 <loc>https/www.vnetindia.com/post/{{ $post->slug }}</loc>
			@else 
				<loc>{{ url('/') }}/post/{{ $post->slug }}</loc>
			@endif
            <lastmod>{{ $post->created_at }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.9</priority>
        </url>
    @endforeach
</urlset>