@extends('layouts.app')

@section('title', ($props['mode'] ?? 'discover') === 'results' ? 'Search Results – Deep Escorts' : 'Browse Ads – Deep
    Escorts')

    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            /* this page has its own header bar: keep the layout header only for its account menu, hide the bar itself */
            .main-header {
                position: relative;
                z-index: 1100;
                height: 0;
                box-shadow: none;
                background: transparent;
            }

            .main-header .ah-in {
                min-height: 0;
                height: 0;
                padding: 0;
            }

            .main-header .ah-logo,
            .main-header .ah-right>*:not(.acc-wrap),
            .main-header .acc-wrap>.ah-acct {
                display: none !important;
            }

            @media (min-width: 861px) {
                .main-header .acc-menu {
                    position: fixed;
                    top: 96px;
                    right: 24px;
                    margin: 0;
                }
            }

            .sv-root {
                --p: #5a3df0;
                --p-dark: #4929d8;
                --navy: #27187e;
                --ink: #1c1650;
                --indigo: #2f1f86;
                --muted: #6a6590;
                --card: #efebff;
                --chip: #e2dbfd;
                --field: #f1f4f9;
                --line: #e7e3f5;
                --ok: #25a85a;
                --sv-offset: 0px;
                font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
                color: var(--ink);
                overflow-x: clip;
                -webkit-text-size-adjust: 100%;
            }

            :where(.sv-root) *,
            :where(.sv-root) *::before,
            :where(.sv-root) *::after {
                box-sizing: border-box;
            }

            :where(.sv-root) img {
                max-width: 100%;
                display: block;
            }

            :where(.sv-root) a {
                color: inherit;
                text-decoration: none;
            }

            :where(.sv-root) button {
                font: inherit;
                color: inherit;
                background: none;
                border: 0;
                cursor: pointer;
                padding: 0;
            }

            :where(.sv-root) input,
            :where(.sv-root) select {
                font: inherit;
                color: inherit;
            }

            .sv-sr {
                position: absolute;
                width: 1px;
                height: 1px;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                border: 0;
                padding: 0;
            }

            /* ═════════ HEADER ═════════ */
            .sv-head {
                position: sticky;
                top: var(--sv-offset);
                z-index: 90;
                background: #fff;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                box-shadow: 0 1px 0 var(--line);
            }

            .sv-head-in {
                max-width: 1500px;
                margin: 0 auto;
                padding: 0 24px;
            }

            .sv-head-row {
                display: grid;
                grid-template-columns: 1fr auto 1fr;
                align-items: center;
                gap: 20px;
                height: 92px;
            }

            .sv-logo {
                justify-self: start;
                font-size: 32px;
                font-weight: 500;
                letter-spacing: .02em;
                color: var(--navy);
                text-transform: uppercase;
                line-height: 1;
                white-space: nowrap;
            }

            .sv-logo b {
                font-weight: 500;
                color: var(--p);
            }

            .sv-logo i {
                font-style: normal;
                margin-left: 10px;
                padding-left: 10px;
                border-left: 1px solid #bdb7de;
            }

            .sv-mini {
                display: flex;
                align-items: center;
                gap: 16px;
            }

            .sv-mini-pill {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 500px;
                max-width: 100%;
                height: 74px;
                padding: 6px;
                background: var(--field);
                border-radius: 999px;
                text-align: center;
                transition: background .15s;
            }

            .sv-mini-pill:hover {
                background: #e8ecf5;
            }

            .sv-mini-t {
                flex: 1;
                min-width: 0;
                padding: 0 10px;
                font-size: 17px;
                font-weight: 500;
                color: #5b5880;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .sv-mini-go {
                flex-shrink: 0;
                height: 62px;
                padding: 0 38px;
                border-radius: 999px;
                background: var(--p);
                color: #fff;
                font-weight: 800;
                font-size: 16px;
                text-transform: uppercase;
                display: grid;
                place-items: center;
            }

            .sv-roundf {
                position: relative;
                width: 74px;
                height: 74px;
                border-radius: 50%;
                background: var(--field);
                display: grid;
                place-items: center;
                color: var(--p);
                flex-shrink: 0;
                transition: background .15s;
            }

            .sv-roundf:hover {
                background: #e8ecf5;
            }

            .sv-nav {
                justify-self: end;
                display: flex;
                align-items: center;
                gap: 26px;
            }

            .sv-nav a.sv-login {
                font-size: 18px;
                font-weight: 700;
                text-transform: uppercase;
                color: var(--navy);
            }

            .sv-burger {
                display: none;
                width: 46px;
                height: 46px;
                border: 0;
                border-radius: 14px;
                background: var(--field);
                color: var(--navy);
                align-items: center;
                justify-content: center;
                cursor: pointer;
                -webkit-tap-highlight-color: transparent;
                transition: transform .2s, background .2s;
            }

            .sv-burger:active {
                transform: scale(.92);
                background: #e6e9f4;
            }

            .sv-burger span {
                display: block;
                position: relative;
                width: 20px;
                height: 14px;
            }

            .sv-burger span::before,
            .sv-burger span::after,
            .sv-burger span i {
                content: '';
                position: absolute;
                left: 0;
                height: 2.4px;
                border-radius: 2px;
                background: currentColor;
            }

            .sv-burger span::before {
                top: 0;
                width: 20px;
            }

            .sv-burger span i {
                top: 6px;
                width: 14px;
            }

            .sv-burger span::after {
                bottom: 0;
                width: 20px;
            }

            .sv-post {
                height: 50px;
                padding: 0 24px;
                border-radius: 12px;
                background: var(--p);
                color: #fff !important;
                display: inline-flex;
                align-items: center;
                font-size: 16px;
                font-weight: 800;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .sv-post:hover {
                background: var(--p-dark);
            }

            .sv-acct {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                height: 50px;
                padding: 0 18px;
                border: 1.5px solid var(--line);
                border-radius: 999px;
                background: #fff;
                color: var(--p);
                font-size: 17px;
                font-weight: 600;
            }

            .sv-acct:hover {
                background: #f4f1ff;
            }

            /* expanded search (desktop) */
            .sv-exp {
                display: none;
                padding: 0 0 28px;
            }

            .sv-head.open .sv-mini {
                visibility: hidden;
            }

            .sv-head.open .sv-head-row {
                height: 80px;
            }

            .sv-head.open .sv-exp {
                display: block;
            }

            .sv-exp-row {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 18px;
                margin-bottom: 22px;
            }

            .sv-bar {
                display: flex;
                align-items: center;
                flex: 0 1 860px;
                min-width: 0;
                height: 76px;
                padding: 6px;
                background: var(--field);
                border-radius: 999px;
            }

            .sv-bar-f {
                flex: 1;
                min-width: 0;
                padding: 0 24px;
            }

            .sv-bar-f input {
                width: 100%;
                height: 44px;
                border: 0;
                outline: 0;
                background: transparent;
                text-align: center;
                font-size: 18px;
                font-weight: 500;
            }

            .sv-bar-f input::placeholder {
                color: #67648a;
            }

            .sv-bar-sep {
                width: 1px;
                height: 34px;
                background: #d3d8e6;
                flex-shrink: 0;
            }

            .sv-go {
                height: 64px;
                padding: 0 44px;
                border-radius: 999px;
                background: var(--p);
                color: #fff !important;
                font-weight: 800;
                font-size: 17px;
                letter-spacing: .02em;
                text-transform: uppercase;
                flex-shrink: 0;
            }

            .sv-go:hover {
                background: var(--p-dark);
            }

            .sv-fbtn {
                position: relative;
                display: inline-flex;
                align-items: center;
                gap: 12px;
                height: 76px;
                padding: 0 32px;
                border-radius: 999px;
                background: var(--field);
                font-size: 18px;
                font-weight: 600;
                flex-shrink: 0;
                color: var(--navy);
            }

            .sv-fbtn:hover {
                background: #e8ecf5;
            }

            .sv-fcount {
                min-width: 22px;
                height: 22px;
                padding: 0 6px;
                border-radius: 999px;
                background: var(--p);
                color: #fff;
                font-size: 12px;
                font-weight: 700;
                display: none;
                align-items: center;
                justify-content: center;
            }

            .sv-fcount.on {
                display: inline-flex;
            }

            .sv-roundf .sv-fcount {
                position: absolute;
                top: 4px;
                right: 4px;
            }

            .sv-chips {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
                max-width: 900px;
                margin: 0 auto;
            }

            .sv-cchip {
                padding: 13px 24px;
                border-radius: 12px;
                background: var(--field);
                color: var(--p);
                font-weight: 600;
                font-size: 18px;
                box-shadow: 0 3px 8px rgba(60, 40, 160, .08);
                transition: background .15s;
            }

            .sv-cchip:hover {
                background: var(--chip);
            }

            .sv-overlay {
                position: fixed;
                inset: 0;
                z-index: 80;
                background: rgba(30, 20, 80, .42);
                display: none;
            }

            .sv-overlay.open {
                display: block;
            }

            .sv-sugg {
                display: none;
                max-width: 760px;
                margin: 0 auto;
            }

            .sv-sugg.open {
                display: block;
            }

            .sv-sugg-wrap {
                position: relative;
            }

            .sv-sugg-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 11px 12px;
                border-radius: 12px;
                cursor: pointer;
            }

            .sv-sugg-item:hover,
            .sv-sugg-item.act {
                background: #f1eeff;
            }

            .sv-sugg-ic {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                background: #ece8ff;
                color: var(--p);
                display: grid;
                place-items: center;
                flex-shrink: 0;
            }

            .sv-sugg-name {
                display: block;
                font-weight: 600;
                font-size: 16px;
            }

            .sv-sugg-name mark {
                background: none;
                color: var(--p);
                font-weight: 800;
            }

            .sv-sugg-sub {
                display: block;
                font-size: 12.5px;
                color: var(--muted);
            }

            .sv-sugg-none {
                padding: 18px;
                text-align: center;
                color: var(--muted);
            }

            /* ═════════ PAGE ═════════ */
            .sv-wrap {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 24px 70px;
            }

            .sv-crumb {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 22px 4px 20px;
                font-size: 16px;
                font-weight: 600;
                color: var(--navy);
            }

            .sv-crumb svg {
                color: var(--muted);
            }

            .sv-main {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 290px;
                gap: 26px;
                align-items: start;
            }

            .sv-main>*,
            .sv-ad,
            .sv-ad-body,
            .sv-rbar {
                min-width: 0;
            }

            .sv-wrap {
                overflow-x: clip;
            }

            .sv-rbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                flex-wrap: wrap;
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 20px;
                padding: 16px 28px;
                margin-bottom: 22px;
            }

            .sv-count {
                display: flex;
                align-items: center;
                gap: 14px;
                font-size: 18px;
                font-weight: 500;
            }

            .sv-count i {
                width: 36px;
                height: 36px;
                border-radius: 11px;
                background: #ece8ff;
                color: var(--p);
                display: grid;
                place-items: center;
            }

            .sv-count b {
                font-weight: 800;
            }

            .sv-sort {
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 14px;
                font-weight: 600;
                color: var(--muted);
            }

            .sv-select {
                height: 42px;
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 0 34px 0 14px;
                background-color: #fff;
                outline: 0;
                cursor: pointer;
                font-size: 14.5px;
                font-weight: 600;
                color: var(--ink);
                appearance: none;
                -webkit-appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236a6590' stroke-width='1.6' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 12px center;
            }

            .sv-select:focus {
                border-color: var(--p);
                box-shadow: 0 0 0 3px rgba(90, 61, 240, .14);
            }

            .sv-select:disabled {
                background-color: #f4f3fa;
                color: var(--muted);
                cursor: not-allowed;
            }

            .sv-pills {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 18px;
            }

            .sv-pills:empty {
                display: none;
            }

            .sv-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                height: 36px;
                padding: 0 8px 0 14px;
                border-radius: 999px;
                background: var(--card);
                color: var(--indigo);
                font-size: 13.5px;
                font-weight: 700;
            }

            .sv-pill button {
                width: 22px;
                height: 22px;
                border-radius: 50%;
                background: #fff;
                color: var(--p);
                font-size: 11px;
                display: grid;
                place-items: center;
            }

            .sv-pill button:hover {
                background: var(--p);
                color: #fff;
            }

            .sv-pill-clear {
                height: 36px;
                padding: 0 6px;
                font-size: 13.5px;
                font-weight: 700;
                color: var(--p);
                text-decoration: underline;
            }

            /* ═════════ AD CARDS ═════════ */
            .sv-list {
                display: flex;
                flex-direction: column;
                gap: 18px;
                transition: opacity .2s;
            }

            .sv-list.loading {
                opacity: .45;
                pointer-events: none;
            }

            /* horizontal cards (compact for laptop screens) */
            .sv-ad {
                position: relative;
                display: flex;
                min-height: 226px;
                background: #fff;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 5px 20px rgba(60, 40, 160, .09);
                transition: transform .18s, box-shadow .18s;
            }

            .sv-ad:hover {
                transform: translateY(-3px);
                box-shadow: 0 14px 30px rgba(60, 40, 160, .17);
            }

            .sv-ad-img {
                position: relative;
                flex: 0 0 190px;
                background: linear-gradient(160deg, #ddd5fb, #cfc6f6);
            }

            .sv-ad-img img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .sv-ad-none {
                position: absolute;
                inset: 0;
                display: grid;
                place-items: center;
                color: #8f84c9;
                font-weight: 600;
                font-size: 14px;
            }

            .sv-ad-badge {
                position: absolute;
                left: 10px;
                bottom: 10px;
                z-index: 2;
                padding: 7px 13px;
                border-radius: 10px;
                background: var(--p);
                color: #fff;
                font-size: 14px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .sv-ad-body {
                flex: 1;
                min-width: 0;
                display: flex;
                flex-direction: column;
                gap: 9px;
                padding: 18px 22px 16px 20px;
            }

            .sv-ad-title {
                margin: 0;
                font-size: 18px;
                line-height: 1.4;
                font-weight: 600;
                color: var(--indigo);
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                word-break: break-word;
            }

            .sv-ad-title a::after {
                content: '';
                position: absolute;
                inset: 0;
                z-index: 1;
            }

            .sv-ad {
                cursor: pointer;
            }

            .sv-ad-line {
                width: 50px;
                height: 1px;
                background: #d9d3f1;
            }

            .sv-ad-desc {
                margin: 0;
                font-size: 14.5px;
                font-weight: 500;
                line-height: 1.55;
                color: #2a2360;
                word-break: break-word;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .sv-ad-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-top: auto;
            }

            .sv-ad-tag {
                padding: 6px 11px;
                border-radius: 9px;
                background: #fff;
                border: 1px solid #d2cbee;
                color: var(--indigo);
                font-size: 13px;
                font-weight: 600;
            }

            .sv-ad-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                font-size: 14px;
                font-weight: 500;
            }

            .sv-ad-loc {
                min-width: 0;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .sv-ad-acts {
                display: flex;
                gap: 8px;
                position: relative;
                z-index: 2;
                flex-shrink: 0;
            }

            .sv-circ {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                color: #fff;
                background: var(--p);
                transition: transform .15s;
            }

            .sv-circ svg {
                width: 17px;
                height: 17px;
            }

            .sv-circ:hover {
                transform: scale(1.1);
            }

            .sv-circ.wa {
                background: var(--ok);
            }

            .sv-ad.promo {
                background: var(--card);
                min-height: 250px;
                box-shadow: 0 8px 24px rgba(60, 40, 160, .1);
            }

            .sv-ad.promo .sv-ad-img {
                flex-basis: 215px;
            }

            .sv-ad.promo .sv-ad-tag {
                background: var(--chip);
                border-color: transparent;
            }

            .sv-ad.promo .sv-ad-line {
                background: #d2caf3;
            }

            .sv-empty {
                text-align: center;
                padding: 64px 20px;
                background: #fff;
                border: 1px dashed #cfc7f2;
                border-radius: 24px;
                color: var(--muted);
            }

            .sv-empty h3 {
                margin: 12px 0 6px;
                font-size: 22px;
                color: var(--ink);
            }

            .sv-empty button {
                margin-top: 16px;
                height: 46px;
                padding: 0 26px;
                border-radius: 14px;
                background: var(--p);
                color: #fff;
                font-weight: 700;
            }

            .sv-pager {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
                margin-top: 32px;
            }

            .sv-pg {
                min-width: 44px;
                height: 44px;
                padding: 0 10px;
                border-radius: 50%;
                border: 1px solid var(--line);
                background: #fff;
                font-weight: 700;
                font-size: 15px;
                display: inline-grid;
                place-items: center;
            }

            .sv-pg.wide {
                border-radius: 999px;
                padding: 0 20px;
                display: inline-flex;
                gap: 6px;
                align-items: center;
            }

            .sv-pg:hover:not(.cur):not(.dots):not(:disabled) {
                background: var(--card);
                border-color: var(--p);
            }

            .sv-pg.cur {
                background: var(--p);
                border-color: var(--p);
                color: #fff;
            }

            .sv-pg.dots {
                border: 0;
                background: none;
                cursor: default;
            }

            .sv-pg:disabled {
                opacity: .4;
                cursor: not-allowed;
            }

            /* ═════════ STATES SIDEBAR ═════════ */
            .sv-states {
                position: sticky;
                top: calc(var(--sv-offset) + 112px);
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 22px;
                overflow: hidden;
                box-shadow: 0 8px 22px rgba(60, 40, 160, .07);
            }

            .sv-states-head {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 20px 28px;
                background: var(--navy);
                color: #fff;
                font-size: 20px;
                font-weight: 700;
                text-transform: uppercase;
                text-align: left;
                cursor: default;
            }

            .sv-states-head .tg {
                display: none;
            }

            .sv-states ul {
                list-style: none;
                margin: 0;
                padding: 10px 0;
                max-height: calc(100vh - 270px);
                overflow-y: auto;
            }

            .sv-states li button {
                display: block;
                width: 100%;
                text-align: left;
                padding: 13px 28px;
                font-size: 17px;
                font-weight: 500;
                transition: background .12s, color .12s;
            }

            .sv-states li button:hover {
                background: #f4f1ff;
                color: var(--p);
            }

            .sv-states li button.active {
                background: var(--card);
                color: var(--p);
                font-weight: 800;
                box-shadow: inset 4px 0 0 var(--p);
            }

            /* ═════════ MODALS ═════════ */
            .sv-modal {
                position: fixed;
                inset: 0;
                z-index: 10100;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
                background: rgba(40, 30, 90, .5);
            }

            .sv-modal.open {
                display: flex;
            }

            .sv-box {
                width: min(960px, 100%);
                max-height: calc(100vh - 40px);
                display: flex;
                flex-direction: column;
                background: #fff;
                border-radius: 28px;
                overflow: hidden;
                box-shadow: 0 30px 80px rgba(20, 10, 80, .35);
            }

            .sv-box-head {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 28px 40px 20px;
                flex-shrink: 0;
            }

            .sv-box-head h3 {
                margin: 0;
                font-size: 18px;
                font-weight: 700;
                color: var(--navy);
            }

            .sv-x {
                position: absolute;
                left: 30px;
                top: 50%;
                transform: translateY(-40%);
                width: 40px;
                height: 40px;
                display: grid;
                place-items: center;
                border-radius: 50%;
            }

            .sv-x:hover {
                background: var(--field);
            }

            .sv-box-body {
                flex: 1;
                overflow-y: auto;
                padding: 0 40px 10px;
                overscroll-behavior: contain;
            }

            .sv-box-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 20px 40px;
                border-top: 1px solid var(--line);
                flex-shrink: 0;
                background: #fff;
            }

            .sv-reset {
                font-size: 17px;
                font-weight: 700;
                text-decoration: underline;
                padding: 8px 20px;
            }

            .sv-primary {
                height: 64px;
                min-width: 200px;
                padding: 0 30px;
                border-radius: 16px;
                background: var(--p);
                color: #fff !important;
                font-size: 17px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .02em;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
            }

            .sv-primary:hover {
                background: var(--p-dark);
            }

            .sv-sec {
                padding: 24px 0;
                border-bottom: 1px solid var(--line);
            }

            .sv-sec:last-child {
                border-bottom: 0;
            }

            .sv-sec h4 {
                margin: 0 0 18px;
                font-size: 18px;
                font-weight: 700;
            }

            .sv-checks {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px 24px;
            }

            .sv-ck {
                display: flex;
                align-items: center;
                gap: 14px;
                cursor: pointer;
                font-size: 16px;
                font-weight: 500;
                user-select: none;
                position: relative;
            }

            .sv-ck input {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .sv-ck i {
                width: 30px;
                height: 30px;
                flex-shrink: 0;
                border-radius: 8px;
                border: 1px solid #b9c3d3;
                background: #fff;
                display: grid;
                place-items: center;
                transition: all .12s;
            }

            .sv-ck i::after {
                content: '';
                width: 9px;
                height: 15px;
                border: solid #fff;
                border-width: 0 3px 3px 0;
                transform: rotate(45deg) translate(-1px, -1px);
                opacity: 0;
            }

            .sv-ck input:checked+i {
                background: var(--p);
                border-color: var(--p);
            }

            .sv-ck input:checked+i::after {
                opacity: 1;
            }

            .sv-ck input:focus-visible+i {
                box-shadow: 0 0 0 3px rgba(90, 61, 240, .3);
            }

            .sv-ck.more {
                display: none;
            }

            .sv-checks.show-all .sv-ck.more {
                display: flex;
            }

            .sv-showmore {
                margin-top: 18px;
                font-size: 17px;
                font-weight: 600;
                text-decoration: underline;
            }

            .sv-age {
                display: grid;
                grid-template-columns: auto 1fr 1fr;
                gap: 16px;
                align-items: center;
            }

            .sv-age label {
                font-size: 18px;
                font-weight: 700;
            }

            .sv-num {
                width: 100%;
                height: 60px;
                border: 1px solid var(--navy);
                border-radius: 10px;
                padding: 0 16px;
                font-size: 17px;
                outline: 0;
                background: #fff;
            }

            .sv-num:focus {
                box-shadow: 0 0 0 3px rgba(90, 61, 240, .2);
                border-color: var(--p);
            }

            .sv-hint {
                margin: 16px 0 0;
                font-size: 16px;
                color: var(--indigo);
            }

            .sv-grid2 {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .sv-grid2 .sv-select {
                width: 100%;
                height: 52px;
                font-size: 16px;
            }

            .sv-lbl {
                display: block;
                margin-bottom: 8px;
                font-size: 14px;
                font-weight: 700;
                color: var(--muted);
            }

            .sv-seg {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
            }

            .sv-seg button {
                height: 52px;
                border-radius: 12px;
                border: 1px solid var(--line);
                font-weight: 700;
                font-size: 15px;
                background: #fff;
            }

            .sv-seg button.active {
                background: var(--p);
                border-color: var(--p);
                color: #fff;
            }

            .sv-sf {
                display: flex;
                align-items: center;
                gap: 14px;
                height: 70px;
                padding: 0 22px;
                border: 1px solid #cfd8e6;
                border-radius: 20px;
                background: #fff;
            }

            .sv-sf svg {
                color: var(--p);
                flex-shrink: 0;
            }

            .sv-sf input {
                flex: 1;
                min-width: 0;
                border: 0;
                outline: 0;
                background: transparent;
                font-size: 18px;
                font-weight: 500;
            }

            .sv-sf:focus-within {
                border-color: var(--p);
                box-shadow: 0 0 0 3px rgba(90, 61, 240, .14);
            }

            .sv-sheet-body {
                padding-top: 26px;
                display: flex;
                flex-direction: column;
                gap: 22px;
            }

            body.sv-lock {
                overflow: hidden;
            }

            /* ═════════ SMALL DESKTOP ═════════ */
            @media (max-width: 1180px) {
                .sv-head-row {
                    gap: 12px;
                }

                .sv-logo {
                    font-size: 26px;
                }

                .sv-mini-pill {
                    width: 400px;
                }

                .sv-nav {
                    gap: 16px;
                }

                .sv-main {
                    grid-template-columns: minmax(0, 1fr) 270px;
                    gap: 22px;
                }

                .sv-ad-img {
                    flex-basis: 165px;
                }

                .sv-ad.promo .sv-ad-img {
                    flex-basis: 185px;
                }

                .sv-ad-title {
                    font-size: 17px;
                }

                .sv-states li button {
                    padding: 12px 22px;
                    font-size: 16px;
                }

                .sv-states-head {
                    padding: 18px 22px;
                    font-size: 18px;
                }
            }

            /* ═════════ MOBILE ═════════ */
            @media (max-width: 860px) {
                .sv-head-in {
                    padding: 0 12px;
                }

                .sv-head-row,
                .sv-head.open .sv-head-row {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    height: auto;
                    padding: 10px 0;
                    gap: 10px;
                }

                .sv-logo {
                    font-size: 22px;
                }

                .sv-logo i {
                    margin-left: 7px;
                    padding-left: 7px;
                }

                .sv-nav {
                    margin-left: auto;
                    gap: 12px;
                }

                .sv-nav a {
                    display: none;
                }

                .sv-acct {
                    display: none;
                }

                .sv-burger {
                    display: inline-flex;
                }

                .sv-mini {
                    order: 3;
                    width: 100%;
                    gap: 10px;
                }

                .sv-head.open .sv-mini {
                    visibility: visible;
                }

                .sv-mini-pill {
                    flex: 1;
                    width: auto;
                    height: 56px;
                    padding: 0 6px 0 22px;
                }

                .sv-mini-t {
                    text-align: left;
                    padding: 0;
                    font-size: 16px;
                }

                .sv-mini-go {
                    height: 44px;
                    padding: 0 22px;
                    font-size: 14px;
                }

                .sv-roundf {
                    width: 56px;
                    height: 56px;
                }

                .sv-exp,
                .sv-head.open .sv-exp,
                .sv-overlay {
                    display: none !important;
                }

                .sv-wrap {
                    padding: 0 12px 56px;
                }

                .sv-crumb {
                    padding: 14px 4px 12px;
                    font-size: 14px;
                }

                .sv-main {
                    grid-template-columns: minmax(0, 1fr);
                    gap: 20px;
                }

                .sv-rbar {
                    padding: 12px 14px;
                    border-radius: 16px;
                    margin-bottom: 14px;
                }

                .sv-count {
                    font-size: 15px;
                }

                .sv-sort span {
                    display: none;
                }

                .sv-sort .sv-select {
                    height: 38px;
                    max-width: 150px;
                    font-size: 13.5px;
                    padding-left: 12px;
                }

                .sv-rbar {
                    flex-wrap: nowrap;
                }

                .sv-count i {
                    width: 32px;
                    height: 32px;
                }

                .sv-list {
                    gap: 14px;
                }

                .sv-ad {
                    min-height: 0;
                    border-radius: 20px;
                    box-shadow: 0 4px 16px rgba(60, 40, 160, .1);
                }

                .sv-ad:hover {
                    transform: none;
                }

                .sv-ad-img,
                .sv-ad.promo .sv-ad-img {
                    flex: 0 0 108px;
                    min-height: 150px;
                }

                .sv-ad-body,
                .sv-ad.promo .sv-ad-body {
                    padding: 14px;
                    gap: 9px;
                }

                .sv-ad-title {
                    font-size: 16px;
                    line-height: 1.35;
                    font-weight: 700;
                }

                .sv-ad-line,
                .sv-ad-desc {
                    display: none;
                }

                .sv-ad-tags {
                    gap: 6px;
                    margin-top: 0;
                }

                .sv-ad-tag {
                    padding: 5px 10px;
                    font-size: 12px;
                    border-radius: 9px;
                }

                .sv-ad-tag:nth-child(n+4) {
                    display: none;
                }

                .sv-ad-foot {
                    margin-top: auto;
                    font-size: 12.5px;
                    align-items: flex-end;
                }

                .sv-ad-loc {
                    white-space: normal;
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    line-height: 1.35;
                    color: var(--muted);
                    font-weight: 600;
                }

                .sv-circ {
                    width: 34px;
                    height: 34px;
                }

                .sv-circ svg {
                    width: 16px;
                    height: 16px;
                }

                .sv-ad-acts {
                    gap: 6px;
                }

                .sv-ad-badge {
                    left: 8px;
                    bottom: 8px;
                    padding: 5px 9px;
                    font-size: 11px;
                    border-radius: 8px;
                }

                .sv-ad.promo {
                    flex-direction: column;
                    min-height: 0;
                }

                .sv-ad.promo .sv-ad-img {
                    flex: none;
                    width: 100%;
                    height: 250px;
                    min-height: 0;
                }

                .sv-ad.promo .sv-ad-body {
                    padding: 16px;
                    gap: 10px;
                }

                .sv-ad.promo .sv-ad-title {
                    font-size: 17px;
                }

                .sv-ad.promo .sv-ad-badge {
                    left: 12px;
                    bottom: 12px;
                    padding: 9px 14px;
                    font-size: 15px;
                    border-radius: 10px;
                }

                .sv-ad.promo .sv-ad-tag {
                    font-size: 13px;
                    padding: 7px 12px;
                }

                .sv-ad.promo .sv-ad-foot {
                    font-size: 13.5px;
                }

                .sv-states {
                    position: static;
                    border-radius: 18px;
                }

                .sv-states-head {
                    padding: 16px 18px;
                    background: var(--card);
                    color: var(--navy);
                    font-size: 17px;
                    cursor: pointer;
                    text-transform: none;
                }

                .sv-states-head .tg {
                    display: inline-block;
                    padding: 6px 14px;
                    border-radius: 999px;
                    background: #fff;
                    color: var(--p);
                    font-size: 13px;
                    font-weight: 700;
                }

                .sv-states ul {
                    display: none;
                    max-height: 340px;
                }

                .sv-states.open ul {
                    display: block;
                }

                .sv-modal {
                    padding: 0;
                    align-items: stretch;
                    background: #fff;
                }

                .sv-box {
                    width: 100%;
                    max-height: none;
                    height: 100%;
                    border-radius: 0;
                    box-shadow: none;
                }

                .sv-box-head {
                    padding: 16px 18px;
                    border-bottom: 1px solid var(--line);
                }

                .sv-box-head h3 {
                    font-size: 17px;
                }

                .sv-x {
                    left: 10px;
                    transform: translateY(-50%);
                }

                .sv-box-body {
                    padding: 0 20px 16px;
                }

                .sv-box-foot {
                    padding: 14px 18px calc(14px + env(safe-area-inset-bottom, 0px));
                    box-shadow: 0 -8px 20px rgba(30, 20, 90, .08);
                }

                .sv-primary {
                    height: 56px;
                    min-width: 0;
                    flex: 0 0 56%;
                }

                .sv-sec {
                    padding: 20px 0;
                }

                .sv-checks {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 16px;
                }

                .sv-age {
                    grid-template-columns: 1fr 1fr;
                }

                .sv-age label {
                    grid-column: 1 / -1;
                }

                .sv-num {
                    height: 54px;
                }

                .sv-grid2 {
                    grid-template-columns: 1fr;
                }

                .sv-chips {
                    gap: 12px;
                }

                .sv-cchip {
                    padding: 11px 20px;
                    font-size: 16px;
                }
            }

            @media (max-width: 380px) {
                .sv-logo {
                    font-size: 19px;
                }
            }

            @media (prefers-reduced-motion: reduce) {

                .sv-root *,
                .sv-modal {
                    animation: none !important;
                    transition: none !important;
                }
            }
        </style>
    @endpush

@section('content')
    @php
        $svFilters = $props['filters'] ?? [];
        $svMode = $props['mode'] ?? 'discover';
        $svStates = collect($props['states'] ?? []);
        $svCategories = collect($props['service_categories'] ?? []);
        $svResults = $props['results'] ?? [];
        $svAds = $svMode === 'results' ? $svResults['data'] ?? [] : $props['discover_ads'] ?? [];
        $svPage = $svMode === 'results' ? $svResults['current_page'] ?? 1 : 1;
        $svLast = $svMode === 'results' ? $svResults['last_page'] ?? 1 : 1;
        $svTotal = $svMode === 'results' ? $svResults['total'] ?? count($svAds) : count($svAds);

        $svStatesJs = $svStates
            ->map(
                fn($s) => [
                    'id' => $s['id'],
                    'name' => $s['name'],
                    'districts' => collect($s['districts'] ?? [])
                        ->map(fn($d) => ['id' => $d['id'], 'name' => $d['name']])
                        ->values(),
                ],
            )
            ->values();

        $svCatsJs = $svCategories
            ->map(
                fn($c) => [
                    'id' => $c['id'],
                    'name' => $c['name'],
                    'services' => collect($c['services'] ?? [])
                        ->map(fn($s) => ['id' => $s['id'], 'name' => $s['name']])
                        ->values(),
                ],
            )
            ->values();

        $svGenders = collect($props['genders'] ?? [])
            ->filter()
            ->values();
        if ($svGenders->isEmpty()) {
            $svGenders = collect(['female', 'male', 'transsexual']);
        }
        $svNats = collect($props['nationalities'] ?? [])
            ->filter()
            ->values();
    @endphp

    <div class="sv-root" id="svApp">
        {{-- ═════════ HEADER WITH SEARCH BAR ═════════ --}}
        <header class="sv-head" id="svHead">
            <div class="sv-head-in">
                <div class="sv-head-row">
                    <a href="{{ route('home') }}" class="sv-logo">Deep<b>Escorts</b><i>IN</i></a>

                    {{-- collapsed search (click to expand) --}}
                    <div class="sv-mini">
                        <button type="button" class="sv-mini-pill" id="svMini" aria-label="Open search">
                            <span class="sv-mini-t" id="svMiniT">Search Here</span>
                            <span class="sv-mini-go">Search</span>
                        </button>
                        <button type="button" class="sv-roundf" id="svMiniF" aria-label="Filters">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round">
                                <path d="M4 7h9M17 7h3M4 17h3M11 17h9" />
                                <circle cx="15" cy="7" r="2" />
                                <circle cx="9" cy="17" r="2" />
                            </svg>
                            <b class="sv-fcount">0</b>
                        </button>
                    </div>

                    <nav class="sv-nav">
                    <a class="sv-post" href="{{ route('ads.create') }}">Post your ad</a>
                        @auth
                            <button type="button" class="sv-acct" id="svAcct" aria-label="Account">
                            <span>Account</span>
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round">
                                <circle cx="12" cy="12" r="9.5" />
                                <circle cx="12" cy="10" r="3.2" />
                                <path d="M5.6 18.6c1.4-2.4 3.7-3.6 6.4-3.6s5 1.2 6.4 3.6" />
                            </svg>
                        </button>
                        @else
                            <a class="sv-login" href="{{ route('login') }}">Log in</a>
                        @endauth
                        
            
                        <button type="button" class="sv-burger" id="svBurger"
                            aria-label="Open menu"><span><i></i></span></button>
                    </nav>
                </div>

                {{-- expanded search (desktop) --}}
                <div class="sv-exp" id="svExp">
                    <div class="sv-exp-row">
                        <form class="sv-bar" id="svBar" role="search" action="{{ route('search') }}" method="GET"
                            autocomplete="off">
                            <div class="sv-bar-f"><label class="sv-sr" for="svQ">Looking for?</label><input
                                    type="text" id="svQ" name="q" placeholder="Looking for?"
                                    value="{{ $svFilters['q'] ?? '' }}"></div>
                            <span class="sv-bar-sep"></span>
                            <div class="sv-bar-f"><label class="sv-sr" for="svWhere">Where?</label><input type="text"
                                    id="svWhere" placeholder="Where?"></div>
                            <button type="submit" class="sv-go">Search</button>
                        </form>
                        <button type="button" class="sv-fbtn" id="svFBtn">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round">
                                <path d="M4 7h9M17 7h3M4 17h3M11 17h9" />
                                <circle cx="15" cy="7" r="2" />
                                <circle cx="9" cy="17" r="2" />
                            </svg>
                            Filters <b class="sv-fcount">0</b>
                        </button>
                    </div>
                    <div class="sv-sugg" id="svPanelSugg"></div>
                    <div class="sv-chips" id="svPanelChips"></div>
                </div>
            </div>
        </header>
        <div class="sv-overlay" id="svOverlay"></div>

        <div class="sv-wrap">
            <nav class="sv-crumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" aria-label="Home"><svg width="28" height="28" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                        <path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5Z" />
                    </svg></a>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="m9 6 6 6-6 6" />
                </svg>
                <span>Escort</span>
            </nav>

            <div class="sv-main">
                <main id="svResults">
                    <div class="sv-rbar">
                        <div class="sv-count">
                            <i><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M4 6h16M4 12h16M4 18h10" />
                                </svg></i>
                            <span><b id="svTotal">{{ number_format($svTotal) }}</b> active ads</span>
                        </div>
                        <label class="sv-sort"><span>Sort by</span>
                            <select class="sv-select" id="svSort" aria-label="Sort by">
                                <option value="latest">Latest</option>
                                <option value="promoted">Featured first</option>
                                <option value="most_viewed">Most viewed</option>
                            </select>
                        </label>
                    </div>

                    <div class="sv-pills" id="svPills"></div>
                    <div class="sv-list" id="svList" aria-live="polite"></div>
                    <div class="sv-pager" id="svPager"></div>
                </main>

                <aside class="sv-states" id="svStates">
                    <button type="button" class="sv-states-head" id="svStatesHead">
                        <span>Ads in India</span><span class="tg" id="svStatesTg">open</span>
                    </button>
                    <ul>
                        @foreach ($svStates as $s)
                            <li><button type="button" data-state="{{ $s['id'] }}">{{ $s['name'] }}</button></li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>

        {{-- ═════════ FILTERS MODAL ═════════ --}}
        <div class="sv-modal" id="svFilters" role="dialog" aria-modal="true" aria-label="Filters">
            <div class="sv-box">
                <div class="sv-box-head">
                    <button type="button" class="sv-x" data-close aria-label="Close"><svg width="22"
                            height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round">
                            <path d="M5 5l14 14M19 5 5 19" />
                        </svg></button>
                    <h3>Filters</h3>
                </div>
                <div class="sv-box-body">
                    <section class="sv-sec">
                        <h4>Gender</h4>
                        <div class="sv-checks" id="svGenderBox"></div>
                    </section>

                    <section class="sv-sec">
                        <div class="sv-age">
                            <label for="svAgeFrom">Age</label>
                            <input class="sv-num" type="number" inputmode="numeric" id="svAgeFrom" min="18"
                                max="99" placeholder="From">
                            <input class="sv-num" type="number" inputmode="numeric" id="svAgeTo" min="18"
                                max="99" placeholder="To" aria-label="Age to">
                        </div>
                        <p class="sv-hint">The minimum age is 18 years and the maximum is 99 years</p>
                    </section>

                    @if ($svNats->isNotEmpty())
                        <section class="sv-sec">
                            <h4>Nationality</h4>
                            <div class="sv-checks" id="svNatBox"></div>
                            <button type="button" class="sv-showmore" id="svNatMore" hidden>Show More</button>
                        </section>
                    @endif

                    <section class="sv-sec">
                        <h4>Category</h4>
                        <div class="sv-grid2">
                            <div>
                                <label class="sv-lbl" for="svCat">Category</label>
                                <select class="sv-select" id="svCat">
                                    <option value="">All categories</option>
                                    @foreach ($svCategories as $c)
                                        <option value="{{ $c['id'] }}">{{ $c['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="sv-lbl" for="svService">Service</label>
                                <select class="sv-select" id="svService" disabled>
                                    <option value="">All services</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <section class="sv-sec">
                        <h4>More</h4>
                        <label class="sv-ck" style="margin-bottom:20px"><input type="checkbox"
                                id="svFeatured"><i></i><span>Featured ads only</span></label>
                        <span class="sv-lbl">Posted</span>
                        <div class="sv-seg" id="svPosted">
                            <button type="button" data-v="anytime">Anytime</button>
                            <button type="button" data-v="today">Today</button>
                            <button type="button" data-v="week">This week</button>
                        </div>
                    </section>
                </div>
                <div class="sv-box-foot">
                    <button type="button" class="sv-reset" id="svFReset">Reset</button>
                    <button type="button" class="sv-primary" id="svFApply">Search</button>
                </div>
            </div>
        </div>

        {{-- ═════════ MOBILE SEARCH SHEET ═════════ --}}
        <div class="sv-modal" id="svSheet" role="dialog" aria-modal="true" aria-label="Search">
            <div class="sv-box">
                <div class="sv-box-head">
                    <button type="button" class="sv-x" data-close aria-label="Close"><svg width="22"
                            height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round">
                            <path d="M5 5l14 14M19 5 5 19" />
                        </svg></button>
                    <h3>Search</h3>
                </div>
                <div class="sv-box-body sv-sheet-body">
                    <label class="sv-sf">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        <input type="text" id="svMQ" placeholder="Looking for?" enterkeyhint="search"
                            autocomplete="off">
                    </label>
                    <div class="sv-sugg-wrap">
                        <label class="sv-sf">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z" />
                                <circle cx="12" cy="11" r="2" />
                            </svg>
                            <input type="text" id="svMWhere" placeholder="Where?" enterkeyhint="search"
                                autocomplete="off">
                        </label>
                        <div class="sv-sugg" id="svMSugg" style="margin-top:10px"></div>
                    </div>
                    <div class="sv-chips" id="svMChips"></div>
                </div>
                <div class="sv-box-foot">
                    <button type="button" class="sv-reset" id="svMReset">Reset</button>
                    <button type="button" class="sv-primary" id="svMApply">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        Search
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                'use strict';

                var STATES = @json($svStatesJs);
                var CATS = @json($svCatsJs);
                var GENDERS = @json($svGenders);
                var NATS = @json($svNats);
                var INIT = {
                    filters: @json($svFilters),
                    ads: @json($svAds),
                    page: {{ (int) $svPage }},
                    last: {{ (int) $svLast }},
                    total: {{ (int) $svTotal }}
                };
                var ENDPOINT =
                @json(route('search')); // same route as the page; the controller answers AJAX requests with JSON
                var AGE_LO = 18,
                    AGE_HI = 99;
                var POPULAR = ['Mumbai', 'Delhi', 'Bangalore', 'Hyderabad', 'Ahmedabad', 'Chennai', 'Kolkata', 'Surat',
                    'Pune'
                ];

                var $ = function(id) {
                    return document.getElementById(id);
                };
                var el = {
                    head: $('svHead'),
                    mini: $('svMini'),
                    miniT: $('svMiniT'),
                    miniF: $('svMiniF'),
                    fbtn: $('svFBtn'),
                    q: $('svQ'),
                    where: $('svWhere'),
                    bar: $('svBar'),
                    panelSugg: $('svPanelSugg'),
                    panelChips: $('svPanelChips'),
                    overlay: $('svOverlay'),
                    sort: $('svSort'),
                    total: $('svTotal'),
                    pills: $('svPills'),
                    list: $('svList'),
                    pager: $('svPager'),
                    results: $('svResults'),
                    states: $('svStates'),
                    statesHead: $('svStatesHead'),
                    statesTg: $('svStatesTg'),
                    filters: $('svFilters'),
                    gBox: $('svGenderBox'),
                    natBox: $('svNatBox'),
                    natMore: $('svNatMore'),
                    ageFrom: $('svAgeFrom'),
                    ageTo: $('svAgeTo'),
                    cat: $('svCat'),
                    service: $('svService'),
                    featured: $('svFeatured'),
                    posted: $('svPosted'),
                    fReset: $('svFReset'),
                    fApply: $('svFApply'),
                    sheet: $('svSheet'),
                    mq: $('svMQ'),
                    mwhere: $('svMWhere'),
                    msugg: $('svMSugg'),
                    mchips: $('svMChips'),
                    mreset: $('svMReset'),
                    mapply: $('svMApply')
                };

                var isMobile = function() {
                    return window.matchMedia('(max-width: 860px)').matches;
                };

                function arr(v) {
                    return Array.isArray(v) ? v.map(String) : (v ? [String(v)] : []);
                }

                function esc(s) {
                    var d = document.createElement('div');
                    d.textContent = s == null ? '' : String(s);
                    return d.innerHTML;
                }

                function plain(s) {
                    if (!s) return '';
                    var t = new DOMParser().parseFromString(String(s), 'text/html').body.textContent || '';
                    return t.replace(/\s+/g, ' ').trim();
                }

                function cap(s) {
                    s = String(s || '');
                    return s.charAt(0).toUpperCase() + s.slice(1);
                }

                function genderLabel(g) {
                    return /^trans/i.test(g) ? 'Transsexual Escorts' : cap(g);
                }

                var f = INIT.filters || {};
                var S = {
                    q: f.q || '',
                    district_id: f.district_id ? String(f.district_id) : '',
                    state_id: f.state_id ? String(f.state_id) : '',
                    gender: arr(f.gender),
                    nationality: arr(f.nationality),
                    age_min: f.age_min ? String(f.age_min) : '',
                    age_max: f.age_max ? String(f.age_max) : '',
                    service_category_id: f.service_category_id ? String(f.service_category_id) : '',
                    service_id: f.service_id ? String(f.service_id) : '',
                    featured: !!f.featured,
                    posted: f.posted || 'anytime',
                    sort: f.sort || 'latest'
                };

                /* ───── locations (states + districts) ───── */
                var LOCS = [];
                STATES.forEach(function(s) {
                    LOCS.push({
                        t: 's',
                        id: s.id,
                        name: s.name,
                        sub: 'State'
                    });
                    s.districts.forEach(function(d) {
                        LOCS.push({
                            t: 'd',
                            id: d.id,
                            name: d.name,
                            sub: s.name
                        });
                    });
                });

                function locName() {
                    var i, l;
                    if (S.district_id) {
                        for (i = 0; i < LOCS.length; i++) {
                            l = LOCS[i];
                            if (l.t === 'd' && String(l.id) === S.district_id) return l.name;
                        }
                    } else if (S.state_id) {
                        for (i = 0; i < LOCS.length; i++) {
                            l = LOCS[i];
                            if (l.t === 's' && String(l.id) === S.state_id) return l.name;
                        }
                    }
                    return '';
                }

                function setLoc(l) {
                    S.district_id = l && l.t === 'd' ? String(l.id) : '';
                    S.state_id = l && l.t === 's' ? String(l.id) : '';
                }

                function matchLoc(text) {
                    text = (text || '').trim().toLowerCase();
                    if (!text) return null;
                    return LOCS.filter(function(x) {
                            return x.name.toLowerCase() === text;
                        })[0] ||
                        LOCS.filter(function(x) {
                            return x.name.toLowerCase().indexOf(text) > -1;
                        })[0] || null;
                }

                function chipLoc(label) {
                    var low = label.toLowerCase();
                    return LOCS.filter(function(x) {
                            return x.t === 'd' && x.name.toLowerCase() === low;
                        })[0] ||
                        LOCS.filter(function(x) {
                            return x.t === 'd' && x.name.toLowerCase().indexOf(low) > -1;
                        })[0] ||
                        LOCS.filter(function(x) {
                            return x.t === 's' && x.name.toLowerCase().indexOf(low) > -1;
                        })[0] || null;
                }
                var CHIPS = [];
                POPULAR.forEach(function(label) {
                    var l = chipLoc(label);
                    if (l && !CHIPS.some(function(c) {
                            return c.loc.t === l.t && c.loc.id === l.id;
                        })) CHIPS.push({
                        label: label,
                        loc: l
                    });
                });
                var chipsHtml = CHIPS.map(function(c, i) {
                    return '<button type="button" class="sv-cchip" data-i="' + i + '">' + esc(c.label) +
                    '</button>';
                }).join('');
                el.panelChips.innerHTML = chipsHtml;
                el.mchips.innerHTML = chipsHtml;

                /* ───── autocomplete ───── */
                var PIN =
                    '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z"/><circle cx="12" cy="11" r="2"/></svg>';

                function picker(input, box, onPick, onType) {
                    var list = [],
                        act = -1,
                        term = '';

                    function paint() {
                        if (!list.length) {
                            box.innerHTML = '<div class="sv-sugg-none">No matching location found</div>';
                            return;
                        }
                        box.innerHTML = list.map(function(l, i) {
                            var n = esc(l.name),
                                at = l.name.toLowerCase().indexOf(term.toLowerCase());
                            if (term && at > -1) n = esc(l.name.slice(0, at)) + '<mark>' + esc(l.name.slice(at, at +
                                term.length)) + '</mark>' + esc(l.name.slice(at + term.length));
                            return '<div class="sv-sugg-item' + (i === act ? ' act' : '') + '" data-i="' + i +
                                '"><span class="sv-sugg-ic">' + PIN + '</span><span><span class="sv-sugg-name">' +
                                n + '</span><span class="sv-sugg-sub">' + esc(l.sub) + '</span></span></div>';
                        }).join('');
                    }

                    function update() {
                        term = input.value.trim();
                        if (!term) {
                            list = [];
                            box.innerHTML = '';
                            box.classList.remove('open');
                            if (onType) onType(false);
                            return;
                        }
                        list = LOCS.filter(function(l) {
                            return l.name.toLowerCase().indexOf(term.toLowerCase()) > -1;
                        }).slice(0, 8);
                        act = -1;
                        paint();
                        box.classList.add('open');
                        if (onType) onType(true);
                    }

                    function reset() {
                        list = [];
                        box.innerHTML = '';
                        box.classList.remove('open');
                        if (onType) onType(false);
                    }
                    input.addEventListener('input', update);
                    input.addEventListener('keydown', function(e) {
                        if (!box.classList.contains('open')) return;
                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            act = Math.min(act + 1, list.length - 1);
                            paint();
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            act = Math.max(act - 1, 0);
                            paint();
                        } else if (e.key === 'Enter' && list[act]) {
                            e.preventDefault();
                            onPick(list[act]);
                            reset();
                        }
                    });
                    box.addEventListener('mousedown', function(e) {
                        var it = e.target.closest('.sv-sugg-item');
                        if (!it) return;
                        e.preventDefault();
                        onPick(list[+it.dataset.i]);
                        reset();
                    });
                    return {
                        reset: reset
                    };
                }

                /* ───── header: collapsed → expanded search (desktop) ───── */
                function openPanel() {
                    if (isMobile()) return;
                    el.head.classList.add('open');
                    el.overlay.classList.add('open');
                    setTimeout(function() {
                        el.q.focus();
                    }, 30);
                }

                function closePanel() {
                    el.head.classList.remove('open');
                    el.overlay.classList.remove('open');
                }

                function panelTyping(on) {
                    el.panelChips.style.display = on ? 'none' : '';
                }

                var panelPick = picker(el.where, el.panelSugg, function(l) {
                    setLoc(l);
                    closePanel();
                    syncUI();
                    run(1);
                }, panelTyping);
                el.q.addEventListener('focus', function() {
                    panelPick.reset();
                });
                el.where.addEventListener('focus', function() {
                    el.where.select();
                });
                el.overlay.addEventListener('click', closePanel);
                el.panelChips.addEventListener('click', function(e) {
                    var b = e.target.closest('.sv-cchip');
                    if (!b) return;
                    setLoc(CHIPS[+b.dataset.i].loc);
                    closePanel();
                    syncUI();
                    run(1);
                });

                /* ───── account menu (uses the layout's menu, same as app.blade.php) ───── */
                var hoverMQ = window.matchMedia('(hover: hover) and (min-width: 861px)');
                var acctTimer = null;

                function realAcctBtn() {
                    return document.getElementById('acctBtn');
                }

                function acctMenu() {
                    return document.getElementById('acctMenu');
                }

                function acctIsOpen() {
                    var m = acctMenu();
                    return !!(m && m.classList.contains('on'));
                }

                function toggleAcct() {
                    var r = realAcctBtn();
                    if (r) r.click();
                }

                function openAcct() {
                    clearTimeout(acctTimer);
                    if (!acctIsOpen()) toggleAcct();
                }

                function closeAcct() {
                    clearTimeout(acctTimer);
                    if (acctIsOpen()) toggleAcct();
                }

                function closeAcctSoon() {
                    clearTimeout(acctTimer);
                    acctTimer = setTimeout(closeAcct, 220);
                }

                // mobile burger: toggle the slide-in drawer
                var burger = $('svBurger');
                if (burger) burger.addEventListener('click', function(e) {
                    e
                .stopPropagation(); // the layout closes the menu on outside clicks, so stop this click reaching it
                    toggleAcct();
                });

                // desktop Account button: click opens, hover opens (like the layout header)
                var acctBtn = $('svAcct');
                var menuEl = acctMenu();
                if (acctBtn) {
                    acctBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        if (hoverMQ.matches) openAcct();
                        else toggleAcct();
                    });
                    acctBtn.addEventListener('mouseenter', function() {
                        if (hoverMQ.matches) openAcct();
                    });
                    acctBtn.addEventListener('mouseleave', function() {
                        if (hoverMQ.matches) closeAcctSoon();
                    });
                }
                if (menuEl) {
                    menuEl.addEventListener('mouseenter', function() {
                        if (hoverMQ.matches) clearTimeout(acctTimer);
                    });
                    menuEl.addEventListener('mouseleave', function() {
                        if (hoverMQ.matches) closeAcctSoon();
                    });
                }

                el.mini.addEventListener('click', function() {
                    if (isMobile()) openSheet();
                    else openPanel();
                });

                el.bar.addEventListener('submit', function(e) {
                    e.preventDefault();
                    S.q = el.q.value.trim();
                    var t = el.where.value.trim();
                    if (!t) setLoc(null);
                    else if (t !== locName()) setLoc(matchLoc(t));
                    closePanel();
                    panelPick.reset();
                    syncUI();
                    run(1);
                });

                /* ───── mobile search sheet ───── */
                var pend = null;

                function sheetTyping(on) {
                    el.mchips.style.display = on ? 'none' : '';
                }
                var sheetPick = picker(el.mwhere, el.msugg, function(l) {
                    pend = l;
                    el.mwhere.value = l.name;
                }, sheetTyping);

                function openSheet() {
                    el.mq.value = S.q;
                    el.mwhere.value = locName();
                    pend = null;
                    sheetPick.reset();
                    openModal(el.sheet);
                }
                el.mchips.addEventListener('click', function(e) {
                    var b = e.target.closest('.sv-cchip');
                    if (!b) return;
                    pend = CHIPS[+b.dataset.i].loc;
                    el.mwhere.value = pend.name;
                });
                el.mreset.addEventListener('click', function() {
                    el.mq.value = '';
                    el.mwhere.value = '';
                    pend = null;
                    sheetPick.reset();
                });

                function sheetApply() {
                    S.q = el.mq.value.trim();
                    var t = el.mwhere.value.trim();
                    if (!t) setLoc(null);
                    else if (pend && pend.name === t) setLoc(pend);
                    else if (t !== locName()) setLoc(matchLoc(t));
                    closeModals();
                    syncUI();
                    run(1);
                }
                el.mapply.addEventListener('click', sheetApply);
                [el.mq, el.mwhere].forEach(function(i) {
                    i.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' && !el.msugg.classList.contains('open')) {
                            e.preventDefault();
                            sheetApply();
                        }
                    });
                });

                /* ───── filters modal ───── */
                el.gBox.innerHTML = GENDERS.map(function(g) {
                    return '<label class="sv-ck"><input type="checkbox" name="g" value="' + esc(g) +
                        '"><i></i><span>' + esc(genderLabel(g)) + '</span></label>';
                }).join('');
                if (el.natBox) {
                    el.natBox.innerHTML = NATS.map(function(n, i) {
                        return '<label class="sv-ck' + (i >= 6 ? ' more' : '') +
                            '"><input type="checkbox" name="n" value="' + esc(n) + '"><i></i><span>' + esc(n) +
                            '</span></label>';
                    }).join('');
                    if (NATS.length > 6) {
                        el.natMore.hidden = false;
                        el.natMore.addEventListener('click', function() {
                            var on = el.natBox.classList.toggle('show-all');
                            el.natMore.textContent = on ? 'Show Less' : 'Show More';
                        });
                    }
                }

                function fillServices(catId, selected) {
                    el.service.innerHTML = '<option value="">All services</option>';
                    var cat = CATS.filter(function(c) {
                        return String(c.id) === String(catId);
                    })[0];
                    if (!cat) {
                        el.service.disabled = true;
                        return;
                    }
                    el.service.disabled = false;
                    cat.services.forEach(function(s) {
                        var o = document.createElement('option');
                        o.value = s.id;
                        o.textContent = s.name;
                        if (String(s.id) === String(selected)) o.selected = true;
                        el.service.appendChild(o);
                    });
                }

                function setPosted(v) {
                    [].forEach.call(el.posted.children, function(b) {
                        b.classList.toggle('active', b.dataset.v === v);
                    });
                }

                function getPosted() {
                    var a = el.posted.querySelector('.active');
                    return a ? a.dataset.v : 'anytime';
                }

                function loadFilters() {
                    [].forEach.call(el.gBox.querySelectorAll('input'), function(i) {
                        i.checked = S.gender.indexOf(i.value) > -1;
                    });
                    if (el.natBox)[].forEach.call(el.natBox.querySelectorAll('input'), function(i) {
                        i.checked = S.nationality.indexOf(i.value) > -1;
                    });
                    el.ageFrom.value = S.age_min;
                    el.ageTo.value = S.age_max;
                    el.cat.value = S.service_category_id;
                    fillServices(S.service_category_id, S.service_id);
                    el.featured.checked = S.featured;
                    setPosted(S.posted);
                    if (el.natBox && S.nationality.some(function(v) {
                            return NATS.indexOf(v) >= 6;
                        })) {
                        el.natBox.classList.add('show-all');
                        el.natMore.textContent = 'Show Less';
                    }
                }

                function clearFilterFields() {
                    [].forEach.call(el.filters.querySelectorAll('input[type=checkbox]'), function(i) {
                        i.checked = false;
                    });
                    el.ageFrom.value = '';
                    el.ageTo.value = '';
                    el.cat.value = '';
                    fillServices('', '');
                    setPosted('anytime');
                }

                function clampAge(v) {
                    v = parseInt(v, 10);
                    if (isNaN(v)) return '';
                    return String(Math.min(AGE_HI, Math.max(AGE_LO, v)));
                }

                function applyFilters() {
                    S.gender = [].map.call(el.gBox.querySelectorAll('input:checked'), function(i) {
                        return i.value;
                    });
                    S.nationality = el.natBox ? [].map.call(el.natBox.querySelectorAll('input:checked'), function(i) {
                        return i.value;
                    }) : [];
                    var a = clampAge(el.ageFrom.value),
                        b = clampAge(el.ageTo.value);
                    if (a && b && +a > +b) {
                        var t = a;
                        a = b;
                        b = t;
                    }
                    S.age_min = a;
                    S.age_max = b;
                    S.service_category_id = el.cat.value;
                    S.service_id = el.service.value;
                    S.featured = el.featured.checked;
                    S.posted = getPosted();
                    closeModals();
                    syncUI();
                    run(1);
                }

                function openFilters() {
                    closePanel();
                    loadFilters();
                    openModal(el.filters);
                }
                el.fbtn.addEventListener('click', openFilters);
                el.miniF.addEventListener('click', openFilters);
                el.cat.addEventListener('change', function() {
                    fillServices(el.cat.value, '');
                });
                el.posted.addEventListener('click', function(e) {
                    var b = e.target.closest('button');
                    if (b) setPosted(b.dataset.v);
                });
                el.fReset.addEventListener('click', clearFilterFields);
                el.fApply.addEventListener('click', applyFilters);

                /* ───── modal plumbing ───── */
                function openModal(m) {
                    m.classList.add('open');
                    document.body.classList.add('sv-lock');
                }

                function closeModals() {
                    el.filters.classList.remove('open');
                    el.sheet.classList.remove('open');
                    document.body.classList.remove('sv-lock');
                }
                [el.filters, el.sheet].forEach(function(m) {
                    m.addEventListener('mousedown', function(e) {
                        if (e.target === m && !isMobile()) closeModals();
                    });
                    m.querySelector('[data-close]').addEventListener('click', closeModals);
                });
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeModals();
                        closePanel();
                    }
                });
                window.addEventListener('resize', function() {
                    if (isMobile()) closePanel();
                });

                /* ───── sidebar states ───── */
                el.states.addEventListener('click', function(e) {
                    var b = e.target.closest('[data-state]');
                    if (!b) return;
                    var id = b.dataset.state;
                    if (S.state_id === id && !S.district_id) {
                        S.state_id = '';
                    } else {
                        S.state_id = id;
                        S.district_id = '';
                    }
                    syncUI();
                    run(1);
                });
                el.statesHead.addEventListener('click', function() {
                    if (!isMobile()) return;
                    var on = el.states.classList.toggle('open');
                    el.statesTg.textContent = on ? 'close' : 'open';
                });
                el.sort.addEventListener('change', function() {
                    S.sort = el.sort.value;
                    run(1);
                });

                /* ───── pills + counters ───── */
                function pillsData() {
                    var p = [];
                    if (S.q) p.push({
                        k: 'q',
                        label: '“' + S.q + '”'
                    });
                    var ln = locName();
                    if (ln) p.push({
                        k: 'loc',
                        label: ln
                    });
                    S.gender.forEach(function(g) {
                        p.push({
                            k: 'gender',
                            v: g,
                            label: genderLabel(g)
                        });
                    });
                    S.nationality.forEach(function(n) {
                        p.push({
                            k: 'nationality',
                            v: n,
                            label: n
                        });
                    });
                    if (S.age_min || S.age_max) p.push({
                        k: 'age',
                        label: 'Age ' + (S.age_min || AGE_LO) + '–' + (S.age_max || AGE_HI)
                    });
                    if (S.service_category_id) {
                        var c = CATS.filter(function(x) {
                            return String(x.id) === S.service_category_id;
                        })[0];
                        if (c) p.push({
                            k: 'cat',
                            label: c.name
                        });
                    }
                    if (S.service_id) {
                        var sn = '';
                        CATS.forEach(function(c) {
                            c.services.forEach(function(s) {
                                if (String(s.id) === S.service_id) sn = s.name;
                            });
                        });
                        if (sn) p.push({
                            k: 'service',
                            label: sn
                        });
                    }
                    if (S.featured) p.push({
                        k: 'featured',
                        label: 'Featured'
                    });
                    if (S.posted !== 'anytime') p.push({
                        k: 'posted',
                        label: S.posted === 'today' ? 'Today' : 'This week'
                    });
                    return p;
                }

                function filterCount() {
                    return S.gender.length + S.nationality.length + (S.age_min || S.age_max ? 1 : 0) + (S
                        .service_category_id ? 1 : 0) + (S.service_id ? 1 : 0) + (S.featured ? 1 : 0) + (S.posted !==
                        'anytime' ? 1 : 0);
                }

                function syncUI() {
                    el.q.value = S.q;
                    el.where.value = locName();
                    el.sort.value = S.sort;
                    var bits = [];
                    if (S.q) bits.push(S.q);
                    if (locName()) bits.push(locName());
                    el.miniT.textContent = bits.length ? bits.join(' · ') : 'Search Here';
                    [].forEach.call(el.states.querySelectorAll('[data-state]'), function(b) {
                        b.classList.toggle('active', !S.district_id && b.dataset.state === S.state_id);
                    });
                    var p = pillsData();
                    el.pills.innerHTML = p.map(function(x) {
                        return '<span class="sv-pill">' + esc(x.label) + '<button type="button" data-k="' + x.k +
                            '" data-v="' + esc(x.v || '') + '" aria-label="Remove">✕</button></span>';
                    }).join('') + (p.length > 1 ?
                        '<button type="button" class="sv-pill-clear" data-k="all">Clear all</button>' : '');
                    var n = filterCount();
                    [].forEach.call(document.querySelectorAll('.sv-fcount'), function(b) {
                        b.textContent = n;
                        b.classList.toggle('on', n > 0);
                    });
                }

                function clearAll() {
                    S.q = '';
                    S.district_id = '';
                    S.state_id = '';
                    S.gender = [];
                    S.nationality = [];
                    S.age_min = '';
                    S.age_max = '';
                    S.service_category_id = '';
                    S.service_id = '';
                    S.featured = false;
                    S.posted = 'anytime';
                }
                el.pills.addEventListener('click', function(e) {
                    var b = e.target.closest('button');
                    if (!b) return;
                    var k = b.dataset.k,
                        v = b.dataset.v;
                    if (k === 'all') clearAll();
                    else if (k === 'q') S.q = '';
                    else if (k === 'loc') setLoc(null);
                    else if (k === 'gender') S.gender = S.gender.filter(function(x) {
                        return x !== v;
                    });
                    else if (k === 'nationality') S.nationality = S.nationality.filter(function(x) {
                        return x !== v;
                    });
                    else if (k === 'age') {
                        S.age_min = '';
                        S.age_max = '';
                    } else if (k === 'cat') {
                        S.service_category_id = '';
                        S.service_id = '';
                    } else if (k === 'service') S.service_id = '';
                    else if (k === 'featured') S.featured = false;
                    else if (k === 'posted') S.posted = 'anytime';
                    syncUI();
                    run(1);
                });

                /* ───── card renderer ───── */
                var EYE =
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
                var WA =
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21l1.65-4.9A8.5 8.5 0 1 1 8 19.4L3 21Z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.4-1.9-.9-.8.8a4 4 0 0 1-1.9-1.9l.8-.8-.9-1.9L9 9.5Z"/></svg>';

                function card(ad) {
                    var promo = !!ad.is_promoted;
                    var first = ad.image_urls && ad.image_urls[0];
                    var src = ad.cover_image_url || (first && (first.thumbnail_url || first.url)) || '';
                    var badge = promo ? '<span class="sv-ad-badge">Featured</span>' : '';

                    var tags = [];
                    if (ad.age) tags.push(ad.age + ' y');
                    (ad.services || []).slice(0, 6).forEach(function(t) {
                        tags.push(t);
                    });
                    var tagsHtml = tags.map(function(t) {
                        return '<span class="sv-ad-tag">' + esc(t) + '</span>';
                    }).join('');

                    var loc = [ad.gender ? cap(ad.gender) : '', ad.location_label || ''].filter(Boolean).join(' | ');
                    var wa = String(ad.whatsapp_number || '').replace(/\D/g, '');
                    var acts = '<a class="sv-circ" href="' + esc(ad.url) + '" aria-label="View ad">' + EYE + '</a>' +
                        (wa ? '<a class="sv-circ wa" href="https://wa.me/' + wa +
                            '" target="_blank" rel="noopener" aria-label="WhatsApp">' + WA + '</a>' : '');

                    return '<article class="sv-ad' + (promo ? ' promo' : '') + '">' +
                        '<div class="sv-ad-img">' + (src ? '<img src="' + esc(src) + '" alt="' + esc(plain(ad.title)) +
                            '" loading="lazy" data-alt="' + esc(first ? first.url : '') + '">' :
                            '<div class="sv-ad-none">No image</div>') + badge + '</div>' +
                        '<div class="sv-ad-body">' +
                        '<h3 class="sv-ad-title"><a href="' + esc(ad.url) + '">' + esc(plain(ad.title) || 'Untitled') +
                        '</a></h3>' +
                        '<div class="sv-ad-line"></div>' +
                        (plain(ad.description) ? '<p class="sv-ad-desc">' + esc(plain(ad.description)) + '</p>' : '') +
                        '<div class="sv-ad-tags">' + tagsHtml + '</div>' +
                        '<div class="sv-ad-foot"><span class="sv-ad-loc">' + esc(loc) + '</span><span class="sv-ad-acts">' +
                        acts + '</span></div>' +
                        '</div></article>';
                }

                function emptyHtml() {
                    return '<div class="sv-empty"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg><h3>No ads found</h3><p>Try changing your filters or search term.</p><button type="button" data-action="reset">Clear all filters</button></div>';
                }

                /* ───── pagination ───── */
                function pageList(cur, last) {
                    var out = [],
                        prev = null;
                    for (var i = 1; i <= last; i++) {
                        if (i === 1 || i === last || Math.abs(i - cur) <= 1) {
                            if (prev !== null) {
                                if (i - prev === 2) out.push(prev + 1);
                                else if (i - prev > 2) out.push('…');
                            }
                            out.push(i);
                            prev = i;
                        }
                    }
                    return out;
                }

                function renderPager(cur, last) {
                    if (last <= 1) {
                        el.pager.innerHTML = '';
                        return;
                    }
                    var h = '<button class="sv-pg wide" data-page="' + (cur - 1) + '"' + (cur <= 1 ? ' disabled' : '') +
                        '>← <span>Prev</span></button>';
                    pageList(cur, last).forEach(function(p) {
                        h += p === '…' ? '<span class="sv-pg dots">…</span>' : '<button class="sv-pg' + (p === cur ?
                            ' cur' : '') + '" data-page="' + p + '">' + p + '</button>';
                    });
                    h += '<button class="sv-pg wide" data-page="' + (cur + 1) + '"' + (cur >= last ? ' disabled' : '') +
                        '><span>Next</span> →</button>';
                    el.pager.innerHTML = h;
                }

                function render(items, total, cur, last) {
                    el.list.innerHTML = items.length ? items.map(card).join('') : emptyHtml();
                    el.total.textContent = Number(total).toLocaleString();
                    renderPager(cur, last);
                }
                el.pager.addEventListener('click', function(e) {
                    var b = e.target.closest('.sv-pg');
                    if (!b || b.disabled || b.classList.contains('dots')) return;
                    var p = parseInt(b.dataset.page, 10);
                    if (p > 0) run(p);
                });
                // broken thumbnail -> try the full image -> then a clean placeholder
                el.list.addEventListener('error', function(e) {
                    var img = e.target;
                    if (!img || img.tagName !== 'IMG') return;
                    var alt = img.getAttribute('data-alt');
                    if (alt && img.getAttribute('src') !== alt) {
                        img.setAttribute('data-alt', '');
                        img.src = alt;
                        return;
                    }
                    var ph = document.createElement('div');
                    ph.className = 'sv-ad-none';
                    ph.textContent = 'No image';
                    img.replaceWith(ph);
                }, true);
                el.list.addEventListener('click', function(e) {
                    var b = e.target.closest('[data-action]');
                    if (!b) return;
                    if (b.dataset.action === 'reset') {
                        clearAll();
                        syncUI();
                    }
                    run(1);
                });

                /* ───── search request ───── */
                function buildQuery(page) {
                    var p = new URLSearchParams();
                    if (S.q) p.set('q', S.q);
                    if (S.district_id) p.set('district_id', S.district_id);
                    else if (S.state_id) p.set('state_id', S.state_id);
                    S.gender.forEach(function(g) {
                        p.append('gender[]', g);
                    });
                    S.nationality.forEach(function(n) {
                        p.append('nationality[]', n);
                    });
                    if (S.age_min && +S.age_min > AGE_LO) p.set('age_min', S.age_min);
                    if (S.age_max && +S.age_max < AGE_HI) p.set('age_max', S.age_max);
                    if (S.service_category_id) p.set('service_category_id', S.service_category_id);
                    if (S.service_id) p.set('service_id', S.service_id);
                    if (S.featured) p.set('featured', '1');
                    if (S.posted !== 'anytime') p.set('posted', S.posted);
                    if (S.sort !== 'latest') p.set('sort', S.sort);
                    if (page > 1) p.set('page', page);
                    return p.toString();
                }

                var ctrl = null;

                function run(page) {
                    page = page || 1;
                    if (ctrl) ctrl.abort();
                    ctrl = new AbortController();
                    var qs = buildQuery(page);
                    el.list.classList.add('loading');

                    // "_ajax=1" + no-store keep this JSON response from ever being cached as the page itself
                    fetch(ENDPOINT + '?' + (qs ? qs + '&' : '') + '_ajax=1', {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            cache: 'no-store',
                            signal: ctrl.signal
                        })
                        .then(function(r) {
                            if (!r.ok) throw new Error('HTTP ' + r.status);
                            return r.json();
                        })
                        .then(function(d) {
                            var isRes = d.mode === 'results';
                            var items = isRes ? ((d.results && d.results.data) || []) : (d.discover_ads || []);
                            var total = isRes ? ((d.results && d.results.total) || items.length) : items.length;
                            var cur = isRes ? ((d.results && d.results.current_page) || 1) : 1;
                            var last = isRes ? ((d.results && d.results.last_page) || 1) : 1;
                            render(items, total, cur, last);
                            history.replaceState({}, '', qs ? '?' + qs : location.pathname);
                            var top = el.results.getBoundingClientRect().top + window.pageYOffset - 130;
                            window.scrollTo({
                                top: Math.max(0, top),
                                behavior: 'smooth'
                            });
                        })
                        .catch(function(e) {
                            if (e.name === 'AbortError') return;
                            console.error(e);
                            el.list.innerHTML =
                                '<div class="sv-empty"><h3>Something went wrong</h3><p>Please try again.</p><button type="button" data-action="retry">Retry</button></div>';
                        })
                        .then(function() {
                            el.list.classList.remove('loading');
                        });
                }

                /* ───── init ───── */
                syncUI();
                render(INIT.ads || [], INIT.total, INIT.page, INIT.last);
            })();
        </script>
    @endpush
@endsection
