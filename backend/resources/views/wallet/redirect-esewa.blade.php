@extends('layouts.app', ['title' => 'Redirecting to eSewa'])

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="eyebrow">eSewa Redirect</div>
            <h2>Redirecting to eSewa checkout</h2>
            <p>Please wait while we send your payment request to the official eSewa hosted form.</p>

            <form id="esewa-payment-form" method="POST" action="{{ $formAction }}">
                @foreach ($fields as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach
                <button class="btn btn-primary" type="submit">Continue to eSewa</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('esewa-payment-form').submit();
    </script>
@endsection
