@extends('front_end.template.layout')

@section('title', 'Page Not Found')

@section('content')
    <div class="text-center py-10">
        <h1 class="text-5xl font-bold text-red-600">404</h1>
        <p class="text-lg mt-4">
            {{ $message ?? "Oops! The page you're looking for doesn't exist." }}
        </p>
        <a href="{{ url('/') }}" class="mt-6 inline-block text-blue-600 underline">Go back to Home</a>
    </div>
@endsection
