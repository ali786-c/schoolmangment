@extends('payment.layouts.master')

@section('content')
    <div class="loader-container">
        <div class="loader"></div>
        <h1>{{ _lang('Redirecting to Pvit') }}</h1>
    </div>

    @php
        $payerInfo = is_array($payment_data->payer_information)
            ? (object) $payment_data->payer_information
            : json_decode($payment_data->payer_information ?? '{}');
        $amount = number_format((float) $payment_data->payment_amount, 2, '.', '');
        $callbackUrl = route('pvit.callBack', ['payment_id' => $payment_data->id]);
    @endphp

    <form id="pvit-form" method="POST" action="https://mypvit.com/pvit-secure-full-api.kk">
        <input type="hidden" name="tel_marchand" value="{{ $config_val['mc_tel_merchant'] ?? '' }}">
        <input type="hidden" name="montant" value="{{ $amount }}">
        <input type="hidden" name="ref" value="{{ $payment_data->id }}">
        <input type="hidden" name="tel_client" value="{{ $payerInfo->phone ?? '' }}">
        <input type="hidden" name="token" value="{{ $config_val['access_token'] ?? '' }}">
        <input type="hidden" name="action" value="payer">
        <input type="hidden" name="service" value="RESTFUL">
        <input type="hidden" name="operateur" value="{{ $config_val['mc_merchant_code'] ?? '' }}">
        <input type="hidden" name="redirect" value="{{ $callbackUrl }}">
    </form>

    <script type="text/javascript">
        "use strict";
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("pvit-form").submit();
        });
    </script>
@endsection
