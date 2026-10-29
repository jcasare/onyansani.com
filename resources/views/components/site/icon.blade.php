@props(['name'])
{{ \App\Support\Icons::svg($name, $attributes->get('class', '')) }}
