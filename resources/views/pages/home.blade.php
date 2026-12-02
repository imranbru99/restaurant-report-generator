@extends('layouts.app')
@section('title', 'Anchordesk')
@section('meta_description', 'Anchordesk\'s Restaurant Report Generator is the restaurant record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Restaurant</p>
<h1>Restaurant Report Generator</h1>
<p>Anchordesk\'s Restaurant Report Generator is the restaurant record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchordesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchordesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Report Generator. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Report Generator</h3><p>Ticket, Table, Covers, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Report Generator</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchordesk</h3><p>Money record, Net, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Person, Phone, Review, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Report Generator</h3><p>Supplier, Lead days, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchordesk</h3><p>Entry, Closed, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchordesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-report-generator.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-report-generator.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
