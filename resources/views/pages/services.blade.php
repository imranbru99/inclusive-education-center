@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Allspan offers Inclusive Learner Intake, Universal Math Coaching, Inclusive Literacy Block, Supported Study Lab, Mixed-Ability Cohort, and Care Team Progress Review across Portland, South Portland, Westbrook, Scarborough & Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['inclusive-learner-intake','Inclusive Learner Intake','https://images.unsplash.com/photo-1554080353-a576cf803bda?auto=format&fit=crop&w=1600&q=80'],
                ['universal-math-coaching','Universal Math Coaching','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
                ['inclusive-literacy-block','Inclusive Literacy Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['supported-study-lab','Supported Study Lab','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['mixed-ability-cohort','Mixed-Ability Cohort','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['care-team-progress-review','Care Team Progress Review','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
