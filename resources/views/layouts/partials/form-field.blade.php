@php
    $fieldType = $type ?? 'text';
    $isSelect = $fieldType === 'select';
    $isTextarea = $fieldType === 'textarea';
    $isCheckbox = $fieldType === 'checkbox';
    $inputId = $id ?? $name;
@endphp

@if ($isCheckbox)
    <label class="bs-check mt-2" for="{{ $inputId }}">
        <input
            id="{{ $inputId }}"
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value ?? '1' }}"
            @checked(old($name, $checked ?? false))
            @if(!empty($required)) required @endif
        >
        <span>{{ $label }}</span>
    </label>
    @error($name)
        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
    @enderror
@else
    <div>
        <label for="{{ $inputId }}" class="bs-label">
            {{ $label }}
        </label>

        @if ($isSelect)
            <select
                id="{{ $inputId }}"
                name="{{ $name }}"
                @if(!empty($required)) required @endif
                class="bs-input bs-input--select @error($name) bs-input--error @enderror"
            >
                @foreach (($options ?? []) as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" @selected((string) old($name, $value ?? '') === (string) $optionValue)>
                        {{ $optionLabel }}
                    </option>
                @endforeach
            </select>
        @elseif ($isTextarea)
            <textarea
                id="{{ $inputId }}"
                name="{{ $name }}"
                rows="{{ $rows ?? 4 }}"
                @if(!empty($required)) required @endif
                placeholder="{{ $placeholder ?? '' }}"
                class="bs-input @error($name) bs-input--error @enderror"
            >{{ old($name, $value ?? '') }}</textarea>
        @else
            <input
                id="{{ $inputId }}"
                type="{{ $fieldType }}"
                name="{{ $name }}"
                value="{{ old($name, $value ?? '') }}"
                @if(!empty($required)) required @endif
                placeholder="{{ $placeholder ?? '' }}"
                class="bs-input @error($name) bs-input--error @enderror"
            >
        @endif

        @error($name)
            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
        @enderror
    </div>
@endif
