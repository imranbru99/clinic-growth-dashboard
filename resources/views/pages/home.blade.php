@extends('layouts.app')
@section('title', 'Riverandco')
@section('meta_description', 'Riverandco\'s Clinic Growth Dashboard is the healthcare record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Healthcare</p>
<h1>Clinic Growth Dashboard</h1>
<p>Riverandco\'s Clinic Growth Dashboard is the healthcare record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Growth Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Growth Dashboard</h3><p>Chart, Clinician, Fee, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Growth Dashboard</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverandco</h3><p>Currency, Money note, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Phone, Hours this week, Station, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Growth Dashboard</h3><p>Supplier SKU, Last cost, Supplier contact, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverandco</h3><p>Next step, Time, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-growth-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-growth-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
