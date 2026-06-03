@extends("layouts.master")

@section("title", "Home")

@section("css")
    <link rel="stylesheet" href="utils/css/style.css">
@endsection

@section("content")
<div class="hero">
    <h1>Welcome to Our Website</h1>
    <p>Simple, Modern and Elegant Design</p>
    <a href="about.html" class="btn">Explore More</a>
</div>

<div class="cards">
    <div class="card">
        <h3>Modern Design</h3>
        <p>Clean and beautiful user interface.</p>
    </div>

    <div class="card">
        <h3>Responsive</h3>
        <p>Works perfectly on all devices.</p>
    </div>

    <div class="card">
        <h3>Fast</h3>
        <p>Optimized for performance.</p>
    </div>
</div>
@endsection

