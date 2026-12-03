@extends('layouts.app')
@section('title', 'Quietwest')
@section('meta_description', 'Open Quietwest when the desk in Sydney needs Partner Manager handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Local business</p>
<h1>Partner Manager</h1>
<p>Open Quietwest when the desk in Sydney needs Partner Manager handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietwest keeps</h2>
<p class="lede">These six books are the operating record for Partner Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Partner Manager</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Partner Manager</h3><p>Account, Phone, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietwest</h3><p>Money record, Payer, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Person, Role title, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Partner Manager</h3><p>Supplier, Item, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietwest</h3><p>Entry, Time, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@partner-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@partner-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
