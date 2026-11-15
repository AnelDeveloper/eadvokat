{{-- Titles and notes are typed by users: HTML-escape them and neutralise Markdown (links, emphasis). --}}
@php($md = fn (string $text): string => preg_replace('/([\\\\`*_{}\[\]()#+!|<>~-])/', '\\\\$1', e($text)))
@php($line = fn (string $sub): string => $sub !== '' ? "  \n  ".$md($sub) : '')
<x-mail::message>
{{ __('verification.mail_greeting') }}

{{ __('reminders.digest_intro', ['date' => $dateLabel]) }}

@if (count($hearings) > 0)
## {{ __('reminders.digest_hearings') }}

@foreach ($hearings as $row)
- **{{ $row['time'] }}** · {!! $md($row['title']) !!}{!! $line($row['sub']) !!}
@endforeach

@endif
@if (count($deadlines) > 0)
## {{ __('reminders.digest_deadlines') }}

@foreach ($deadlines as $row)
- **{!! $md($row['title']) !!}**{!! $line($row['sub']) !!}
@endforeach

@endif
@if (count($reminders) > 0)
## {{ __('reminders.digest_reminders') }}

@foreach ($reminders as $row)
- {!! $row['time'] ? '**'.$md($row['time']).'** · ' : '' !!}{!! $md($row['title']) !!}{!! $line($row['sub']) !!}
@endforeach

@endif
<x-mail::button :url="$url">
{{ __('reminders.digest_action') }}
</x-mail::button>

{!! $md($officeName) !!}

<x-mail::subcopy>
{{ __('reminders.digest_footer') }}
</x-mail::subcopy>
</x-mail::message>
