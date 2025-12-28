<x-mail::message>
# Welcome {{ $user->name }}

Your account has been created. Here are your credentials:

- Email: {{ $user->email }}
- Temporary Password: **{{ $temporaryPassword }}**

Please log in and change your password immediately after your first sign in.

<x-mail::button :url="config('app.url')">
Open {{ config('app.name') }}
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
