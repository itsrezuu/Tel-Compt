@php
    $initialTags = is_array($selectedTags ?? null) ? $selectedTags : [];
@endphp

<div class="form-group tag-editor" data-tag-editor
    data-empty-message="{{ $emptyMessage }}"
    data-required-message="{{ $requiredMessage }}"
    data-too-long-message="{{ $tooLongMessage }}"
    data-duplicate-message="{{ $duplicateMessage }}"
    data-remove-label="{{ $removeLabel }}"
>
    <label for="{{ $editorId }}Input" class="form-label">
        {{ $label }}
    </label>

    <div class="tag-input-wrapper">
        <input
            type="text"
            id="{{ $editorId }}Input"
            class="form-control"
            placeholder="{{ $placeholder }}"
            maxlength="100"
            autocomplete="off"
            list="{{ $editorId }}AvailableTags"
            aria-describedby="{{ $editorId }}Hint"
            data-tag-input
        >

        <button
            type="button"
            class="btn-add-tag"
            data-add-tag
        >
            + Tambah
        </button>
    </div>

    <small class="form-hint" id="{{ $editorId }}Hint">
        {{ $hint }}
    </small>

    <p class="tag-feedback" data-tag-feedback role="status" aria-live="polite" hidden></p>
    <div class="tag-list" data-tag-list aria-live="polite"></div>

    <datalist id="{{ $editorId }}AvailableTags">
        @foreach ($availableTags as $availableTag)
            <option value="{{ $availableTag }}"></option>
        @endforeach
    </datalist>

    <div data-tag-hidden-inputs>
        @foreach ($initialTags as $initialTag)
            @if (is_string($initialTag))
                <input type="hidden" name="tags[]" value="{{ $initialTag }}">
            @endif
        @endforeach
    </div>

    @error('tags')
        <div class="error-message">{{ $message }}</div>
    @enderror

    @if ($errors->has('tags.*'))
        @foreach ($errors->get('tags.*') as $messages)
            @foreach ($messages as $message)
                <div class="error-message">{{ $message }}</div>
            @endforeach
        @endforeach
    @endif
</div>
