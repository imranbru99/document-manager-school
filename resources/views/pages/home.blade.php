@extends('layouts.app')
@section('title', 'Stoneroom')
@section('meta_description', 'In Penang, Stoneroom runs Document Manager School as the daily book of the campus, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Education</p>
<h1>Document Manager School</h1>
<p>In Penang, Stoneroom runs Document Manager School as the daily book of the campus, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stoneroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stoneroom keeps</h2>
<p class="lede">These six books are the operating record for Document Manager School. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Document Manager School</h3><p>Learner code, Course, Session date, Present</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Document Manager School</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stoneroom</h3><p>Reference, Receipt sent, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Phone, Active, Skill, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Document Manager School</h3><p>Supplier contact, Quality ok, Ships from, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stoneroom</h3><p>Owner, Follow up, Severity, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stoneroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@document-manager-school.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@document-manager-school.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
