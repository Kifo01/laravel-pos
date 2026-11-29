@extends('layouts.app')

@section('title', 'About | Northstar POS')

@section('content')
    <section class="page-heading page-heading--compact">
        <div>
            <p class="eyebrow">Project information</p>
            <h1>About Northstar POS</h1>
            <p class="page-intro">A four-page point-of-sale foundation built with Laravel.</p>
        </div>
    </section>

    <section class="about-content">
        <h2>About this application</h2>
        <p>This project demonstrates Laravel routes, controllers, and Blade views. The customer and staff directories use sample arrays as their temporary data source.</p>
        <dl class="about-details">
            <div><dt>Developer</dt><dd>Virgilio Marquez Jr.</dd></div>
            <div><dt>Framework</dt><dd>Laravel</dd></div>
            <div><dt>Application</dt><dd>Northstar POS</dd></div>
        </dl>
    </section>
@endsection
