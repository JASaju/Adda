@php($size = $size ?? 40)
@if($person->avatar)
<img class="avatar" src="/u/{{ $person->id }}/avatar?v={{ crc32($person->avatar) }}" alt="" width="{{ $size }}" height="{{ $size }}" style="width:{{ $size }}px;height:{{ $size }}px">
@else
<span class="avatar" aria-hidden="true" style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ (int) ($size * .45) }}px">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>
@endif
