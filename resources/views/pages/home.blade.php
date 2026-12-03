@extends('layouts.app')
@section('title', 'Nimbushall')
@section('meta_description', 'In Paris, Nimbushall runs Convenience Store as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Local business</p>
<h1>Convenience Store</h1>
<p>In Paris, Nimbushall runs Convenience Store as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbushall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbushall keeps</h2>
<p class="lede">These six books are the operating record for Convenience Store. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Convenience Store</h3><p>Job title, Booked for, Charge, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Convenience Store</h3><p>Account, Phone, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbushall</h3><p>Currency, Late fee, Approved, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Phone, Station, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Convenience Store</h3><p>Supplier contact, Quality ok, Ships from, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbushall</h3><p>Witness, Cost impact, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbushall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@convenience-store-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@convenience-store-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
