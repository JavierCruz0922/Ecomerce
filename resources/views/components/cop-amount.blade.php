@props(['amount'])
{{ preg_replace('/\B(?=(?:[0-9]{3})+(?![0-9]))/', '.', (string) $amount) }}
