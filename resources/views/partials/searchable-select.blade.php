<?php
/**
 * Expected variables:
 * - $name (string) : select name
 * - $options (iterable) : key => label
 * - $selected : selected value
 * - $id (optional) : element id
 * - $placeholder (optional) : placeholder label
 * - $class (optional) : extra classes
 */
?>
<select name="{{ $name ?? 'select' }}" id="{{ $id ?? $name ?? 'select' }}" class="form-select choices-select {{ $class ?? '' }}">
    @if(isset($placeholder))
        <option value="">{{ $placeholder }}</option>
    @endif
    @foreach($options as $val => $label)
        <option value="{{ $val }}" {{ (string)($selected ?? '') === (string)$val ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
</select>
