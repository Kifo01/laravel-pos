@extends('layouts.app')

@section('title', 'Home | Northstar POS')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Point of sale</p>
            <h1>Northstar POS</h1>
            <p class="page-intro">A simple workspace for customer and staff account records.</p>
        </div>
    </section>

    <section class="summary-grid" aria-label="Account sections">
        <a class="summary-item" href="{{ route('customers.index') }}">
            <span class="summary-label">Directory</span>
            <strong>Customer Accounts</strong>
            <span>View customer contact information</span>
        </a>
        <a class="summary-item" href="{{ route('users.index') }}">
            <span class="summary-label">Administration</span>
            <strong>User Accounts</strong>
            <span>View staff names, usernames, and roles</span>
        </a>
    </section>

    <section class="welcome-copy">
        <h2>Welcome</h2>
        <p>Use the navigation above to browse the four pages in this POS foundation.</p>
    </section>
@endsection
