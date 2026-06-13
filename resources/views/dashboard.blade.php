@extends('layouts.app')
@section('title', 'Dashboard – Deep Escorts')

@push('styles')
<style>
    .private-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px 20px 80px;
    }
    .page-title {
        font-size: 28px;
        font-weight: 900;
        color: var(--text);
        margin-bottom: 24px;
        letter-spacing: -0.5px;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: #fff;
        border-radius: 16px;
        border: 1.5px solid var(--border);
        padding: 24px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .stat-val { font-size: 32px; font-weight: 900; color: var(--orange); margin-bottom: 4px; }
    .stat-label { font-size: 13px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; }

    .welcome-card {
        background: var(--orange);
        color: #fff;
        padding: 40px;
        border-radius: 20px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 30px;
    }
    .welcome-text h1 { font-size: 24px; font-weight: 900; margin-bottom: 8px; }
    .welcome-text p { opacity: 0.8; font-size: 15px; font-weight: 600; }

    .action-row {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }
    .btn-dash {
        padding: 14px 30px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .btn-dash.primary { background: var(--orange); color: #fff; border: none; }
    .btn-dash.secondary { background: #fff; color: var(--text); border: 1.5px solid var(--border); }
    .btn-dash:hover { transform: translateY(-2px); }

    @media (max-width: 600px) {
        .welcome-card { flex-direction: column; text-align: center; padding: 30px 20px; }
    }
</style>
@endpush

@section('content')
<div class="private-container">
    <div class="welcome-card">
        <div style="font-size: 60px;">🐼</div>
        <div class="welcome-text">
            <h1>Welcome back, {{ auth()->user()->name }}!</h1>
            <p>Manage your ads, track performance, and reach more customers.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-val">{{ \App\Models\Ad::where('user_id', auth()->id())->where('status', 'active')->count() }}</div>
            <div class="stat-label">Active Ads</div>
        </div>
        <div class="stat-card">
            <div class="stat-val">{{ \App\Models\Ad::where('user_id', auth()->id())->sum('views_count') }}</div>
            <div class="stat-label">Total Views</div>
        </div>
        <div class="stat-card">
            <div class="stat-val">{{ \App\Models\Ad::where('user_id', auth()->id())->sum('contact_clicks') }}</div>
            <div class="stat-label">Contact Clicks</div>
        </div>
    </div>

    <div class="action-row">
        <a href="{{ route('ads.create') }}" class="btn-dash primary">
            <span>+</span> Post New Ad
        </a>
        <a href="{{ route('ads.index') }}" class="btn-dash secondary">
            📋 Manage My Ads
        </a>
        <a href="{{ route('profile.billing') }}" class="btn-dash secondary">
            🧾 Billing History
        </a>
    </div>
</div>
@endsection