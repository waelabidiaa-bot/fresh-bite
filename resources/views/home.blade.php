@extends('layouts.mainlayout')

@section('title', 'Home')

@section('content')

<div class="container mt-5">
    <div class="row g-4">

        @for ($i = 1; $i <= 6; $i++)
            <div class="col-md-4">
                <x-card
                    name="Restaurant {{ $i }}"
                    description="Delicious food made with fresh ingredients."
                    price="9.99"
                    image="img/menu/{{ $i }}.jpg"
                />
            </div>
        @endfor

    </div>
</div>

<div class="reviews">
    
</div>

@endsection