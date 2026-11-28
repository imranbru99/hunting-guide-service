@extends('layouts.app')

@section('title', 'Ridgecall Outfitters')
@section('meta_description', 'Guided elk, mule deer, and upland hunts across western Montana — scouting, lodge nights, pack-out, and ERP-tracked gear from deposit to tag check.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgecall<br>Outfitters</h1>
        <p>Guided elk, mule deer, and upland hunts across western Montana — scouting, lodge nights, pack-out, and ERP-tracked gear from deposit to tag check.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a hunt consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View guided hunts</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgecall runs guided elk and mule deer hunts, upland bird days, drop camps, scouting packages, and lodge logistics across western Montana.</p>
        <div class="grid-3">
            @foreach([
                ['elk-guided-hunt','Elk Guided Hunt','Unit-matched multi-day elk trips with pack-out support.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['mule-deer-hunt','Mule Deer Hunt','Glass-and-stalk packages with wind-aware plans.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
                ['upland-bird-day','Upland Bird Day','Shorter guided bird days with dog-friendly routes.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why hunters book Ridgecall</h2>
        <p class="lede">Local guides who treat unit knowledge, weather windows, and gear logistics as one system — not last-minute truck chaos.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Unit-first planning</h3>
                <p>We match season dates, access, and physical pace before quoting so expectations match the mountain.</p>
            </div>
            <div class="panel">
                <h3>Lodge + field sync</h3>
                <p>Meals, bunks, radio checks, and pack-outs live on the same job record as invoices.</p>
            </div>
            <div class="panel">
                <h3>ERP-run trips</h3>
                <p>Deposits, gear kits, and guide days stay visible for clients and outfitter staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgecall ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active trips</div>
                    <div class="metric"><strong>$184k</strong> Pipeline</div>
                    <div class="metric"><strong>36</strong> Gear kits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
