@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearnest Systems delivers whole-home decluttering, closet organization, kitchen pantry resets, home office systems, garage sort-downs, and donation logistics across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['whole-home-declutter','Whole-Home Declutter','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['closet-systems','Closet Systems','https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=1600&q=80'],
                ['kitchen-pantry-reset','Kitchen / Pantry Reset','https://images.unsplash.com/photo-1615876235089-da98cd959c29?auto=format&fit=crop&w=1600&q=80'],
                ['home-office-systems','Home Office Systems','https://images.unsplash.com/photo-1631889993959-41b4e9c6e3c5?auto=format&fit=crop&w=1600&q=80'],
                ['garage-sort-down','Garage Sort-Down','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
                ['donation-logistics','Donation Logistics','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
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
