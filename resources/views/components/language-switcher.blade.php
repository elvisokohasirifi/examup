@props(['variant' => 'backpack'])

<form method="POST" action="{{ route('locale.store') }}" class="{{ $variant === 'exam' ? 'shrink-0' : 'd-inline-block' }}">
    @csrf
    <label class="{{ $variant === 'exam' ? 'sr-only' : 'visually-hidden' }}" for="language-switcher">{{ __('common.language') }}</label>
    <select id="language-switcher" name="locale" onchange="this.form.submit()" class="{{ $variant === 'exam' ? 'rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm outline-none transition hover:border-amber-300 focus:border-amber-400' : 'form-select form-select-sm' }}">
        @foreach (config('app.supported_locales') as $locale => $label)
            <option value="{{ $locale }}" @selected(app()->isLocale($locale))>{{ $label }}</option>
        @endforeach
    </select>
    <noscript><button type="submit" class="btn btn-sm btn-outline-secondary mt-1">{{ __('common.change_language') }}</button></noscript>
</form>
