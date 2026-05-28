@props([
'name' => 'required'
])

@error($name)
    <p class="text-error text-xs">{{ $message }}</p>
@enderror