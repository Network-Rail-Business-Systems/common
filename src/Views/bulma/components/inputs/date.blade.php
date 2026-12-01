@props([
    'field',
])

@php
    use Carbon\Carbon;

    $dayName = "{$field->name}-day";
    $monthName = "{$field->name}-month";
    $yearName = "{$field->name}-year";

    if (is_a($field->value, Carbon::class) === true) {
        $day = $field->value->day;
        $month = $field->value->month;
        $year = $field->value->year;
    } else {
        $day = $field->value['day'] ?? null;
        $month = $field->value['month'] ?? null;
        $year = $field->value['year'] ?? null;
    }
@endphp

<input
    name="{{ $field->name }}"
    type="hidden"
    value="1"
/>

<div class="field is-grouped">
    <div class="control" style="width: 4rem;">
        <label
            class="label"
            for="{{ $field->id }}-day"
        >
            Day
        </label>

        <input
            class="input"
            id="{{ $field->id }}-day"
            inputmode="numeric"
            name="{{ $dayName }}"
            type="text"
            value="{{ old($dayName, $day) }}"
        />
    </div>

    <div class="control" style="width: 4rem;">
        <label
            class="label"
            for="{{ $field->id }}-month"
        >
            Month
        </label>

        <input
            class="input"
            id="{{ $field->id }}-month"
            inputmode="numeric"
            name="{{ $monthName }}"
            type="text"
            value="{{ old($monthName, $month) }}"
        />
    </div>

    <div class="control"  style="width: 6rem;">
        <label
            class="label"
            for="{{ $field->id }}-year"
        >
            Year
        </label>

        <input
            class="input"
            id="{{ $field->id }}-year"
            inputmode="numeric"
            name="{{ $yearName }}"
            type="text"
            value="{{ old($yearName, $year) }}"
        />
    </div>
</div>
