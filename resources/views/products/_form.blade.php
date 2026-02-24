<div class="mb-3">
    <label for="client_id" class="form-label">Client</label>
    <select name="client_id" id="client_id" class="form-select">
        <option value="">-- choose --</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ old('client_id', $product->client_id ?? '') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
        @endforeach
    </select>
    @error('client_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name ?? '') }}">
    @error('name')<div class="text-danger">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" id="description" name="description">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')<div class="text-danger">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="price" class="form-label">Price</label>
    <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $product->price ?? '') }}">
    @error('price')<div class="text-danger">{{ $message }}</div>@enderror
</div>