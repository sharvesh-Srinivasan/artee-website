<div class="form-group">
    <label>Google Verification Code</label>
    <input type="text" class="form-control" name="google_verification" value="{{ old('google_verification', $settings->google_verification ?? '') }}">
</div>

<div class="form-group">
    <label>Bing Verification Code</label>
    <input type="text" class="form-control" name="bing_verification" value="{{ old('bing_verification', $settings->bing_verification ?? '') }}">
</div>

<div class="form-group">
    <label>Yandex Verification Code</label>
    <input type="text" class="form-control" name="yandex_verification" value="{{ old('yandex_verification', $settings->yandex_verification ?? '') }}">
</div>

<div class="form-group">
    <label>Baidu Verification Code</label>
    <input type="text" class="form-control" name="baidu_verification" value="{{ old('baidu_verification', $settings->baidu_verification ?? '') }}">
</div>