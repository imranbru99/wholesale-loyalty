@extends('layouts.app')
@section('title', 'Pioneerdock')
@section('meta_description', 'Wholesale Loyalty at Pioneerdock is how a Taipei warehouse opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Wholesale</p>
<h1>Wholesale Loyalty</h1>
<p>Wholesale Loyalty at Pioneerdock is how a Taipei warehouse opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Loyalty. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Loyalty</h3><p>Member code, Points, Last visit, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Loyalty</h3><p>Account, Contact, Location, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerdock</h3><p>Reference, Currency, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Phone, Hired, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Loyalty</h3><p>Tax number, Currency, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerdock</h3><p>Owner, Location, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-loyalty.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-loyalty.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
