@extends('layouts.app')

@section('title', 'Fleetspan Maintenance')
@section('meta_description', 'Columbus fleet PM, DOT inspections, and mobile service — unit downtime, parts, and invoices on one ops board managers can trust.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fleetspan<br>Maintenance</h1>
        <p>Columbus fleet PM, DOT inspections, and mobile service — unit downtime, parts, and invoices on one ops board managers can trust.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a fleet PM plan</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fleet services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fleetspan offers preventive maintenance plans, DOT inspections, mobile service, tire programs, upfitting coordination, and downtime reporting for Central Ohio fleets.</p>
        <div class="grid-3">
            @foreach([
                ['preventive-maintenance','Preventive Maintenance','Miles-based PM with staged kits.','https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1600&q=80'],
                ['dot-inspection','DOT Inspection','Defects logged per unit file.','https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=1600&q=80'],
                ['mobile-service','Mobile Service','On-site fixes with parts on the ticket.','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio fleets choose Fleetspan</h2>
        <p class="lede">A maintenance partner that treats PM intervals and downtime as board metrics — not email threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>PM that sticks to miles</h3>
                <p>Intervals follow utilization, not a dusty calendar.</p>
            </div>
            <div class="panel">
                <h3>DOT-ready paperwork</h3>
                <p>Inspection outcomes attach to each unit record.</p>
            </div>
            <div class="panel">
                <h3>ERP downtime board</h3>
                <p>Units in bay, parts on order, and ETAs share one view.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fleetspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>148</strong> Units active</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>7</strong> Down now</div>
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
