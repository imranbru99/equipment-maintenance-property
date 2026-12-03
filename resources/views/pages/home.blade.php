@extends('layouts.app')
@section('title', 'Ridgetable')
@section('meta_description', 'Equipment Maintenance Property at Ridgetable is how a Nairobi portfolio opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Real estate</p>
<h1>Equipment Maintenance Property</h1>
<p>Equipment Maintenance Property at Ridgetable is how a Nairobi portfolio opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgetable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgetable keeps</h2>
<p class="lede">These six books are the operating record for Equipment Maintenance Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Equipment Maintenance Property</h3><p>Property code, Address, Price or rent, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Equipment Maintenance Property</h3><p>Account, Contact, Credit ok, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgetable</h3><p>Currency, Late fee, Money note, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Station, Skill, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Equipment Maintenance Property</h3><p>Supplier, Item, Supplier SKU, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgetable</h3><p>Entry, Happened, Time, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgetable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@equipment-maintenance-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@equipment-maintenance-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
