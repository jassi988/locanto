@extends('layouts.app')
@section('title', 'My Ads – Deep Escorts')

@push('styles')
    <style>
        .ma {
            --p: #5a3df0;
            --navy: #27187e;
            --ink: #1c1650;
            --muted: #6a6590;
            --line: #e7e3f5;
            font-family: 'Urbanist', system-ui, sans-serif;
            color: var(--ink);
        }

        .ma *,
        .ma *::before,
        .ma *::after {
            box-sizing: border-box;
        }

        .ma a {
            color: inherit;
            text-decoration: none;
        }

        .ma-top {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .ma-count {
            margin-right: auto;
            font-size: 20px;
            font-weight: 600;
            color: var(--navy);
        }

        .ma-count b {
            font-weight: 800;
            color: var(--p);
        }

        .ma-search {
            width: 280px;
            max-width: 100%;
            height: 50px;
            padding: 0 18px;
            border: 1.5px solid #d6d9e6;
            border-radius: 14px;
            background: #fff;
            font: inherit;
            font-size: 16px;
            font-weight: 500;
            color: var(--ink);
            outline: 0;
            transition: border-color .15s, box-shadow .15s;
        }

        .ma-search::placeholder {
            color: #8a86a8;
        }

        .ma-search:focus {
            border-color: var(--p);
            box-shadow: 0 0 0 4px rgba(90, 61, 240, .12);
        }

        /* status pills (mobile only — desktop uses the left menu) */
        .ma-tabs {
            display: none;
            gap: 8px;
            overflow-x: auto;
            padding: 2px 0 12px;
            scrollbar-width: none;
        }

        .ma-tabs::-webkit-scrollbar {
            display: none;
        }

        .ma-tabs a {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--line);
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
        }

        .ma-tabs a em {
            font-style: normal;
            min-width: 22px;
            padding: 1px 7px;
            border-radius: 999px;
            background: #eeebf8;
            color: var(--p);
            font-size: 12px;
            font-weight: 800;
            text-align: center;
        }

        .ma-tabs a.on {
            background: var(--p);
            border-color: var(--p);
            color: #fff;
        }

        .ma-tabs a.on em {
            background: rgba(255, 255, 255, .25);
            color: #fff;
        }

        .ma-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .ma-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 6px 22px rgba(60, 40, 160, .07);
            transition: box-shadow .18s;
        }

        .ma-card:hover {
            box-shadow: 0 12px 30px rgba(60, 40, 160, .14);
        }

        .ma-main {
            display: flex;
            gap: 20px;
            padding: 14px;
        }

        .ma-thumb {
            position: relative;
            flex: 0 0 170px;
            height: 170px;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(160deg, #ddd5fb, #cfc6f6);
            display: grid;
            place-items: center;
            color: #8f84c9;
        }

        .ma-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ma-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 4px 4px 0 0;
        }

        .ma-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .ma-title {
            font-size: 21px;
            line-height: 1.35;
            font-weight: 600;
            color: var(--navy);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
        }

        .ma-promo {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            height: 36px;
            padding: 0 16px;
            border-radius: 10px;
            background: var(--p);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .ma-promo.done {
            background: #ece9ff;
            color: var(--p);
        }

        .ma-meta {
            margin: 0;
            font-size: 15px;
            font-weight: 500;
            color: #4a4575;
        }

        .ma-meta b {
            font-weight: 800;
            color: var(--ink);
        }

        .ma-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 16px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--muted);
        }

        .ma-status {
            margin-top: auto;
            align-self: flex-end;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .ma-status i {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: currentColor;
        }

        .st-active {
            color: #1fb85a;
        }

        .st-draft {
            color: #7a7499;
        }

        .st-paused {
            color: #e59a14;
        }

        .st-expired {
            color: #d9455f;
        }

        .ma-acts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 10px;
            padding: 12px 14px 14px;
            border-top: 1px solid var(--line);
        }

        .ma-acts form {
            display: contents;
        }

        .ma-btn {
            height: 46px;
            border: 0;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #7f93a6;
            color: #fff;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .02em;
            cursor: pointer;
            transition: filter .15s, transform .15s;
        }

        .ma-btn:hover {
            filter: brightness(1.08);
            transform: translateY(-1px);
        }

        .ma-btn.pri {
            background: var(--p);
        }

        .ma-btn.ghost {
            background: #ece9ff;
            color: var(--p);
        }

        .ma-empty {
            text-align: center;
            padding: 64px 20px;
            background: #fff;
            border: 1px dashed #cfc7f2;
            border-radius: 22px;
            color: var(--muted);
        }

        .ma-empty svg {
            color: #b4aed3;
        }

        .ma-empty h3 {
            margin: 14px 0 6px;
            font-size: 22px;
            font-weight: 800;
            color: var(--ink);
        }

        .ma-empty a {
            display: inline-flex;
            align-items: center;
            height: 48px;
            margin-top: 18px;
            padding: 0 26px;
            border-radius: 14px;
            background: var(--p);
            color: #fff;
            font-weight: 800;
            text-transform: uppercase;
        }

        .ma-none {
            display: none;
            text-align: center;
            padding: 40px 0;
            color: var(--muted);
            font-weight: 600;
        }

        .ma-pager {
            margin-top: 24px;
        }

        @media (max-width: 860px) {
            .ma {
                padding: 14px 12px 28px;
            }

            .ma-tabs {
                display: flex;
            }

            .ma-top {
                gap: 10px;
                margin-bottom: 14px;
            }

            .ma-count {
                flex: 1 0 100%;
                font-size: 16px;
            }

            .ma-search {
                width: 100%;
                height: 46px;
                font-size: 15px;
            }

            .ma-list {
                gap: 12px;
            }

            .ma-card {
                border-radius: 16px;
            }

            .ma-main {
                gap: 12px;
                padding: 10px;
            }

            .ma-thumb {
                flex-basis: 96px;
                height: 112px;
                border-radius: 10px;
            }

            .ma-title {
                font-size: 15.5px;
                line-height: 1.3;
                font-weight: 700;
            }

            .ma-promo {
                height: 30px;
                padding: 0 12px;
                font-size: 11.5px;
            }

            .ma-head {
                flex-direction: column;
                gap: 4px;
            }

            .ma-meta {
                font-size: 12.5px;
            }

            .ma-stats {
                font-size: 11.5px;
                gap: 4px 12px;
            }

            .ma-status {
                font-size: 13.5px;
            }

            .ma-status i {
                width: 11px;
                height: 11px;
            }

            .ma-acts {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
                padding: 10px;
            }

            .ma-btn {
                height: 42px;
                font-size: 12.5px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $uid = auth()->id();
        $counts = \App\Models\Ad::where('user_id', $uid)
            ->selectRaw('status, count(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');
        $promotedCount = \App\Models\Ad::where('user_id', $uid)->where('is_promoted', true)->count();
        $cur = in_array($status, ['all', null, ''], true) ? 'active' : $status;
        $tabs = [
            'active' => 'Active',
            'draft' => 'Draft',
            'promoted' => 'Promoted',
            'paused' => 'Paused',
            'expired' => 'Expired',
        ];
    @endphp

    <div class="ma">
        {{-- status pills: shown on phones (desktop uses the left menu) --}}
        <nav class="ma-tabs" aria-label="Ad status">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('ads.index', ['status' => $key]) }}"
                    class="{{ $cur === $key ? 'on' : '' }}">{{ $label }}
                    <em>{{ $key === 'promoted' ? $promotedCount : $counts[$key] ?? 0 }}</em></a>
            @endforeach
        </nav>

        <div class="ma-top">
            <div class="ma-count"><b id="maTotal">{{ number_format($ads->total()) }}</b>
                {{ \Illuminate\Support\Str::plural('ad', $ads->total()) }} present</div>
            <input type="search" class="ma-search" id="maSearch" placeholder="Search here…" aria-label="Search your ads"
                autocomplete="off">
        </div>

        <div class="ma-list" id="maList">
            @forelse($ads as $ad)
                @php
                    $thumb = $ad->coverImage ? asset('storage/' . $ad->coverImage->thumbnail_path) : null;
                    $loc = trim(
                        ($ad->district?->state?->name ?? '') .
                            ($ad->district?->name ? ' | ' . $ad->district->name : ''),
                        ' |',
                    );
                    $st = $ad->status;
                @endphp
                <article class="ma-card" data-title="{{ \Illuminate\Support\Str::lower($ad->title . ' ' . $loc) }}">
                    <div class="ma-main">
                        <div class="ma-thumb">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="3" />
                                <circle cx="9" cy="10" r="2" />
                                <path d="m21 16-5-5-9 9" />
                            </svg>
                            @if ($thumb)
                                <img src="{{ $thumb }}" alt="" loading="lazy" onerror="this.remove()">
                            @endif
                        </div>
                        <div class="ma-info">
                            <div class="ma-head">
                                <h3 class="ma-title"><a href="{{ route('ads.show', $ad) }}">{{ $ad->title }}</a></h3>
                                @if ($ad->is_promoted)
                                    <span class="ma-promo done">Promoted</span>
                                @elseif (\Illuminate\Support\Facades\Route::has('ads.promote'))
                                    <a class="ma-promo" href="{{ route('ads.promote', $ad) }}">Promote</a>
                                @endif
                            </div>
                            @if ($loc)
                                <p class="ma-meta">{{ $loc }}</p>
                            @endif
                            {{-- <p class="ma-meta"><b>Deadline:</b> {{ $ad->expires_at?->format('d F Y') ?? '—' }}</p> --}}
                            @if ($ad->gender)
                                <p class="ma-meta"><b>Gender:</b> {{ ucfirst($ad->gender) }}</p>
                            @endif
                            <div class="ma-stats">
                                <span>{{ number_format($ad->views_count) }} views</span>
                                <span>{{ number_format($ad->contact_clicks) }} clicks</span>
                            </div>
                            <span class="ma-status st-{{ $st }}"><i></i>{{ $st }}</span>
                        </div>
                    </div>

                    <div class="ma-acts">
                        <a href="{{ route('ads.edit', $ad) }}" class="ma-btn">Edit
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg></a>
                        @if ($st === 'active')
                            <form action="{{ route('ads.pause', $ad) }}" method="POST">@csrf<button type="submit"
                                    class="ma-btn">Pause
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                        <path d="M9 5v14M15 5v14" />
                                    </svg></button></form>
                        @elseif ($st === 'paused')
                            <form action="{{ route('ads.resume', $ad) }}" method="POST">@csrf<button type="submit"
                                    class="ma-btn pri">Resume</button></form>
                        @endif
                        <a href="{{ route('ads.show', $ad) }}" class="ma-btn ghost">View live</a>
                    </div>
                </article>
            @empty
                <div class="ma-empty">
                    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                        <path d="m3 13 9 5 9-5" />
                    </svg>
                    <h3>No ads found</h3>
                    <p>You don't have any ads in this category yet.</p>
                    <a href="{{ route('ads.create') }}">Post your first ad</a>
                </div>
            @endforelse
        </div>
        <p class="ma-none" id="maNone">No ads match your search.</p>

        <div class="ma-pager">{{ $ads->appends(request()->query())->links() }}</div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            var input = document.getElementById('maSearch');
            var cards = [].slice.call(document.querySelectorAll('.ma-card'));
            var none = document.getElementById('maNone');
            if (!input || !cards.length) return;
            input.addEventListener('input', function() {
                var q = input.value.trim().toLowerCase(),
                    shown = 0;
                cards.forEach(function(c) {
                    var hit = !q || c.dataset.title.indexOf(q) > -1;
                    c.style.display = hit ? '' : 'none';
                    if (hit) shown++;
                });
                none.style.display = shown ? 'none' : 'block';
            });
        })();
    </script>
@endpush
