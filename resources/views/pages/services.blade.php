@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Formlane offers Design Admissions, Design Degree Programs, Studio Lab Access, Portfolio Review Desk, Campus Housing & Registrar, and continuing design education pathways across Brooklyn, Williamsburg, Park Slope, Bushwick & Greater NYC.</p>
        <div class="grid-3">
            @foreach([
                ['design-admissions','Design Admissions','https://images.unsplash.com/photo-1561070791-25200d41794b?auto=format&fit=crop&w=1600&q=80'],
                ['design-degree-programs','Design Degree Programs','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['studio-lab-access','Studio Lab Access','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['portfolio-review-desk','Portfolio Review Desk','https://images.unsplash.com/photo-1583847268969-b962dc3beca1?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1517245386807-bb43fc2e71f0?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-design-education','Continuing Design Education','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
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
