@extends('layouts.app', ['title' => 'eSewa Debug'])

@section('content')
    <section class="hero">
        <div class="eyebrow">eSewa Debug</div>
        <h1 style="max-width: 12ch;">Inspect the exact posted payload.</h1>
        <p>Use this page to compare the generated request values with the official eSewa requirements and your merchant setup.</p>
    </section>

    <section class="two-col">
        <div class="section">
            <div class="eyebrow">Runtime Config</div>
            <h2>Current environment values</h2>
            <div class="table-wrap" style="margin-top:16px;">
                <table>
                    <tbody>
                        <tr><th>Package</th><td>{{ $package['name'] }}</td></tr>
                        <tr><th>Amount</th><td>{{ $package['price'] }}</td></tr>
                        <tr><th>Environment</th><td>{{ $config['environment'] }}</td></tr>
                        <tr><th>Product Code</th><td>{{ $config['product_code'] }}</td></tr>
                        <tr><th>Secret Key Length</th><td>{{ $config['secret_key_length'] }}</td></tr>
                        <tr><th>Form URL</th><td>{{ $config['form_url'] }}</td></tr>
                        <tr><th>APP_URL</th><td>{{ $config['app_url'] }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <div class="eyebrow">Signature Input</div>
            <h2>String used for HMAC</h2>
            <div class="list-card" style="margin-top:16px;">
                <code style="white-space: pre-wrap; word-break: break-all;">{{ $signature_message }}</code>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="eyebrow">Posted Fields</div>
        <h2>Exact eSewa request body</h2>
        <div class="table-wrap" style="margin-top:16px;">
            <table>
                <thead>
                    <tr><th>Field</th><th>Value</th></tr>
                </thead>
                <tbody>
                    @foreach ($fields as $name => $value)
                        <tr>
                            <td>{{ $name }}</td>
                            <td><code style="white-space: pre-wrap; word-break: break-all;">{{ $value }}</code></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <div class="eyebrow">Manual Submit</div>
        <h2>Test this exact payload</h2>
        <form method="POST" action="{{ $config['form_url'] }}" style="display:grid; gap:12px;">
            @foreach ($fields as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <button class="btn btn-primary" type="submit">Submit exact eSewa payload</button>
        </form>
    </section>
@endsection
