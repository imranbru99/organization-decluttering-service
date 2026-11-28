@extends('layouts.app')

@section('title', 'Clearnest Systems')
@section('meta_description', 'Seattle organization and decluttering with room resets, closet systems, and donation runs — session plans and product kits logged so calm lasts past photo day.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearnest<br>Systems</h1>
        <p>Seattle organization and decluttering with room resets, closet systems, and donation runs — session plans and product kits logged so calm lasts past photo day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a declutter consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore org services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearnest Systems delivers whole-home decluttering, closet organization, kitchen pantry resets, home office systems, garage sort-downs, and donation logistics across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['whole-home-declutter','Whole-Home Declutter','Zones decided with a map.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['closet-systems','Closet Systems','Labeled hanging that lasts.','https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=1600&q=80'],
                ['donation-logistics','Donation Logistics','Bags out, receipts in.','https://images.unsplash.com/photo-1615876235089-da98cd959c29?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Eastside homes choose Clearnest</h2>
        <p class="lede">An organizing team that treats keep/donate decisions, product kits, and follow-up sessions as one household system — not a single tidy afternoon.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Decisions with a map</h3>
                <p>Room plans track zones so sessions do not wander.</p>
            </div>
            <div class="panel">
                <h3>Donation logistics included</h3>
                <p>Bags, pickups, and receipts share the same job timeline.</p>
            </div>
            <div class="panel">
                <h3>Systems in the ERP</h3>
                <p>Kits, invoices, and maintenance visits sit in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>67</strong> Active homes</div>
                    <div class="metric"><strong>$94k</strong> Session pipeline</div>
                    <div class="metric"><strong>14</strong> Sessions week</div>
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
