@extends('layouts.app')

@section('title', 'Daygrid')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Daygrid</h1>
        <p>Daygrid is a slot on today\'s grid: a start time, a label, and whether it happened.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Day</a>
        </div>
        <ul><li><strong>Start</strong> — stored on each Daily Planner record.</li><li><strong>Label</strong> — stored on each Daily Planner record.</li><li><strong>Happened</strong> — stored on each Daily Planner record.</li><li><strong>Note</strong> — stored on each Daily Planner record.</li></ul>
    </div>
</section>
@endsection
