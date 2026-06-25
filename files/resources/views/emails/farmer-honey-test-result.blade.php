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

            <!-- Notification -->
            <p>{{ __('Your honey test result is') }}:</p>

            <!-- Details -->
            <p>
                <strong>{{ __('Reference#') }}:</strong> {{ $details['reference_number'] }}
            </p>

            <p>
                <strong>{{ __('Date tested') }}:</strong> {{ $details['request']->date_tested }}
            </p>

            <p>
                <strong>{{ __('Test stage') }}:</strong> {{ $details['request']->test_stage }}
            </p>

            <p>
                <strong>{{ __('Status') }}:</strong> {{ $details['request']->status }}
            </p>

            <p>
                <strong>{{ __('Quantity') }}:</strong> {{ $details['request']->qty }} {{ __('Kgs') }}
            </p>

            <p>
                <strong>{{ __('Test center') }}:</strong> {{ $details['test_center'] }}
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; padding:15px; font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} {{ __('All rights reserved.') }}
        </div>

    </div>
</div>