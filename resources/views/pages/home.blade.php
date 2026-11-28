@extends('layouts.app')

@section('title', 'Neonbay Arcade')
@section('meta_description', 'Austin arcade play with party rooms, VR bays, and prize counters — every card load, room hold, and tech ticket on one ERP board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Neonbay<br>Arcade</h1>
        <p>Austin arcade play with party rooms, VR bays, and prize counters — every card load, room hold, and tech ticket on one ERP board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a party room</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore arcade services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Neonbay offers play cards, party rooms, VR bays, group events, prize redemption, and cabinet tech service across Austin and South Metro.</p>
        <div class="grid-3">
            @foreach([
                ['play-card-load','Play Card Load','Balances tracked per guest.','https://images.unsplash.com/photo-1511882150382-421056c89033?auto=format&fit=crop&w=1600&q=80'],
                ['party-room-booking','Party Room Booking','Timed rooms with host scripts.','https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80'],
                ['vr-bay-session','VR Bay Session','Reserved headsets, cleaned between.','https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin plays at Neonbay</h2>
        <p class="lede">An entertainment center that treats cabinets, cards, and party timers as one system — not three apps at the desk.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cabinets that stay online</h3>
                <p>Tech tickets attach to the floor map.</p>
            </div>
            <div class="panel">
                <h3>Party rooms on a clock</h3>
                <p>Start times sync kitchen and host staff.</p>
            </div>
            <div class="panel">
                <h3>ERP prize counter</h3>
                <p>Ticket values and stock share one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Neonbay ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>410</strong> Cards loaded</div>
                    <div class="metric"><strong>$36k</strong> Week revenue</div>
                    <div class="metric"><strong>8</strong> Parties booked</div>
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
