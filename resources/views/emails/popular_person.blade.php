@component('mail::message')
    # Popular Person Alert

    Person **{{ $person->name }} (ID: {{ $person->id }})** has received
    **{{ $person->likesReceived()->where('type', 'like')->count() }}** likes.

    - Age: {{ $person->age }}
    - Location: {{ $person->location ?? 'N/A' }}

    @component('mail::button', ['url' => config('app.url') . "/people/{$person->id}"])
        View Person
    @endcomponent

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
