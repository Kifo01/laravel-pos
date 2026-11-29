@extends('layouts.app')

@section('title', 'User Accounts | Northstar POS')

@section('content')
    <section class="page-heading page-heading--compact">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>User Accounts</h1>
            <p class="page-intro">Account overview for {{ count($users) }} staff members.</p>
        </div>
        <span class="record-count">{{ count($users) }} records</span>
    </section>

    <section class="table-section" aria-labelledby="user-list-title">
        <div class="section-heading">
            <div><p class="eyebrow">Staff list</p><h2 id="user-list-title">Team accounts</h2></div>
            <span class="data-note">Sample records</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Username</th><th scope="col">Full name</th><th scope="col">Role</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td data-label="Username"><code>{{ $user['username'] }}</code></td>
                            <td data-label="Full name">{{ $user['full_name'] }}</td>
                            <td data-label="Role"><span class="role-label">{{ $user['role'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
