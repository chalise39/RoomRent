@extends('layouts.app', ['title' => 'Edit Property'])

@section('content')
    @include('properties.partials.form', [
        'titleText' => 'Edit property',
        'submitText' => 'Save changes',
        'action' => route('properties.update', $property->id),
        'method' => 'PUT',
        'property' => $property,
        'images' => $images,
        'existingImages' => $existingImages,
        'features' => $features,
        'costLabel' => $costs['edit'] > 0 ? $costs['edit'].' coins will be deducted when you save changes.' : 'Editing is free right now.',
    ])
@endsection
