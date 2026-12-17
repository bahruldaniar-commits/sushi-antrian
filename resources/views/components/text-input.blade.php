@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-shu focus:ring-shu rounded-md shadow-sm']) !!}>
