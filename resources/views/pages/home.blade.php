@extends('layouts.app')

@section('title', 'Huddle')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Huddle</h1>
        <p>Huddle is a short team note: the decision, who was there, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Huddles</a>
        </div>
        <ul><li><strong>Decision</strong> — stored on each Team Collaboration record.</li><li><strong>Who</strong> — stored on each Team Collaboration record.</li><li><strong>Date</strong> — stored on each Team Collaboration record.</li><li><strong>Detail</strong> — stored on each Team Collaboration record.</li></ul>
    </div>
</section>
@endsection
