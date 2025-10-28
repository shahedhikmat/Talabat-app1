@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">اكتشف المطاعم</h1>

    <div class="row">
        @foreach ($restaurants as $restaurant)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if ($restaurant->image)
                        <img src="{{ asset('storage/' . $restaurant->image) }}" class="card-img-top" alt="{{ $restaurant->name }}">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $restaurant->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($restaurant->description, 50) }}</p>

                        <div class="mt-auto">
                            <a href="{{ route('restaurants.show', $restaurant) }}" class="btn btn-primary btn-block">
                                تصفح قائمة المطاعم
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
