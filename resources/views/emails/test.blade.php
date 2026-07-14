@component('mail::message')
# Hello!

{{ $messageContent }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent
