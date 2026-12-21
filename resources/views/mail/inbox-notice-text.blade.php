{{ $title }}

@foreach ($rows as $label => $value)
{{ $label }}: {{ $value }}
@endforeach

{{ $text }}

Open in admin: {{ $link }}
