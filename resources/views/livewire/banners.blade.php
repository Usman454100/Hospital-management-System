<div class="container container-fluide mb-4">
  <link href="/css/frontcard.css" rel="stylesheet">
    <div class="row d-flex justify-content-center">
        <div wire:poll.5s="">
            @foreach($banners as $banner)
                @if($banner->order == 1)
                    <div class="col-md-4 col-lg-4">
                        <div class="card mb-3">
                            <div class="flip-card-inner">
                                <div class="flip-card-front">
                                    <img src="{{ asset('storage/uploads/'.$banner->image) }}" class="card-img" alt="{{ $banner->title }}" 
                                         style="border-radius: 0.75rem; width: 100%; object-fit: cover; height: 250px;">
                                </div>
                                <div class="flip-card-back">
                                    <h5 class="card-title">{{ $banner->title }}</h5>
                                    <p class="card-description">{{ Str::limit($banner->description, 100) }}</p>
                                    <p class="badge"><small>{{ $banner->end_time }}</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($banner->order == 2)
                    <!-- Card Design #4 (Image Overlay) -->
                    <div class="col-md-4 col-lg-4">
                        <div class="card mb-3 shadow rounded-4 h-100 overflow-hidden position-relative">
                            <img src="{{ asset('storage/uploads/' . $banner->image) }}" class="card-img" alt="{{ $banner->title }}" 
                                style="border-radius: 0.75rem; width: 100%; object-fit: cover; height: 250px;">
                    
                            <div class="card__content d-flex flex-column justify-content-center align-items-center">
                                <h5 class="card__title">{{ $banner->title }}</h5>
                                <p class="card__description">{{ Str::limit($banner->description, 100) }}</p>
                                <p class="badge"><small>{{ $banner->end_time }}</small></p>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
