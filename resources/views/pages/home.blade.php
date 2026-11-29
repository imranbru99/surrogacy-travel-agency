@extends('layouts.app')

@section('title', 'Kinova Surrogacy Circuits')
@section('meta_description', 'Phoenix surrogacy journeys with match boards, clinic windows, and birth-week holds on one chart - not a brochure that loses the next legal milestone.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kinova<br>Surrogacy Circuits</h1>
        <p>Phoenix surrogacy journeys with match boards, clinic windows, and birth-week holds on one chart - not a brochure that loses the next legal milestone.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a surrogacy journey</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse journey services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kinova provides intake briefs, match-coordination desks, clinic itinerary stacks, legal packet routing, birth-week lodging logistics, and journey-week support across Phoenix surrogacy corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Goals and dates first.','https://images.unsplash.com/photo-1529070538774-18480cc96f47?auto=format&fit=crop&w=1600&q=80'],
                ['match-coordination','Match Coordination','Intro notes before tickets.','https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1600&q=80'],
                ['clinic-itinerary','Clinic Itinerary','Days through birth-week close.','https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix families choose Kinova</h2>
        <p class="lede">A surrogacy travel agency that treats intake briefs, clinic desks, and birth-week logistics as one continuum intended parents can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Match boards that stick</h3>
                <p>Clinic notes and travel windows live with the journey.</p>
            </div>
            <div class="panel">
                <h3>Legal milestones that do not drift</h3>
                <p>Counsel holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run surrogacy ops</h3>
                <p>Journeys, document packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kinova ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Journeys in pipeline</div>
                    <div class="metric"><strong>$1.1M</strong> Booking pipeline</div>
                    <div class="metric"><strong>8</strong> Open intake slots</div>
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
