@extends('layout')
@section('title', 'Edit profile')
@section('body')
<h1>Edit profile</h1>
<form class="card edit-post" method="post" action="/profile" enctype="multipart/form-data">@csrf @method('PUT')
<div class="person-id">@include('avatar', ['person' => $user, 'size' => 88])
<label>Profile photo (JPG, PNG or WEBP, up to 2 MB)<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"></label></div>
@if($user->avatar)<label class="check"><input type="checkbox" name="remove_avatar" value="1"> Remove my photo</label>@endif
<label>Name<input name="name" value="{{ old('name', $user->name) }}" maxlength="80" required></label>
<label>Bio<textarea name="bio" rows="2" maxlength="200">{{ old('bio', $user->bio) }}</textarea></label>
<label>Mobile number<input type="tel" name="mobile" value="{{ old('mobile', $user->mobile) }}" maxlength="20" placeholder="01712345678" autocomplete="tel"></label>
<label>Address<textarea name="address" rows="2" maxlength="255" autocomplete="street-address">{{ old('address', $user->address) }}</textarea></label>
<label>Date of birth<input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" min="1900-01-02" max="{{ now()->subDay()->format('Y-m-d') }}"></label>
<label>Gender<select name="gender">
<option value="">Prefer not to say</option>
@foreach(['female' => 'Female', 'male' => 'Male', 'other' => 'Other'] as $value => $label)
<option value="{{ $value }}" @selected(old('gender', $user->gender) === $value)>{{ $label }}</option>
@endforeach
</select></label>
<label>Who can see your mobile, address, date of birth and gender<select name="details_visibility">
@foreach(['private' => 'Only me', 'friends' => 'Friends', 'public' => 'All members'] as $value => $label)
<option value="{{ $value }}" @selected(old('details_visibility', $user->details_visibility ?? 'private') === $value)>{{ $label }}</option>
@endforeach
</select></label>
<div class="actions"><button>Save profile</button><a href="/u/{{ $user->id }}">Cancel</a></div>
</form>
@endsection
