@extends('layout')
@section('title', ($titleKey && isset($siteTitles[$titleKey])) ? $siteTitles[$titleKey] : $title)
@section('body')
<h1>{{ ($titleKey && isset($siteTitles[$titleKey])) ? $siteTitles[$titleKey] : $title }}</h1>
@if($join ?? false)<form method="post" action="/spaces/{{ $space }}/join">@csrf<button>Join or follow</button></form>@endif
@if($kinds)@include('composer')@endif
@include('posts')
@endsection
