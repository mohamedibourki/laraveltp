<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $client->name ?? '') }}">
    @error('name')<div class="text-danger">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $client->email ?? '') }}">
    @error('email')<div class="text-danger">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="phone" class="form-label">Phone</label>
    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $client->phone ?? '') }}">
    @error('phone')<div class="text-danger">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="address" class="form-label">Address</label>
    <textarea class="form-control" id="address" name="address">{{ old('address', $client->address ?? '') }}</textarea>
    @error('address')<div class="text-danger">{{ $message }}</div>@enderror
</div>