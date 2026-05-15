@extends('layouts.app')
@section('title', 'Dashboard – Deep Escorts')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:16px;padding:24px;">
    <div style="font-size:48px;">🐼</div>
    <h1 style="font-size:24px;font-weight:900;color:#111;">Welcome, {{ auth()->user()->name }}!</h1>
    <p style="color:#999;font-size:14px;">You are logged in to Deep Escorts.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
        <a href="{{ route('ads.create') }}" style="background:#f05a00;color:#fff;text-decoration:none;border:none;border-radius:12px;padding:12px 28px;font-size:14px;font-weight:800;font-family:'Nunito',sans-serif;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;">
            Post Ad
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:#111;color:#fff;border:none;border-radius:12px;padding:12px 28px;font-size:14px;font-weight:800;font-family:'Nunito',sans-serif;cursor:pointer;">
                Log out
            </button>
        </form>
    </div>
</div>
@endsection