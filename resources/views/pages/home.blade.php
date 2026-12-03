@extends('layouts.app')
@section('title', 'Goldentable')
@section('meta_description', 'Goldentable\'s Property Notification is the real estate record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Real estate</p>
<h1>Property Notification</h1>
<p>Goldentable\'s Property Notification is the real estate record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldentable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldentable keeps</h2>
<p class="lede">These six books are the operating record for Property Notification. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Notification</h3><p>Property code, Address, Available, Property state</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Notification</h3><p>Account, Contact, Customer since, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldentable</h3><p>Reference, Chase on, Receipt sent, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Skill, Review, Overtime ok, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Notification</h3><p>Supplier contact, Quality ok, Ships from, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldentable</h3><p>Next step, Closed, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldentable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-notification.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-notification.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
