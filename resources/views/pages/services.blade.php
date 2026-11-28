@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestloan rents travel strollers, pack-n-plays, high chairs, breast-pump kits, and hotel delivery packages across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['travel-stroller-rental','Travel Stroller Rental','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80'],
                ['pack-n-play-crib','Pack-n-Play / Crib','https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1600&q=80'],
                ['high-chair-kit','High Chair Kit','https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1600&q=80'],
                ['pump-loaner-kit','Pump Loaner Kit','https://images.unsplash.com/photo-1584433144859-1fc3ab64a957?auto=format&fit=crop&w=1600&q=80'],
                ['hotel-delivery-package','Hotel Delivery Package','https://images.unsplash.com/photo-1519689373023-dd07c7988603?auto=format&fit=crop&w=1600&q=80'],
                ['week-bundle','Week Bundle','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
