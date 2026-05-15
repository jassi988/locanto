@extends('layouts.app')
@section('title', 'Post Ad – Deep Escorts')

@section('content')
<div
    data-react-root
    data-component="PostAdPage"
    data-props='@json($props ?? [])'>
</div>
@endsection
