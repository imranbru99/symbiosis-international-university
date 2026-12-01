@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Symbiosislane offers Lavale Scholar Skills Diagnostic, Interdisciplinary Methods Coaching, Global Affairs Review Block, Symbiosis Hill Lab Studio, Graduate Pune Cohort, and Mentor Progress Review across Pune, Lavale, Hinjewadi, Pimpri-Chinchwad & Pune Metro.</p>
        <div class="grid-3">
            @foreach([
                ['lavale-scholar-skills-diagnostic','Lavale Scholar Skills Diagnostic','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['interdisciplinary-methods-coaching','Interdisciplinary Methods Coaching','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
                ['global-affairs-review-block','Global Affairs Review Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['symbiosis-hill-lab-studio','Symbiosis Hill Lab Studio','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-pune-cohort','Graduate Pune Cohort','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-progress-review','Mentor Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
