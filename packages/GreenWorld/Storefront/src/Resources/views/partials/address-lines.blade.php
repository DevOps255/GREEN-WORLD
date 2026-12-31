@php
    $lines = is_array($address->address) ? $address->address : preg_split('/\R/', (string) $address->address);
    $country = core()->countries()->firstWhere('code', $address->country);
@endphp

{{ $address->first_name }} {{ $address->last_name }}<br>
@if ($address->company_name)
    {{ $address->company_name }}<br>
@endif
@foreach (array_filter($lines) as $line)
    {{ $line }}<br>
@endforeach
{{ trim($address->postcode.' '.$address->city) }}<br>
@if ($address->state)
    {{ $address->state }},
@endif
{{ $country ? $country->name : $address->country }}<br>
{{ $address->phone }}
