@php($line = fn (string $sub): string => $sub !== '' ? "  \n  ".e($sub) : '')
<x-mail::message>
{{ __('verification.mail_greeting') }}

{{ __('reminders.digest_intro', ['date' => $dateLabel]) }}

@if (count($hearings) > 0)
## {{ __('reminders.digest_hearings') }}

@foreach ($hearings as $row)
- **{{ $row['time'] }}** · {{ $row['title'] }}{!! $line($row['sub']) !!}
@endforeach

@endif
@if (count($deadlines) > 0)
## {{ __('reminders.digest_deadlines') }}

@foreach ($deadlines as $row)
- **{{ $row['title'] }}**{!! $line($row['sub']) !!}
@endforeach

@endif
@if (count($reminders) > 0)
## {{ __('reminders.digest_reminders') }}

@foreach ($reminders as $row)
- {!! $row['time'] ? '**'.e($row['time']).'** · ' : '' !!}{{ $row['title'] }}{!! $line($row['sub']) !!}
@endforeach

@endif
<x-mail::button :url="$url">
{{ __('reminders.digest_action') }}
</x-mail::button>

{{ $officeName }}

<x-mail::subcopy>
{{ __('reminders.digest_footer') }}
</x-mail::subcopy>
</x-mail::message>
