<div class="col-6 col-md-4 col-lg-2">
    <div class="zn-card">
        <div class="zn-card-img-wrapper">
            <a href="{{route('show', ['id'=>$anime['mal_id']] )}}">
                <img alt="Manga Cover" class="zn-card-img" data-alt="vibrant manga cover of a cyberpunk city with a girl looking at neon skyscrapers, intense blue and magenta palette" src="{{$anime['images']['jpg']['image_url']}}"/>
                <div class="zn-card-overlay">
                    <span class="zn-card-meta">{{$anime['genres'][0]['name']}}</span>
                    <h3 class="zn-card-title">{{$anime['title']}}</h3>
                </div>
            </a>
        </div>
    </div>
</div>
