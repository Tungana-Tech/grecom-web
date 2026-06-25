<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Order Confirmation') }}</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <!-- Header with Logo -->
        <div style="background:#f1f1f1; padding:20px; text-align:center;">
            <img src="https://grecomrdc.com/assets/images/logo.png" alt="{{ __('Logo') }}" style="max-height:50px;">
        </div>

        <!-- Title Bar -->
        <div style="background:#01a657; padding:15px; color:#fff; text-align:center;">
            <h2 style="margin:0;">{{ __('Thank you for your order') }}</h2>
        </div>

        <!-- Body -->
        <div style="padding:25px; color:#333;">

            <p>{{ __('Hello') }} {{ $details['order']->name }},</p>

            <p>
                {{ __('We have received your order') }} <strong>#{{ $details['order_no'] }}</strong>.<br>
                {{ __('Below are the order details:') }}
            </p>

            <hr style="border:none; border-top:1px solid #eee; margin:20px 0;">

            <!-- Items -->
            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
                @php $total = 0; @endphp
                @foreach(session('cart') as $item)
                    @php
                        $sub_total = $item['price'] * $item['qty'];
                        $total += $sub_total;
                    @endphp
                    <tr style="border-bottom:1px solid #f1f1f1;">
                        <td>
                            <strong>{{ $item['name'] }}</strong><br>
                            <small style="color:#6c757d;">
                                {{ $item['qty'] }} × {{ $global_currency }} {{ number_format($item['price']) }}
                            </small>
                        </td>
                        <td align="right">
                            {{ $global_currency }} {{ number_format($sub_total) }}
                        </td>
                    </tr>
                @endforeach
            </table>

            <hr style="border:none; border-top:1px solid #eee; margin:20px 0;">

            <p style="font-size:16px;">
                <strong>{{ __('Total') }}:</strong>
                {{ $global_currency }} {{ number_format($total) }}
            </p>

            <p>
                <strong>{{ __('Payment Method') }}:</strong> {{ strtoupper($details['order']->payment_method) }}<br>
                <strong>{{ __('Delivery Address') }}:</strong><br>
                {{ $details['order']->address }}
            </p>

            <p style="margin-top:20px;">
                {{ __('We’ll contact you shortly regarding delivery.') }}
            </p>

            <p>
                {{ __('Thank you for shopping with us!') }}
            </p>

            <p style="color:#6c757d; font-size:13px; text-align:center;">
                — {{ __('Nyuki Tech Digital Platform') }}
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; padding:15px; font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} {{ __('All rights reserved.') }}
        </div>

    </div>

</body>
</html>