@extends('layouts.app')
@section('title', 'Admin – Deep Escorts')

@section('content')
<div
    data-react-root
    data-component="AdminDashboardPage"
    data-props='@json($props ?? [])'>
</div>
@endsection
