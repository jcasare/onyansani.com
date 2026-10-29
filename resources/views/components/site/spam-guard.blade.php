{{-- Honeypot + render timestamp; checked by App\Http\Requests\SpamProtectedRequest --}}
<div class="hidden" aria-hidden="true">
    <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
</div>
<input type="hidden" name="_rendered" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
