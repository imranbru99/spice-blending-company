@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Piperforge provides custom rub development, wholesale seasoning, private-label jars, restaurant house blends, grind-to-order programs, and chef tasting labs across the Gulf Coast.</p>
        <div class="grid-3">
            @foreach([
                ['custom-rub','Custom Rub Development','https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-seasoning','Wholesale Seasoning','https://images.unsplash.com/photo-1506368249639-73a05d4d88b0?auto=format&fit=crop&w=1600&q=80'],
                ['private-label-jar','Private-Label Jars','https://images.unsplash.com/photo-1532336414038-cf19250c5757?auto=format&fit=crop&w=1600&q=80'],
                ['restaurant-house','Restaurant House Blends','https://images.unsplash.com/photo-1606914501449-5a96b6afe5b0?auto=format&fit=crop&w=1600&q=80'],
                ['grind-to-order','Grind-to-Order','https://images.unsplash.com/photo-1596040033229-a0fce0db897c?auto=format&fit=crop&w=1600&q=80'],
                ['chef-tasting-lab','Chef Tasting Lab','https://images.unsplash.com/photo-1516714435131-44d6b64dc6a2?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
