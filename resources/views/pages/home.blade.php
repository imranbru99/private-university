@extends('layouts.app')

@section('title', 'Meridian Private University')
@section('meta_description', 'Meridian layers selective admissions, seminar-style undergraduate programs, graduate research studios, student services, residential life, and executive continuing ed on one private-campus ERP — so merit aid, housing, and adviser letters stay synchronized.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Meridian<br>Private University</h1>
        <p>Meridian layers selective admissions, seminar-style undergraduate programs, graduate research studios, student services, residential life, and executive continuing ed on one private-campus ERP — so merit aid, housing, and adviser letters stay synchronized.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a private admissions interview</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore private degree tracks</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meridian offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Providence, Cranston, Warwick, Pawtucket & Rhode Island.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1556761172-b413597ac06d?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','Majors with shared degree maps.','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','Aid, wellness, and career desks.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Rhode Island families choose Meridian</h2>
        <p class="lede">A private campus where admissions committees, faculty mentors, student services, and residential staff read the same student timeline — not parallel spreadsheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Selective admissions with audit trails</h3>
                <p>Interview notes and portfolio reviews attach to application records committees can revisit.</p>
            </div>
            <div class="panel">
                <h3>Mentor-led programs on one degree map</h3>
                <p>Undergraduate seminars and graduate studios log outcomes registrars use for clearance.</p>
            </div>
            <div class="panel">
                <h3>Residential life synced to student services</h3>
                <p>Housing contracts, meal plans, and wellness referrals share one student profile.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Meridian ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>6,840</strong> Enrolled students</div>
                    <div class="metric"><strong>$21.4M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>410</strong> Applications in committee</div>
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
