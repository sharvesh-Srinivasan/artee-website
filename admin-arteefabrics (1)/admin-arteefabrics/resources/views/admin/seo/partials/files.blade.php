<div class="form-group">
    <label>robots.txt Content</label>
    <textarea class="form-control" name="robots_txt" rows="10">{{ old('robots_txt', $settings->robots_txt ?? File::get(public_path('robots.txt'))) }}</textarea>
</div>

<div class="form-group">
    <label>.htaccess Content</label>
    <textarea class="form-control" name="htaccess" rows="10">{{ old('htaccess', $settings->htaccess ?? File::get(public_path('.htaccess'))) }}</textarea>
</div>