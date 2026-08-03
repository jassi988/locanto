@extends('layouts.app')
@section('title', 'My Ads – Deep Escorts')

@push('styles')
<style>
    /* ── PRIVATE AREA LAYOUT ── */
    .private-container { display: flex; min-height: 100vh; background: #F7F7FF; }

    /* Sidebar */
    .sidebar { width: 240px; background: #fff; border-right: 1px solid var(--border); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; flex-shrink: 0; }
    .sidebar-header { padding: 24px; border-bottom: 1px solid #eee; }
    .sidebar-logo { font-size: 18px; font-weight: 900; color: var(--purple); text-decoration: none; }
    .sidebar-logo span { color: #8f83f7; }
    .sidebar-nav { flex: 1; padding: 16px 0; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 24px; color: var(--text); text-decoration: none; font-weight: 700; font-size: 14px; transition: all 0.2s; }
    .nav-item:hover { background: var(--purple-bg); color: var(--purple); }
    .nav-item.active { background: var(--purple); color: #fff; border-right: 3px solid var(--purple-dark); }
    .nav-icon { width: 20px; text-align: center; }

    /* Main Content */
    .main-content { flex: 1; min-width: 0; display: flex; flex-direction: column; }

    /* Sticky Header */
    .sticky-header { position: sticky; top: 0; background: #fff; border-bottom: 1px solid #e0e0e0; padding: 12px 32px; display: flex; justify-content: space-between; align-items: center; z-index: 1000; height: 64px; }
    .header-left { display: flex; align-items: center; gap: 12px; }
    .header-right { display: flex; align-items: center; gap: 20px; }

    .btn-post-ad { background: var(--purple); color: #fff; border: none; padding: 8px 18px; border-radius: 8px; font-weight: 800; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 6px; }
    .icon-btn { color: #777; cursor: pointer; position: relative; display: flex; align-items: center; }
    .badge { position: absolute; top: -5px; right: -5px; background: var(--danger); color: #fff; font-size: 10px; padding: 2px 5px; border-radius: 10px; border: 2px solid #fff; }

    /* Account Dropdown */
    .account-dropdown { position: relative; display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 4px; border-radius: 8px; transition: background 0.2s; }
    .account-dropdown:hover { background: #f0f0f5; }
    .avatar { width: 32px; height: 32px; border-radius: 50%; background: #eee; object-fit: cover; }
    .dropdown-menu { position: absolute; top: 100%; right: 0; width: 240px; background: #fff; border: 1px solid #e0e0e0; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); display: none; margin-top: 10px; padding: 8px 0; z-index: 1100; }
    .account-dropdown:hover .dropdown-menu { display: block; }
    .dropdown-header { padding: 12px 20px; border-bottom: 1px solid #eee; margin-bottom: 8px; }
    .dropdown-user-name { font-weight: 800; font-size: 14px; color: var(--text); }
    .dropdown-user-email { font-size: 12px; color: var(--muted); }
    .dropdown-item { display: flex; align-items: center; gap: 12px; padding: 10px 20px; color: var(--text); text-decoration: none; font-size: 13px; font-weight: 700; }
    .dropdown-item:hover { background: var(--purple-bg); color: var(--purple); }
    .dropdown-divider { height: 1px; background: #eee; margin: 8px 0; }

    /* My Ads Tabs */
    .content-wrapper { padding: 32px; flex: 1; }
    .ads-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; }
    .tab-nav { display: flex; gap: 32px; border-bottom: 2px solid #e0e0e0; padding-bottom: 0; }
    .tab-link { color: var(--muted); text-decoration: none; font-weight: 700; font-size: 15px; padding-bottom: 12px; position: relative; white-space: nowrap; }
    .tab-link.active { color: var(--purple); }
    .tab-link.active::after { content: ''; position: absolute; bottom: -2px; left: 0; right: 0; height: 3px; background: var(--purple); }
    .count { font-size: 11px; background: #eee; padding: 2px 8px; border-radius: 10px; color: #666; margin-left: 4px; font-weight: 900; }
    .tab-link.active .count { background: var(--purple); color: #fff; }

    /* Ad Cards */
    .ad-list { display: grid; gap: 16px; }
    .ad-card-p { background: #fff; border-radius: 12px; border: 1px solid #eef0f5; padding: 16px; display: flex; gap: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.02); }
    .ad-img-p { width: 120px; height: 120px; border-radius: 8px; background: #f9f9fc; object-fit: cover; flex-shrink: 0; }
    .ad-body-p { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: space-between; }
    .ad-title-p { font-size: 17px; font-weight: 800; color: var(--text); margin-bottom: 4px; }
    .ad-loc-p { font-size: 13px; color: var(--muted); margin-bottom: 8px; }
    .ad-meta-p { display: flex; gap: 15px; font-size: 12px; color: var(--muted); flex-wrap: wrap; }
    .ad-actions-p { display: flex; gap: 10px; }
    .btn-action { padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; border: 1.5px solid var(--border); background: #fff; color: var(--text); text-decoration: none; cursor: pointer; transition: 0.2s;}
    .btn-action:hover { border-color: var(--purple); color: var(--purple); background: var(--purple-bg); }
    .btn-action.primary { background: var(--purple); border-color: var(--purple); color: #fff; }
    .btn-action.primary:hover { background: var(--purple-dark); color: #fff; border-color: var(--purple-dark); }

    /* ============================================================ */
    /* RESPONSIVE / COMPACT MOBILE                                   */
    /* ============================================================ */
    @media (max-width: 900px) {
        .sidebar { display: none; }
        .sticky-header { padding: 12px 16px; }
    }

    @media (max-width: 640px) {
        .content-wrapper { padding: 14px 12px 24px; }

        /* Header row: title left, "post ad" compact on right, stacked tighter */
        .ads-header { margin-bottom: 14px; align-items: center; }

        /* Tabs: horizontally scrollable pill strip instead of wide spaced links */
        .tab-nav {
            gap: 6px;
            border-bottom: none;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 2px 2px 8px;
            margin: 0 -12px 10px;
            padding-left: 12px;
            padding-right: 12px;
        }
        .tab-nav::-webkit-scrollbar { display: none; }
        .tab-link {
            font-size: 12.5px;
            padding: 7px 12px;
            background: #fff;
            border: 1px solid #e6e6f0;
            border-radius: 20px;
            flex-shrink: 0;
        }
        .tab-link.active { background: var(--purple); color: #fff; border-color: var(--purple); }
        .tab-link.active::after { display: none; }
        .count { background: rgba(0,0,0,0.06); color: inherit; margin-left: 5px; }
        .tab-link.active .count { background: rgba(255,255,255,0.25); color: #fff; }

        .ad-list { gap: 10px; }

        /* Compact card: smaller square thumb, tighter type, actions wrap full-width */
        .ad-card-p {
            padding: 10px;
            gap: 12px;
            border-radius: 10px;
            align-items: flex-start;
        }
        .ad-img-p { width: 72px; height: 72px; border-radius: 8px; }
        .ad-title-p { font-size: 14px; line-height: 1.3; margin-bottom: 2px; }
        .ad-loc-p { font-size: 11.5px; margin-bottom: 4px; }
        .ad-meta-p { gap: 8px 10px; font-size: 10.5px; }
        .ad-body-p { gap: 6px; }

        .ad-actions-p { gap: 6px; margin-top: 8px; flex-wrap: wrap; }
        .btn-action { padding: 6px 10px; font-size: 11px; flex: 1; text-align: center; min-width: 0; }

        .btn-post-ad { padding: 7px 12px; font-size: 12px; }
    }

    @media (max-width: 380px) {
        .ad-img-p { width: 60px; height: 60px; }
        .ad-title-p { font-size: 13px; }
        .ad-meta-p { font-size: 10px; gap: 6px 8px; }
        .btn-action { font-size: 10.5px; padding: 6px 8px; }
    }
</style>
@endpush

@section('content')
<div class="private-container">
    {{-- Sidebar --}}
    {{-- <aside class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('home') }}" class="sidebar-logo">DEEPESCORTS<span>|IN</span></a>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-item">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            <a href="{{ route('ads.index') }}" class="nav-item active">
                <span class="nav-icon">📋</span> My Ads
            </a>
            <a href="{{ route('profile.billing') }}" class="nav-item">
                <span class="nav-icon">🧾</span> Billing History
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">⚙️</span> Settings
            </a>
        </nav>
        <div style="padding: 20px; border-top: 1px solid #eee;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background:none; border:none; width:100%; text-align:left; cursor:pointer;" class="nav-item">
                    <span class="nav-icon">🚪</span> Logout
                </button>
            </form>
        </div>
    </aside> --}}

    {{-- Main Area --}}
    <main class="main-content">
       

        <div class="content-wrapper">
            {{-- Tabs --}}
            <div class="ads-header">
                <nav class="tab-nav">
                    <a href="{{ route('ads.index', ['status' => 'active']) }}" class="tab-link {{ $status === 'active' || $status === 'all' ? 'active' : '' }}">
                        Active <span class="count">{{ \App\Models\Ad::where('user_id', auth()->id())->where('status', 'active')->count() }}</span>
                    </a>
                    <a href="{{ route('ads.index', ['status' => 'draft']) }}" class="tab-link {{ $status === 'draft' ? 'active' : '' }}">
                        Draft <span class="count">{{ \App\Models\Ad::where('user_id', auth()->id())->where('status', 'draft')->count() }}</span>
                    </a>
                    <a href="{{ route('ads.index', ['status' => 'promoted']) }}" class="tab-link {{ $status === 'promoted' ? 'active' : '' }}">
                        Promoted <span class="count">{{ \App\Models\Ad::where('user_id', auth()->id())->where('is_promoted', true)->count() }}</span>
                    </a>
                    <a href="{{ route('ads.index', ['status' => 'paused']) }}" class="tab-link {{ $status === 'paused' ? 'active' : '' }}">
                        Paused <span class="count">{{ \App\Models\Ad::where('user_id', auth()->id())->where('status', 'paused')->count() }}</span>
                    </a>
                    <a href="{{ route('ads.index', ['status' => 'expired']) }}" class="tab-link {{ $status === 'expired' ? 'active' : '' }}">
                        Expired <span class="count">{{ \App\Models\Ad::where('user_id', auth()->id())->where('status', 'expired')->count() }}</span>
                    </a>
                </nav>
            </div>

            {{-- Ad List --}}
            <div class="ad-list">
                @forelse($ads as $ad)
                    <div class="ad-card-p">
                        <img src="{{ $ad->coverImage ? asset('storage/'.$ad->coverImage->thumbnail_path) : 'https://via.placeholder.com/120?text=No+Image' }}" class="ad-img-p">
                        <div class="ad-body-p">
                            <div>
                                <div class="ad-title-p">{{ $ad->title }}</div>
                                <div class="ad-loc-p">📍 {{ $ad->district?->name }}, {{ $ad->district?->state?->name }}</div>
                                <div class="ad-meta-p">
                                    <span>👁️ {{ $ad->views_count }} views</span>
                                    <span>📞 {{ $ad->contact_clicks }} clicks</span>
                                    <span>📅 Expired: {{ $ad->expires_at?->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="ad-actions-p">
                                <a href="{{ route('ads.edit', $ad) }}" class="btn-action">Edit Ad</a>
                                @if($ad->status === 'active')
                                    <form action="{{ route('ads.pause', $ad) }}" method="POST">@csrf<button type="submit" class="btn-action">Pause</button></form>
                                @elseif($ad->status === 'paused')
                                    <form action="{{ route('ads.resume', $ad) }}" method="POST">@csrf<button type="submit" class="btn-action">Resume</button></form>
                                @endif
                                <a href="{{ route('ads.show', $ad) }}" class="btn-action primary">View Live</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 60px; color: #888;">
                        <div style="font-size: 40px; margin-bottom: 10px;">📋</div>
                        <p>No ads found in this category.</p>
                        <a href="{{ route('ads.create') }}" style="color: var(--orange); font-weight: 700; text-decoration: none;">Post your first ad now</a>
                    </div>
                @endforelse
            </div>

            <div style="margin-top: 24px;">
                {{ $ads->appends(request()->query())->links() }}
            </div>
        </div>
    </main>
</div>
@endsection