@extends('layout')
@section('title', $siteTitles['admin.site_titles'] ?? 'শিরোনাম সম্পাদনা')
@section('body')
<section class="title-editor">
    <div class="app-heading">
        <div>
            <span class="eyebrow">{{ $siteTitles['admin.site_titles'] ?? 'শিরোনাম সম্পাদনা' }}</span>
            <h1>{{ $siteTitles['admin.site_titles'] ?? 'শিরোনাম সম্পাদনা' }}</h1>
            <p>{{ $siteTitles['admin.site_titles.description'] ?? 'ওয়েবসাইটের শিরোনাম ও নেভিগেশন লেখা এখানে সম্পাদনা করুন।' }}</p>
        </div>
    </div>
    <form class="title-editor-form" method="post" action="{{ route('admin.site-titles.update') }}">
        @csrf
        @foreach($titles as $title)
            <label class="title-editor-row" for="title-{{ $title->id }}">
                <span><strong>{{ $title->slug }}</strong><small>{{ strtoupper($title->locale) }}</small></span>
                <textarea id="title-{{ $title->id }}" name="titles[{{ $title->id }}]" maxlength="500" required>{{ old('titles.'.$title->id, $title->value) }}</textarea>
            </label>
        @endforeach
        <button class="button-primary" type="submit">{{ $siteTitles['admin.site_titles.save'] ?? 'সব শিরোনাম সংরক্ষণ করুন' }}</button>
    </form>
</section>
@endsection
