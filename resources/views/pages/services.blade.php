@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meridian offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Providence, Cranston, Warwick, Pawtucket & Rhode Island.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','https://images.unsplash.com/photo-1556761172-b413597ac06d?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research','Graduate Research','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['housing-registrar','Housing & Registrar','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-education','Continuing Education','https://images.unsplash.com/photo-1516321318823-4f48c28f0a0d?auto=format&fit=crop&w=1600&q=80'],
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
