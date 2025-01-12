@component('mail::message')
# {{ $title }}

{{ $introduction }}

@component('mail::button', ['url' => $action_url])
{{ $action_text }}
@endcomponent

{{ $closing }}

Thanks,  
{{ config('app.name') }}
@endcomponent