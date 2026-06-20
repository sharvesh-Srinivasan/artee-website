<div class="form-group">
    <label>Company Name</label>
    <input type="text" class="form-control" name="company_name" value="{{ old('company_name', $settings->company_name ?? '') }}">
</div>

<div class="form-group">
    <label>Company Logo</label>
    @if($settings->company_logo ?? false)
        <img src="{{ asset('storage/' . $settings->company_logo) }}" height="50" class="d-block mb-2">
    @endif
    <input type="file" class="form-control-file" name="company_logo">
</div>

<div class="form-group">
    <label>Company Phone</label>
    <input type="text" class="form-control" name="company_phone" value="{{ old('company_phone', $settings->company_phone ?? '') }}">
</div>

<div class="form-group">
    <label>Company Email</label>
    <input type="email" class="form-control" name="company_email" value="{{ old('company_email', $settings->company_email ?? '') }}">
</div>

<div class="form-group">
    <label>Company Address</label>
    <textarea class="form-control" name="company_address" rows="3">{{ old('company_address', $settings->company_address ?? '') }}</textarea>
</div>