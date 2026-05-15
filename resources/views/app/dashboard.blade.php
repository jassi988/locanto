@extends('layouts.app')
@section('title', 'Dashboard – Deep Escorts')

@section('content')
<div
    data-react-root
    data-component="UserDashboardPage"
    data-props='@json($props ?? [])'>
</div>
@endsection
