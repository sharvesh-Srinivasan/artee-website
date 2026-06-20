<div class="form-group">
    <label>Default Meta Title</label>
   {{ old('meta_title', $settings->meta_title ?? '') }}
</div>

<div class="form-group">
    <label>Default Meta Description</label>
          {{ old('meta_description', $settings->meta_description ?? '') }}

</div>

<div class="form-group">
    <label>Default Meta Keywords</label>
   {{ old('meta_keywords', $settings->meta_keywords ?? '') }}
</div>