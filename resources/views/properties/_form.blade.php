@php $editing = isset($property); @endphp

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Judul Properti</label>
    <input name="title" class="form-control" value="{{ old('title', $property->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select" required>
        <option value="">Pilih kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $property->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $property->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" name="price" class="form-control" value="{{ old('price', $property->price ?? '') }}" required>
</div>

<div class="row">
    @foreach(['land_area'=>'Luas Tanah (m²)', 'building_area'=>'Luas Bangunan (m²)', 'bedrooms'=>'Kamar Tidur', 'bathrooms'=>'Kamar Mandi', 'floors'=>'Jumlah Lantai'] as $field => $label)
        <div class="col-md-6 mb-3">
            <label class="form-label">{{ $label }}</label>
            <input type="number" name="{{ $field }}" class="form-control"
                   value="{{ old($field, $property->$field ?? '') }}">
        </div>
    @endforeach
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <input name="address" class="form-control" value="{{ old('address', $property->address ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kota/Kabupaten</label>
        <input name="city" class="form-control" value="{{ old('city', $property->city ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Provinsi</label>
        <input name="province" class="form-control" value="{{ old('province', $property->province ?? '') }}" required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Kode Pos</label>
    <input name="postal_code" class="form-control" value="{{ old('postal_code', $property->postal_code ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Foto Properti</label>
    <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
    <small class="text-muted">Pilih satu atau beberapa foto.</small>
</div>
