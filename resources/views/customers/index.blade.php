@extends('layouts.app')

@section('title', 'Customer Accounts | Northstar POS')

@section('content')
    <section class="page-heading page-heading--compact">
        <div>
            <p class="eyebrow">Directory</p>
            <h1>Customer Accounts</h1>
            <p class="page-intro">Contact details for {{ count($customers) }} customers.</p>
        </div>
        <span class="record-count">{{ count($customers) }} records</span>
    </section>

    <section class="table-section" aria-labelledby="customer-list-title">
        <div class="section-heading">
            <div><p class="eyebrow">Customer list</p><h2 id="customer-list-title">Account directory</h2></div>
            <span class="data-note">Sample records</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Customer</th><th scope="col">Email address</th><th scope="col">Phone number</th></tr></thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td data-label="Customer">{{ $customer['full_name'] }}</td>
                            <td data-label="Email"><a href="mailto:{{ $customer['email'] }}">{{ $customer['email'] }}</a></td>
                            <td data-label="Phone">{{ $customer['phone'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
