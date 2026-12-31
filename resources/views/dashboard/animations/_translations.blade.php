{{-- Per-language animation name and video for the mobile app. Empty fields fall back to English. --}}
@php
    $locales = array_diff_key(config('app.api_locale_names'), ['en' => '']);
@endphp
<div class="col-md-12 mt-2">
    <h5 class="mb-1">{{ __('Translations') }}</h5>
    <p class="text-muted small mb-3">{{ __('Optional. Any language left empty shows the English name and video in the app.') }}</p>

    <ul class="nav nav-tabs" role="tablist">
        @foreach ($locales as $locale => $label)
            <li class="nav-item">
                <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#anim-tr-{{ $locale }}" role="tab">{{ __($label) }}</button>
            </li>
        @endforeach
    </ul>
    <div class="tab-content border border-top-0 rounded-bottom p-4">
        @foreach ($locales as $locale => $label)
            @php($translation = isset($animation) ? $animation->translation($locale) : null)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="anim-tr-{{ $locale }}" role="tabpanel"
                dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
                <div class="row">
                    <div class="mb-4 col-md-12">
                        <label class="form-label" for="tr-{{ $locale }}-name">{{ __('Animation Name') }} ({{ __($label) }})</label>
                        <input class="form-control @error("translations.$locale.name") is-invalid @enderror" type="text"
                            id="tr-{{ $locale }}-name" name="translations[{{ $locale }}][name]"
                            value="{{ old("translations.$locale.name", $translation?->name) }}" />
                        @error("translations.$locale.name")
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                    <div class="mb-2 col-md-12" dir="ltr">
                        <label class="form-label" for="tr-{{ $locale }}-video">{{ __('Video') }} ({{ __($label) }})</label>
                        <input class="form-control @error("translation_videos.$locale") is-invalid @enderror" type="file"
                            id="tr-{{ $locale }}-video" name="translation_videos[{{ $locale }}]" accept="video/mp4,video/quicktime,video/webm,.mp4,.mov,.webm" />
                        @error("translation_videos.$locale")
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                        @if ($translation?->video)
                            <div class="d-flex align-items-center gap-3 mt-2">
                                <a class="btn btn-link px-0" href="{{ asset($translation->video) }}" target="_blank">{{ __('View Video') }}</a>
                                <label class="form-check-label small">
                                    <input class="form-check-input me-1" type="checkbox" name="remove_translation_video[{{ $locale }}]" value="1">
                                    {{ __('Remove this video') }}
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
