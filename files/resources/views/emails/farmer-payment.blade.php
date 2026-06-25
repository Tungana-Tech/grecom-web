<div style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <!-- Header with Logo -->
        <div style="background:#f1f1f1; padding:20px; text-align:center;">
            <img src="https://grecomrdc.com/assets/images/logo.png" alt="{{ __('Logo') }}" style="max-height:50px;">
        </div>

        <!-- Body -->
        <div style="padding:25px; color:#333;">

            <!-- Greeting -->
            <h4 style="color:#01a657;">{{ __('Hi') }} {{$details['name']}},</h4>

            <!-- Payment Notification -->
            <p>
                {{ __('You have received') }} <strong>{{$details['global_currency']}} {{$details['payment']->amount}}</strong> {{ __('from') }}
                <strong>{{ __('Nyuki Tech Digital Platform') }}</strong>.<br>
                {{ __('Collection batch ID') }}: <strong>{{$details['collection_batch_id']}}</strong>.<br>
                {{ __('Payment method') }}: <strong>{{$details['request']->payment_method}}</strong>.<br>
                {{ __('Payment reference') }}: <strong>{{$details['payment']->reference}}</strong>.<br>
                {{ __('Date paid') }}: <strong>{{$details['request']->paid_at}}</strong>
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; padding:15px; font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} {{ __('All rights reserved.') }}
        </div>

    </div>
</div>