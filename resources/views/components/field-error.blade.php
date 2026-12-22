@props(['name'])
@error($name)
    <p class="field-error"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>{{ $message }}</span></p>
@enderror
