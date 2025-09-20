<x-mail::message>
# Introduction

The body of your message.
{{-- resources/views/emails/reset-code.blade.php --}}
@component('mail::message')
# Code de réinitialisation

Utilisez le code suivant pour réinitialiser votre mot de passe :

## {{ $code }}

Ce code expire dans **15 minutes**.
@endcomponent


<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
