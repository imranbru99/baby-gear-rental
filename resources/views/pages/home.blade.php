@extends('layouts.app')

@section('title', 'Nestloan Baby Gear')
@section('meta_description', 'Rent clean strollers, cribs, and travel kits for Denver trips — delivery windows, sanitation logs, and ERP-tracked returns from hotel lobby to home porch.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nestloan<br>Baby Gear</h1>
        <p>Rent clean strollers, cribs, and travel kits for Denver trips — delivery windows, sanitation logs, and ERP-tracked returns from hotel lobby to home porch.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve gear for your trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse rental catalog</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestloan rents travel strollers, pack-n-plays, high chairs, breast-pump kits, and hotel delivery packages across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['travel-stroller-rental','Travel Stroller Rental','Sanitized strollers with timed delivery.','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80'],
                ['pack-n-play-crib','Pack-n-Play / Crib','Sleep gear for hotels and guest rooms.','https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1600&q=80'],
                ['hotel-delivery-package','Hotel Delivery Package','Lobby drop-offs synced to check-in.','https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why parents choose Nestloan</h2>
        <p class="lede">Rental ops who treat sanitation, sizing, and delivery slots as one system — not a last-minute Facebook handoff.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sanitized kits</h3>
                <p>Every return gets a logged clean cycle before the next booking.</p>
            </div>
            <div class="panel">
                <h3>Hotel + home delivery</h3>
                <p>Airport hotels and residential porches share the same schedule board.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>SKU availability, deposits, and damage notes stay visible for staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nestloan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>128</strong> Active rentals</div>
                    <div class="metric"><strong>$62k</strong> Pipeline</div>
                    <div class="metric"><strong>410</strong> Gear units</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
