@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bandspan offers IELTS Prep Admissions, Band Score Track Programs, Speaking Mock Test Labs, Writing Feedback Desk, Student Desk & Registrar, and Continuing IELTS Prep pathways across Vancouver, Burnaby, Richmond, Surrey & Metro Vancouver.</p>
        <div class="grid-3">
            @foreach([
                ['ielts-prep-admissions','IELTS Prep Admissions','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['band-score-track-programs','Band Score Track Programs','https://images.unsplash.com/photo-1606326608606-aa0b62935f2b?auto=format&fit=crop&w=1600&q=80'],
                ['speaking-mock-test-labs','Speaking Mock Test Labs','https://images.unsplash.com/photo-14565130808-6b8e2ab76c76?auto=format&fit=crop&w=1600&q=80'],
                ['writing-feedback-desk','Writing Feedback Desk','https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80'],
                ['student-desk-registrar','Student Desk & Registrar','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-ielts-prep','Continuing IELTS Prep','https://images.unsplash.com/photo-1523580821562-f42f705e392e?auto=format&fit=crop&w=1600&q=80'],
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
