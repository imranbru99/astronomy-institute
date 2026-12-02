@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Astronwell offers Observational Skills Diagnostic, Celestial Mechanics Coaching, Star Catalog Literacy Block, California Blvd Observatory Lab, Astronomy Research Cohort, and Observatory Director Progress Review across Pasadena, Altadena, South Pasadena, Glendale & San Gabriel Valley.</p>
        <div class="grid-3">
            @foreach([
                ['observational-skills-diagnostic','Observational Skills Diagnostic','https://images.unsplash.com/photo-1462331944095-4e77f547ed46?auto=format&fit=crop&w=1600&q=80'],
                ['celestial-mechanics-coaching','Celestial Mechanics Coaching','https://images.unsplash.com/photo-1419247357477-20d4d24d4af4?auto=format&fit=crop&w=1600&q=80'],
                ['star-catalog-literacy-block','Star Catalog Literacy Block','https://images.unsplash.com/photo-1446776877081-d28269c5b52d?auto=format&fit=crop&w=1600&q=80'],
                ['california-blvd-observatory-lab','California Blvd Observatory Lab','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1600&q=80'],
                ['astronomy-research-cohort','Astronomy Research Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['observatory-director-progress-review','Observatory Director Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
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
