@extends('layouts.app', ['title' => 'Add Property'])

@section('content')
    @include('properties.partials.form', [
        'titleText' => 'List a property',
        'submitText' => 'Submit for approval',
        'action' => route('properties.store'),
        'method' => 'POST',
        'property' => null,
        'images' => '',
        'existingImages' => [],
        'features' => '',
        'costLabel' => $costs['list'] > 0 ? $costs['list'].' coins will be deducted when you submit.' : 'Listing is free right now.',
    ])
@endsection
