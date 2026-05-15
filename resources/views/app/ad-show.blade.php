@extends('layouts.app')
@section('title', ($title ?? 'Ad') . ' – Deep Escorts')

@section('content')
<div
    data-react-root
    data-component="AdShowPage"
    data-props='@json($props ?? [])'>
</div>
@endsection
