@extends('layouts.app')

@section('title', 'Spendline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Spendline</h1>
        <p>Spendline compares a planned amount with what you actually spent in one envelope.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Budget</a>
        </div>
        <ul><li><strong>Envelope</strong> — stored on each Budget Tracker record.</li><li><strong>Planned</strong> — stored on each Budget Tracker record.</li><li><strong>Spent</strong> — stored on each Budget Tracker record.</li><li><strong>Month</strong> — stored on each Budget Tracker record.</li><li><strong>Note</strong> — stored on each Budget Tracker record.</li></ul>
    </div>
</section>
@endsection
