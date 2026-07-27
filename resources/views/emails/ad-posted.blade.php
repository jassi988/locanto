<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $ad->status === 'active' ? 'Your Ad is Live' : 'Ad Submitted for Review' }}</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; margin: 0; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .logo { color: #3d1fbd; font-size: 24px; font-weight: bold; margin-bottom: 20px; }
        .badge {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3d1fbd, #2b1590);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .badge span { color: #fff; font-size: 30px; line-height: 64px; }
        h2 { color: #1a1a1a; margin-bottom: 6px; }
        p { color: #555; line-height: 1.6; }
        .ad-card {
            text-align: left;
            background: #f5f3ff;
            border-radius: 10px;
            padding: 16px 20px;
            margin: 22px 0;
        }
        .ad-card .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px; color: #7a7a7a; font-weight: bold; margin-bottom: 4px; }
        .ad-card .title { font-size: 16px; font-weight: bold; color: #1a1a1a; margin-bottom: 10px; }
        .status-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.4px;
        }
        .status-active  { background: #d5f3e2; color: #167a45; }
        .status-pending { background: #fff3d6; color: #92650b; }
        .cta {
            display: inline-block;
            margin-top: 10px;
            background: #3d1fbd;
            color: #ffffff !important;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 8px;
            font-weight: bold;
        }
        .footer { font-size: 12px; color: #777; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">DEEP</div>
        <div class="badge"><span>&#10003;</span></div>

        @if($ad->status === 'active')
            <h2>Your Ad is Live!</h2>
            <p>Hi {{ $ad->user->name }}, great news — your ad has been published and is now visible to everyone on Deep Escorts.</p>
        @else
            <h2>Ad Submitted Successfully</h2>
            <p>Hi {{ $ad->user->name }}, your ad has been submitted and is currently pending review by our team. We'll notify you as soon as it's approved.</p>
        @endif

        <div class="ad-card">
            <div class="label">Ad Title</div>
            <div class="title">{{ $ad->title }}</div>
            <span class="status-pill {{ $ad->status === 'active' ? 'status-active' : 'status-pending' }}">
                {{ $ad->status === 'active' ? 'LIVE' : 'PENDING REVIEW' }}
            </span>
        </div>

        @if($ad->status === 'active')
            <a href="{{ route('ads.show', $ad) }}" class="cta">View Your Ad</a>
        @else
            <a href="{{ route('ads.index') }}" class="cta">View My Ads</a>
        @endif

        <div class="footer">
            &copy; {{ date('Y') }} Deep Escorts. All rights reserved.<br>
            If you didn't post this ad, please contact our support team immediately.
        </div>
    </div>
</body>
</html>