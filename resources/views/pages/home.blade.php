@extends('layouts.app')

@section('title', 'Piperforge Spices')
@section('meta_description', 'Grind specs, rub recipes, and wholesale seasoning for Gulf kitchens — blend sheets chefs can reorder without reinventing heat.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Piperforge<br>Spices</h1>
        <p>Grind specs, rub recipes, and wholesale seasoning for Gulf kitchens — blend sheets chefs can reorder without reinventing heat.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a blend sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View spice programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Piperforge provides custom rub development, wholesale seasoning, private-label jars, restaurant house blends, grind-to-order programs, and chef tasting labs across the Gulf Coast.</p>
        <div class="grid-3">
            @foreach([
                ['custom-rub','Custom Rubs','Grind specs with heat targets.','https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-seasoning','Wholesale','Locked case packs.','https://images.unsplash.com/photo-1506368249639-73a05d4d88b0?auto=format&fit=crop&w=1600&q=80'],
                ['private-label-jar','Private-Label Jars','Artwork and allergen panels.','https://images.unsplash.com/photo-1532336414038-cf19250c5757?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Gulf kitchens choose Piperforge</h2>
        <p class="lede">Blenders who publish grind size and salt percent — so line cooks get the same rub every order.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Grind specs on lock</h3>
                <p>Mesh size and toast notes travel with every recipe.</p>
            </div>
            <div class="panel">
                <h3>Allergen & salt clarity</h3>
                <p>Celery, mustard, and sodium targets are flagged before packing.</p>
            </div>
            <div class="panel">
                <h3>ERP-run raw stock</h3>
                <p>Whole spices, salts, and jars stay visible for grind day.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Piperforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active rubs</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>160</strong> Raw SKUs</div>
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
