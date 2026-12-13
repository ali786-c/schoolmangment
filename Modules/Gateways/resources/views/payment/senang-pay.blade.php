@extends('payment.layouts.master')

@section('content')
    <div class="loader-container">
        <div class="loader"></div>
        <h1>{{ _lang('Redirecting to SenangPay') }}</h1>
    </div>

    @php
        $merchantId = $config['merchant_id'] ?? '';
        $secretKey = $config['secret_key'] ?? '';
        $orderId = $payment_data->id;
        $detail = 'Payment for ' . $orderId;
        $amount = number_format((float) $payment_data->payment_amount, 2, '.', '');
        $hash = md5($secretKey . $detail . $amount . $orderId);
        $gatewayUrl = 'https://app.senangpay.my/payment/' . $merchantId;
    @endphp

    <form id="senang-pay-form" method="POST" action="{{ $gatewayUrl }}">
        <input type="hidden" name="detail" value="{{ $detail }}">
        <input type="hidden" name="amount" value="{{ $amount }}">
        <input type="hidden" name="order_id" value="{{ $orderId }}">
        <input type="hidden" name="hash" value="{{ $hash }}">
        <input type="hidden" name="name" value="{{ $payer->name ?? '' }}">
        <input type="hidden" name="email" value="{{ $payer->email ?? '' }}">
        <input type="hidden" name="phone" value="{{ $payer->phone ?? '' }}">
    </form>

    <script type="text/javascript">
        "use strict";
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("senang-pay-form").submit();
        });
    </script>
@endsection
