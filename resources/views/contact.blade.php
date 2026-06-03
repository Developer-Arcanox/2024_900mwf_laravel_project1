@extends("layouts.master")

@section("title", "Contact Us")

@section("css")
    <link rel="stylesheet" href="utils/css/contact.css">
@endsection

@section("content")
<div class="container">
    <h1>Contact Us</h1>

    <form>
        <input type="text" placeholder="Enter Name">

        <input type="email" placeholder="Enter Email">

        <textarea rows="5" placeholder="Enter Message"></textarea>

        <button type="submit">Send Message</button>
    </form>
</div>
@endsection
