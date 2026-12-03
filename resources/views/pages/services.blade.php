@extends('layouts.app')
@section('title', 'Spa Booking')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Willowmill\'s Spa Booking is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Spa Booking</h3><p>Folio, Room, Reference, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Spa Booking</h3><p>Guest, Folio, Nights, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowmill</h3><p>Money record, Net, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Person, Hired, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Spa Booking</h3><p>Supplier, Lead days, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowmill</h3><p>Entry, Closed, Severity, Witness</p></div></a></div>
</div></section>
@endsection
