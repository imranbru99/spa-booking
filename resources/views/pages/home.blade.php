@extends('layouts.app')
@section('title', 'Willowmill')
@section('meta_description', 'Willowmill\'s Spa Booking is the hospitality record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Hospitality</p>
<h1>Spa Booking</h1>
<p>Willowmill\'s Spa Booking is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowmill keeps</h2>
<p class="lede">These six books are the operating record for Spa Booking. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Spa Booking</h3><p>Folio, Room, Reference, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Spa Booking</h3><p>Guest, Folio, Nights, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowmill</h3><p>Money record, Net, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Person, Hired, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Spa Booking</h3><p>Supplier, Lead days, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowmill</h3><p>Entry, Closed, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@spa-booking.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@spa-booking.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
