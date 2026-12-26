@extends('layout')
@section('title', 'Upload storage check')
@section('body')
<h1>Upload storage check</h1>
<dl class="card details">@foreach($facts as $name => $value)<dt>{{ $name }}</dt><dd>{{ $value }}</dd>@endforeach</dl>
@if($missing)<div class="card"><p><b>Missing files</b></p>@foreach($missing as $m)<p class="muted">{{ $m }}</p>@endforeach</div>@endif
@endsection
