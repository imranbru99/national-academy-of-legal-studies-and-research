@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nalsarlane offers Justice City Skills Diagnostic, Legal Empirical Methods Coaching, Statute & Case Review Block, Shameerpet Lab Studio, Graduate Legal Studies Cohort, and Dean Progress Review across Hyderabad, Secunderabad, Gachibowli, Shamshabad & Greater Telangana.</p>
        <div class="grid-3">
            @foreach([
                ['justice-city-skills-diagnostic','Justice City Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['legal-empirical-methods-coaching','Legal Empirical Methods Coaching','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['statute-case-review-block','Statute & Case Review Block','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['shameerpet-lab-studio','Shameerpet Lab Studio','https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-legal-studies-cohort','Graduate Legal Studies Cohort','https://images.unsplash.com/photo-1528164343709-0636f72af76f?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
