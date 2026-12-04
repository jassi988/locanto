@extends('layouts.app')
@section('title', 'Deep Escorts – Find What You Need In Your City')

@push('styles')
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&display=swap"
        rel="stylesheet">
    <style>
        .hm-root {
            --p: #5a3df0;
            --p-dark: #4929d8;
            --navy: #27187e;
            --ink: #1c1650;
            --muted: #6a6590;
            --card: #efebff;
            --chip: #e2dbfd;
            --field: #f1f4f9;
            --line: #e7e3f5;
            font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            overflow-x: clip;
        }

        .hm-root *,
        .hm-root *::before,
        .hm-root *::after {
            box-sizing: border-box;
        }

        .hm-root h1,
        .hm-root h2,
        .hm-root h3,
        .hm-root h4,
        .hm-root p,
        .hm-root ul {
            margin: 0;
            padding: 0;
        }

        .hm-root a {
            color: inherit;
            text-decoration: none;
        }

        .hm-root ul {
            list-style: none;
        }

        .hm-wrap {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ═════════ HERO ═════════ */
        .hm-hero {
            position: relative;
            isolation: isolate;
            overflow: visible;
            z-index: 5;
            min-height: 700px;
            display: flex;
            align-items: center;
            color: #fff;
            background: #170f5c;
        }

        .hm-hero-bg {
            position: absolute;
            inset: 0;
            z-index: -2;
            overflow: hidden;
        }

        .hm-hero-bg picture,
        .hm-hero-bg img {
            display: block;
            width: 100%;
            height: 100%;
        }

        .hm-hero-bg img {
            object-fit: cover;
            object-position: 70% 20%;
        }

        .hm-hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(20, 12, 82, .95) 0%, rgba(26, 17, 104, .84) 34%, rgba(34, 24, 130, .30) 58%, transparent 78%),
                linear-gradient(0deg, rgba(20, 12, 82, .55) 0%, transparent 38%);
        }

        .hm-hero::before {
            content: '';
            position: absolute;
            z-index: -1;
            width: 640px;
            height: 640px;
            left: -240px;
            top: 0;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .10);
            box-shadow: 0 0 0 70px rgba(255, 255, 255, .03), 0 0 0 140px rgba(255, 255, 255, .02);
        }

        .hm-hero-in {
            width: 100%;
            padding-top: 80px;
            padding-bottom: 130px;
        }

        .hm-hero-copy {
            max-width: 700px;
        }

        .hm-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .22);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .hm-pill i {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #3ee08a;
            box-shadow: 0 0 0 4px rgba(62, 224, 138, .25);
        }

        .hm-hero h1 {
            margin: 24px 0 20px;
            font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
            font-size: clamp(42px, 6.4vw, 84px);
            line-height: .98;
            font-weight: 600;
            letter-spacing: -.03em;
            color: #fff;
            text-wrap: balance;
        }

        .hm-hero h1 em {
            font-style: italic;
            font-weight: 500;
            color: #cdc2ff;
        }

        /* intro paragraph (laptop / tablet) */
        .hm-lead {
            max-width: 580px;
            padding-left: 18px;
            border-left: 3px solid #8f7bff;
            font-size: 20px;
            line-height: 1.65;
            font-weight: 500;
            color: rgba(255, 255, 255, .88);
        }

        .hm-lead strong {
            color: #fff;
            font-weight: 800;
            background: linear-gradient(transparent 62%, rgba(122, 92, 255, .6) 62%);
            padding: 0 2px;
        }

        /* glass search bar */
        .hm-bar {
            display: flex;
            align-items: center;
            margin-top: 36px;
            max-width: 700px;
            padding: 7px;
            border-radius: 999px;
            background: #fff;
            box-shadow: 0 24px 60px rgba(8, 4, 50, .45);
        }

        .hm-bar-f {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            cursor: text;
        }

        .hm-bar-f svg {
            flex: none;
            color: var(--p);
        }

        .hm-bar-f input {
            width: 100%;
            height: 56px;
            border: 0;
            outline: 0;
            background: transparent;
            font: inherit;
            font-size: 17px;
            font-weight: 500;
            color: var(--ink);
        }

        .hm-bar-f input::placeholder {
            color: #8a86a8;
        }

        .hm-bar-sep {
            width: 1px;
            height: 32px;
            background: #d9d6ea;
            flex: none;
        }

        .hm-bar-go {
            flex: none;
            height: 58px;
            padding: 0 38px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--p), #7a5cff);
            color: #fff;
            font: inherit;
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(90, 61, 240, .4);
            transition: transform .15s, box-shadow .15s;
        }

        .hm-bar-go:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 30px rgba(90, 61, 240, .5);
        }

        .hm-bar:focus-within {
            box-shadow: 0 24px 60px rgba(8, 4, 50, .45), 0 0 0 4px rgba(255, 255, 255, .28);
        }

        .hm-quick {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .hm-quick span {
            font-size: 14px;
            font-weight: 700;
            color: rgba(255, 255, 255, .65);
        }

        .hm-quick a {
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            transition: background .15s, color .15s;
        }

        .hm-quick a:hover {
            background: #fff;
            color: var(--p);
        }

        .hm-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 14px 30px;
            margin-top: 40px;
            padding-top: 26px;
            border-top: 1px solid rgba(255, 255, 255, .16);
            max-width: 700px;
        }

        .hm-trust li {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
        }

        .hm-trust .ic {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            display: grid;
            place-items: center;
        }

        .hm-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            line-height: 0;
        }

        .hm-wave svg {
            display: block;
            width: 100%;
            height: 70px;
        }

        /* ═════════ SECTIONS ═════════ */
        .hm-sec {
            padding: 72px 0 0;
        }

        .hm-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .hm-head h2 {
            font-size: clamp(26px, 3.2vw, 38px);
            font-weight: 800;
            letter-spacing: -.015em;
            color: var(--navy);
        }

        .hm-head p {
            margin-top: 6px;
            font-size: 16px;
            font-weight: 500;
            color: var(--muted);
        }

        .hm-more {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 46px;
            padding: 0 22px;
            border-radius: 999px;
            background: var(--card);
            color: var(--p);
            font-size: 15px;
            font-weight: 800;
            transition: background .15s;
        }

        .hm-more:hover {
            background: var(--chip);
        }

        /* cities */
        .hm-cities {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .hm-city {
            position: relative;
            height: 190px;
            padding: 20px;
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: #fff;
            box-shadow: 0 6px 26px rgba(60, 40, 160, .12);
            transition: transform .18s, box-shadow .18s;
        }

        .hm-city:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 38px rgba(60, 40, 160, .22);
        }

        .hm-city::before {
            content: '';
            position: absolute;
            width: 190px;
            height: 190px;
            right: -70px;
            top: -70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .10);
        }

        .hm-city::after {
            content: '';
            position: absolute;
            width: 110px;
            height: 110px;
            right: 30px;
            top: 48px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .18);
        }

        .hm-city .pin {
            position: absolute;
            top: 18px;
            left: 18px;
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: rgba(255, 255, 255, .18);
            display: grid;
            place-items: center;
            z-index: 1;
        }

        .hm-city h3 {
            position: relative;
            z-index: 1;
            font-size: 22px;
            font-weight: 800;
        }

        .hm-city span {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
            font-size: 14px;
            font-weight: 600;
            opacity: .85;
        }

        /* city photo */
        .hm-city .bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            transition: transform .4s;
        }

        .hm-city:hover .bg {
            transform: scale(1.06);
        }

        /* replace the decorative circle with a dark fade at the bottom */
        .hm-city.has-img::before {
            inset: 0;
            width: auto;
            height: auto;
            border-radius: 0;
            z-index: 1;
            background: linear-gradient(180deg, rgba(20, 12, 82, .10) 25%, rgba(20, 12, 82, .88) 100%);
        }

        .hm-city.has-img::after {
            display: none;
        }

        /* force white text and icon on city cards */
        .hm-root .hm-city,
        .hm-root .hm-city h3,
        .hm-root .hm-city span,
        .hm-root .hm-city .pin {
            color: #fff !important;
        }

        .hm-root .hm-city h3 {
            text-shadow: 0 2px 12px rgba(20, 12, 82, .6);
        }

        /* city autocomplete */
        .hm-combo {
            position: relative;
        }

        .hm-list {
            position: absolute;
            top: calc(100% + 14px);
            left: 0;
            right: 0;
            min-width: 240px;
            max-height: 290px;
            overflow-y: auto;
            padding: 8px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 20px 50px rgba(8, 4, 50, .35);
            z-index: 50;
        }

        .hm-list li {
            justify-content: flex-start;
        }

        .hm-list li>span {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .hm-list li small {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--muted);
        }

        .hm-list[hidden] {
            display: none;
        }

        .hm-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            color: var(--ink);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-list li svg {
            flex: none;
            color: var(--p);
        }

        .hm-list li b {
            color: var(--p);
            font-weight: 800;
        }

        .hm-list li.on,
        .hm-list li:hover {
            background: var(--card);
        }

        .hm-list li.none {
            color: var(--muted);
            cursor: default;
        }

        .hm-list li.none:hover {
            background: transparent;
        }

        /* categories */
        .hm-cats {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hm-cat {
            padding: 14px 24px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #d2cbee;
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
            transition: all .15s;
        }

        .hm-cat:hover {
            background: var(--p);
            border-color: var(--p);
            color: #fff;
            transform: translateY(-2px);
        }

        /* steps */
        .hm-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .hm-step {
            padding: 30px;
            border-radius: 24px;
            background: var(--card);
        }

        .hm-step .n {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: var(--p);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 800;
        }

        .hm-step h3 {
            margin: 18px 0 8px;
            font-size: 21px;
            font-weight: 800;
            color: var(--navy);
        }

        .hm-step p {
            font-size: 16px;
            line-height: 1.6;
            font-weight: 500;
            color: #4a4575;
        }

        /* CTA */
        .hm-cta {
            margin: 72px 0 80px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 54px 56px;
            border-radius: 32px;
            color: #fff;
            background: linear-gradient(155deg, #3a2bc4 0%, #251a8a 55%, #170f5c 100%);
        }

        .hm-cta::before {
            content: '';
            position: absolute;
            width: 520px;
            height: 520px;
            right: -140px;
            top: -230px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 0 0 60px rgba(255, 255, 255, .04), 0 0 0 120px rgba(255, 255, 255, .03);
        }

        .hm-cta>* {
            position: relative;
            z-index: 1;
        }

        .hm-cta h2 {
            font-size: clamp(28px, 3.4vw, 42px);
            font-weight: 800;
            letter-spacing: -.015em;
        }

        .hm-cta p {
            margin-top: 10px;
            max-width: 480px;
            font-size: 17px;
            line-height: 1.6;
            font-weight: 500;
            color: #d6d0ff;
        }

        .hm-cta-acts {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            flex: none;
        }

        .hm-btn {
            height: 56px;
            padding: 0 30px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .02em;
            transition: transform .15s, background .15s;
        }

        .hm-btn:hover {
            transform: translateY(-2px);
        }

        .hm-btn.solid {
            background: #fff;
            color: var(--p);
        }

        .hm-btn.ghost {
            border: 1.5px solid rgba(255, 255, 255, .4);
            color: #fff;
        }

        .hm-btn.ghost:hover {
            background: rgba(255, 255, 255, .1);
        }

        /* footer */
        .hm-foot {
            background: #130b45;
            color: #bdb8e6;
            padding: 56px 0 28px;
        }

        .hm-foot-top {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr 1fr 1.2fr;
            gap: 32px;
            padding-bottom: 36px;
        }

        .hm-foot-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #fff;
        }

        .hm-foot-logo svg {
            width: 28px;
            height: 28px;
            color: #8f7bff;
        }

        .hm-foot-brand p {
            margin-top: 14px;
            max-width: 260px;
            font-size: 15px;
            line-height: 1.6;
        }

        .hm-foot h4 {
            margin-bottom: 14px;
            font-size: 15px;
            font-weight: 800;
            color: #fff;
        }

        .hm-foot li {
            margin-bottom: 10px;
        }

        .hm-foot li a {
            font-size: 15px;
            font-weight: 500;
            transition: color .15s;
        }

        .hm-foot li a:hover {
            color: #fff;
        }

        .hm-foot-bot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .1);
            font-size: 14px;
        }

        .hm-social {
            display: flex;
            gap: 20px;
        }

        .hm-social a:hover {
            color: #fff;
        }

        /* ═════════ RESPONSIVE ═════════ */

        /* large laptops / desktops */
        @media (min-width: 1500px) {
            .hm-wrap {
                max-width: 1340px;
            }
        }

        /* tablets & small laptops */
        @media (max-width: 1000px) {
            .hm-hero {
                min-height: 620px;
            }

            .hm-hero-in {
                padding-top: 70px;
                padding-bottom: 110px;
            }

            /* stronger left shade so the text stays readable over the photo */
            .hm-hero-bg::after {
                background:
                    linear-gradient(90deg, rgba(20, 12, 82, .96) 0%, rgba(26, 17, 104, .86) 48%, rgba(34, 24, 130, .42) 78%, rgba(34, 24, 130, .2) 100%),
                    linear-gradient(0deg, rgba(20, 12, 82, .55) 0%, transparent 38%);
            }

            .hm-lead {
                font-size: 18px;
                max-width: 500px;
            }

            .hm-cities {
                grid-template-columns: repeat(2, 1fr);
            }

            .hm-steps {
                grid-template-columns: 1fr;
            }

            .hm-cta {
                flex-direction: column;
                align-items: flex-start;
                padding: 40px 30px;
            }

            .hm-foot-top {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* phones & small tablets */
        @media (max-width: 640px) {
            .hm-wrap {
                padding: 0 16px;
            }

            .hm-hero {
                min-height: 0;
            }

            .hm-hero::before {
                display: none;
            }

            .hm-hero-in {
                padding-top: 60px;
                padding-bottom: 80px;
            }

            .hm-hero h1 {
                margin: 20px 0 14px;
                font-size: clamp(36px, 10.5vw, 46px);
            }

            .hm-lead {
                font-size: 16px;
                padding-left: 14px;
            }

            .hm-wave svg {
                height: 40px;
            }

            .hm-bar {
                flex-direction: column;
                align-items: stretch;
                border-radius: 24px;
                padding: 8px;
                margin-top: 100px;
                box-shadow: 0 0 0 6px rgba(255, 255, 255, .18), 0 24px 60px rgba(8, 4, 50, .5);
            }

            .hm-bar:focus-within {
                box-shadow: 0 0 0 6px rgba(255, 255, 255, .3), 0 24px 60px rgba(8, 4, 50, .5);
            }

            .hm-bar-f {
                padding: 0 14px;
            }

            .hm-bar-f input {
                height: 52px;
            }

            .hm-bar-sep {
                width: auto;
                height: 1px;
                margin: 0 14px;
            }

            .hm-bar-go {
                width: 100%;
                margin-top: 6px;
            }

            .hm-list {
                top: calc(100% + 8px);
                min-width: 0;
                max-height: 240px;
            }

            .hm-trust {
                gap: 12px 18px;
                margin-top: 30px;
            }

            .hm-sec {
                padding-top: 52px;
            }

            .hm-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .hm-city {
                height: 150px;
                padding: 16px;
                border-radius: 20px;
            }

            .hm-city h3 {
                font-size: 18px;
            }

            .hm-cat {
                padding: 11px 18px;
                font-size: 15px;
            }

            .hm-step {
                padding: 24px;
            }

            .hm-cta {
                margin: 52px 0 56px;
                padding: 34px 22px;
                border-radius: 26px;
            }

            .hm-cta-acts,
            .hm-cta-acts .hm-btn {
                width: 100%;
            }

            .hm-foot {
                padding-top: 44px;
            }

            .hm-foot-top {
                grid-template-columns: 1fr 1fr;
                gap: 26px 18px;
            }

            .hm-foot-brand {
                grid-column: 1 / -1;
            }

            .hm-foot-bot {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* phones: full-height portrait photo, heading over the photo, search card under it */
        @media (max-width: 480px) {
            .hm-hero-bg {
                bottom: auto;
                aspect-ratio: 941 / 1672;
            }

            .hm-hero-bg img {
                object-position: center top;
            }

            .hm-hero-bg::after {
                background: linear-gradient(180deg, transparent 0%, transparent 38%, rgba(23, 15, 92, .72) 56%, #170f5c 90%);
            }

            /* mobile shows only: heading + search (no badge / paragraph) */
            .hm-pill,
            .hm-lead {
                display: none;
            }

            .hm-hero-in {
                padding-top: 51vw;
                padding-bottom: 64px;
            }

            .hm-hero h1 {
                margin: 0;
                text-shadow: 0 2px 22px rgba(20, 12, 82, .6);
            }

            .hm-hero h1 em {
                color: #d9d0ff;
            }
        }

        @media (max-width: 380px) {
            .hm-cities {
                grid-template-columns: 1fr;
            }

            .hm-foot-top {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hm-root * {
                transition: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $hmGradients = [
            'linear-gradient(145deg,#4a33d6,#2a1c9a)',
            'linear-gradient(145deg,#7a4ef5,#4a2bc4)',
            'linear-gradient(145deg,#2f2a9e,#5a3df0)',
            'linear-gradient(145deg,#6b3fd8,#3b1f9a)',
        ];

        $hmQuick = $states->take(5);

        $hmAllStates = \App\Models\State::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
        $hmDistricts = \App\Models\District::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'state_id']);
        $hmStateNames = $hmAllStates->pluck('name', 'id');

        // ── Popular 8 cities (shown in this order) ──────────────────────────
        // label => words to look for in the real state / district names
        $hmTopDefs = [
            'Mumbai' => ['Mumbai'],
            'Delhi' => ['Delhi'],
            'Bengaluru' => ['Bengaluru', 'Bangalore'],
            'Hyderabad' => ['Hyderabad'],
            'Chennai' => ['Chennai'],
            'Kolkata' => ['Kolkata', 'Calcutta'],
            'Jaipur' => ['Jaipur'],
            'Agra' => ['Agra'],
        ];

        $hmCities = collect($hmTopDefs)
            ->map(function ($aliases, $label) use ($hmAllStates, $hmDistricts, $hmStateNames) {
                $lower = array_map('mb_strtolower', $aliases);

                // 1) a real state with exactly this name (Delhi)
                $st = $hmAllStates->first(fn($s) => strcasecmp(trim($s->name), $label) === 0);
                if ($st) {
                    return ['t' => 's', 'id' => $st->id, 'name' => $label, 'sub' => 'State'];
                }

                // 2) otherwise a real district (Mumbai, Bengaluru, Hyderabad ...)
                $matches = $hmDistricts->filter(function ($d) use ($aliases) {
                    foreach ($aliases as $a) {
                        if (stripos($d->name, $a) !== false) {
                            return true;
                        }
                    }
                    return false;
                });

                $d =
                    $matches->first(fn($d) => in_array(mb_strtolower(trim($d->name)), $lower, true)) ??
                    $matches->sortBy(fn($d) => strlen($d->name))->first();

                return $d
                    ? ['t' => 'd', 'id' => $d->id, 'name' => $label, 'sub' => $hmStateNames[$d->state_id] ?? '']
                    : null;
            })
            ->filter()
            ->values();

        // one flat list: states (t = s) and districts (t = d)
        $hmLocs = $hmAllStates
            ->map(fn($s) => ['t' => 's', 'id' => $s->id, 'name' => $s->name, 'sub' => 'State'])
            ->concat(
                $hmDistricts->map(
                    fn($d) => [
                        't' => 'd',
                        'id' => $d->id,
                        'name' => $d->name,
                        'sub' => $hmStateNames[$d->state_id] ?? '',
                    ],
                ),
            )
            ->values();

        if (request('district_id')) {
            $hmSelected = optional($hmDistricts->firstWhere('id', (int) request('district_id')))->name;
        } elseif (request('state_id')) {
            $hmSelected = optional($hmAllStates->firstWhere('id', (int) request('state_id')))->name;
        } else {
            $hmSelected = request('state', '');
        }
    @endphp

    <div class="hm-root">

        {{-- ═════════ HERO ═════════ --}}
        <section class="hm-hero" role="banner">
            <div class="hm-hero-bg">
                <picture>
                    {{-- portrait photo only on phones (≤480px); tablets & laptops use the wide photo --}}
                    <source media="(max-width: 480px)" srcset="{{ asset('assets/images/hero-mobile.png') }}" width="941"
                        height="1672">
                    <img src="{{ asset('assets/images/hero-desktop.png') }}" width="1672" height="941" alt=""
                        fetchpriority="high" decoding="async">
                </picture>
            </div>

            <div class="hm-wrap hm-hero-in">
                <div class="hm-hero-copy">
                    <span class="hm-pill"><i></i> Verified listings across India</span>
                    <h1>Find what you need, <em>in your city</em></h1>
                    <p class="hm-lead">Browse <strong>verified ads</strong> from every major city in India. Search by
                        keyword or location, compare your options, and <strong>connect directly</strong> by phone or
                        WhatsApp in seconds.</p>

                    <form class="hm-bar" action="{{ route('search') }}" method="GET" role="search" autocomplete="off">
                        <label class="hm-bar-f">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                            <input type="search" name="q" placeholder="Looking for?" value="{{ request('q') }}"
                                aria-label="Search query">
                        </label>
                        <span class="hm-bar-sep"></span>

                        {{-- city autocomplete --}}
                        <div class="hm-bar-f hm-combo" id="hmCombo">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z" />
                                <circle cx="12" cy="11" r="2" />
                            </svg>
                            <input type="text" id="hmWhere" placeholder="Where?" value="{{ $hmSelected }}"
                                aria-label="City" autocomplete="off" autocapitalize="off" spellcheck="false" role="combobox"
                                aria-expanded="false" aria-controls="hmList">
                            <input type="hidden" name="state_id" id="hmStateId" value="{{ request('state_id') }}">
                            <input type="hidden" name="district_id" id="hmDistrictId" value="{{ request('district_id') }}">
                            <ul class="hm-list" id="hmList" role="listbox" hidden></ul>
                        </div>

                        <button type="submit" class="hm-bar-go">Search</button>
                    </form>

                    {{--
                    @if ($hmQuick->isNotEmpty())
                        <div class="hm-quick">
                            <span>Popular:</span>
                            @foreach ($hmQuick as $s)
                                <a href="{{ route('search', ['state_id' => $s->id]) }}">{{ $s->name }}</a>
                            @endforeach
                        </div>
                    @endif --}}

                    {{-- <ul class="hm-trust">
                        <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg></span>Verified listings</li>
                        <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg></span>Secure &amp; private</li>
                        <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z" />
                                </svg></span>Fast &amp; easy</li>
                        <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                                </svg></span>24/7 support</li>
                    </ul> --}}
                </div>
            </div>

            <div class="hm-wave" aria-hidden="true">
                <svg viewBox="0 0 1440 70" preserveAspectRatio="none">
                    <path d="M0,44 C320,84 1040,0 1440,44 L1440,70 L0,70 Z" fill="#ffffff" />
                </svg>
            </div>
        </section>

        {{-- ═════════ TOP CITIES ═════════ --}}
        <section class="hm-sec" aria-labelledby="hm-cities-h">
            <div class="hm-wrap">
                <div class="hm-head">
                    <div>
                        <h2 id="hm-cities-h">Top cities</h2>
                        <p>Jump straight into the most active locations.</p>
                    </div>
                    <a class="hm-more" href="{{ route('search') }}">View all cities →</a>
                </div>
                <div class="hm-cities">
                    @foreach ($hmCities as $i => $c)
                        @php
                            // image file: public/assets/images/cities/{slug}.jpg  (mumbai.jpg, delhi.jpg ...)
                            $imgPath = 'assets/images/cities/' . \Illuminate\Support\Str::slug($c['name']) . '.jpg';
                            $hasImg = file_exists(public_path($imgPath));
                            $cityParams = $c['t'] === 's' ? ['state_id' => $c['id']] : ['district_id' => $c['id']];
                        @endphp
                        <a href="{{ route('search', $cityParams) }}"
                            class="hm-city {{ $hasImg ? 'has-img' : '' }}"
                            style="background: {{ $hmGradients[$i % count($hmGradients)] }}">
                            @if ($hasImg)
                                <img class="bg" src="{{ asset($imgPath) }}" alt="{{ $c['name'] }}" loading="lazy">
                            @endif
                            <span class="pin"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z" />
                                    <circle cx="12" cy="11" r="2" />
                                </svg></span>
                            <h3>{{ $c['name'] }}</h3>
                            <span>Browse ads <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═════════ POPULAR CATEGORIES ═════════ --}}
        <section class="hm-sec" aria-labelledby="hm-cats-h">
            <div class="hm-wrap">
                <div class="hm-head">
                    <div>
                        <h2 id="hm-cats-h">Popular categories</h2>
                        <p>Pick a service to narrow your search.</p>
                    </div>
                </div>
                <div class="hm-cats">
                    @foreach ($serviceCategories as $cat)
                        @foreach ($cat->services->take(3) as $service)
                            <a href="{{ route('search', ['service_id' => $service->id]) }}"
                                class="hm-cat">{{ $service->name }}</a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═════════ HOW IT WORKS ═════════ --}}
        <section class="hm-sec" aria-labelledby="hm-how-h">
            <div class="hm-wrap">
                <div class="hm-head">
                    <div>
                        <h2 id="hm-how-h">How it works</h2>
                        <p>Three simple steps from search to connection.</p>
                    </div>
                </div>
                <div class="hm-steps">
                    <div class="hm-step">
                        <div class="n">1</div>
                        <h3>Search</h3>
                        <p>Enter a keyword and pick your city, or browse the top locations above.</p>
                    </div>
                    <div class="hm-step">
                        <div class="n">2</div>
                        <h3>Compare</h3>
                        <p>Use filters for age, category and service to find exactly what you need.</p>
                    </div>
                    <div class="hm-step">
                        <div class="n">3</div>
                        <h3>Connect</h3>
                        <p>Open an ad and reach out directly by phone or WhatsApp.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═════════ CTA ═════════ --}}
        <div class="hm-wrap">
            <section class="hm-cta">
                <div>
                    <h2>Ready to get started?</h2>
                    <p>Post your ad in minutes and reach people searching in your city today.</p>
                </div>
                <div class="hm-cta-acts">
                    <a href="{{ route('register') }}" class="hm-btn solid">Get started</a>
                    <a href="{{ route('search') }}" class="hm-btn ghost">Browse ads →</a>
                </div>
            </section>
        </div>

        {{-- ═════════ FOOTER ═════════ --}}
        <footer class="hm-foot">
            <div class="hm-wrap">
                <div class="hm-foot-top">
                    <div class="hm-foot-brand">
                        <a href="{{ route('home') }}" class="hm-foot-logo">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 7l3 9h12l3-9-5 3-4-6-4 6-5-3zm3 11h12v2H6z" />
                            </svg>
                            DEEP
                        </a>
                        <p>Find verified ads across every major city in India.</p>
                    </div>
                    <div>
                        <h4>Company</h4>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4>Support</h4>
                        <ul>
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Promote your listing</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4>Legal</h4>
                        <ul>
                            <li><a href="#">Privacy</a></li>
                            <li><a href="#">Terms</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4>Contact</h4>
                        <ul>
                            <li><a href="#">support@deepescorts.in</a></li>
                            {{-- <li><a href="#">+91 00000 00000</a></li> --}}
                        </ul>
                    </div>
                </div>
                <div class="hm-foot-bot">
                    <p>&copy; {{ date('Y') }} Deep Escorts – All rights reserved</p>
                    <div class="hm-social"><a href="#">Twitter</a><a href="#">Facebook</a><a
                            href="#">Instagram</a></div>
                </div>
            </div>
        </footer>

        {{-- city autocomplete script --}}
        <script>
            (function() {
                var LOCS = @json($hmLocs);
                var topLocs = @json($hmCities);

                var input = document.getElementById('hmWhere');
                var hState = document.getElementById('hmStateId');
                var hDist = document.getElementById('hmDistrictId');
                var list = document.getElementById('hmList');
                if (!input || !hState || !hDist || !list) return;
                var form = input.closest('form');
                var active = -1,
                    shown = [];

                function find(q) {
                    q = q.trim().toLowerCase();
                    if (!q) return topLocs;
                    var sS = [],
                        sD = [],
                        cS = [],
                        cD = [];
                    LOCS.forEach(function(c) {
                        var i = c.name.toLowerCase().indexOf(q);
                        if (i < 0) return;
                        (i === 0 ? (c.t === 's' ? sS : sD) : (c.t === 's' ? cS : cD)).push(c);
                    });
                    return sS.concat(sD, cS, cD).slice(0, 10);
                }

                function setValue(c) {
                    hState.value = c && c.t === 's' ? c.id : '';
                    hDist.value = c && c.t === 'd' ? c.id : '';
                }

                function render() {
                    var q = input.value.trim();
                    shown = find(q);
                    active = shown.length ? 0 : -1;
                    list.innerHTML = '';

                    if (!shown.length) {
                        var none = document.createElement('li');
                        none.className = 'none';
                        none.textContent = 'No matching location found';
                        list.appendChild(none);
                    }

                    shown.forEach(function(c, i) {
                        var li = document.createElement('li');
                        li.setAttribute('role', 'option');
                        if (i === active) li.className = 'on';
                        li.innerHTML =
                            '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z"/><circle cx="12" cy="11" r="2"/></svg>';
                        var wrap = document.createElement('span');
                        var name = document.createElement('span');
                        var idx = q ? c.name.toLowerCase().indexOf(q.toLowerCase()) : -1;
                        if (idx >= 0) {
                            name.appendChild(document.createTextNode(c.name.slice(0, idx)));
                            var b = document.createElement('b');
                            b.textContent = c.name.slice(idx, idx + q.length);
                            name.appendChild(b);
                            name.appendChild(document.createTextNode(c.name.slice(idx + q.length)));
                        } else {
                            name.textContent = c.name;
                        }
                        var sub = document.createElement('small');
                        sub.textContent = c.sub;
                        wrap.appendChild(name);
                        wrap.appendChild(sub);
                        li.appendChild(wrap);
                        li.addEventListener('mousedown', function(e) {
                            e.preventDefault();
                            pick(c);
                        });
                        list.appendChild(li);
                    });

                    list.hidden = false;
                    input.setAttribute('aria-expanded', 'true');
                }

                function close() {
                    list.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                }

                function pick(c) {
                    input.value = c.name;
                    setValue(c);
                    close();
                }

                function mark() {
                    Array.prototype.forEach.call(list.children, function(li, i) {
                        li.classList.toggle('on', i === active);
                    });
                    var el = list.children[active];
                    if (el && el.scrollIntoView) el.scrollIntoView({
                        block: 'nearest'
                    });
                }

                input.addEventListener('focus', render);
                input.addEventListener('input', function() {
                    setValue(null);
                    render();
                });
                input.addEventListener('blur', function() {
                    setTimeout(close, 120);
                });

                input.addEventListener('keydown', function(e) {
                    if (list.hidden && e.key === 'ArrowDown') {
                        render();
                        return;
                    }
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        active = Math.min(active + 1, shown.length - 1);
                        mark();
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        active = Math.max(active - 1, 0);
                        mark();
                    } else if (e.key === 'Enter' && !list.hidden && shown[active]) {
                        e.preventDefault();
                        pick(shown[active]);
                    } else if (e.key === 'Escape') {
                        close();
                    }
                });

                // typed a name but didn't pick a suggestion: resolve it on submit
                form.addEventListener('submit', function() {
                    if (hState.value || hDist.value || !input.value.trim()) return;
                    var q = input.value.trim().toLowerCase();
                    var m = LOCS.find(function(c) {
                        return c.name.toLowerCase() === q;
                    });
                    if (!m) {
                        var r = find(q);
                        if (r.length === 1) m = r[0];
                    }
                    if (m) setValue(m);
                });
            })();
        </script>
    </div>
@endsection