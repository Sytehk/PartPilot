<?php

namespace Database\Seeders;

use App\Models\Gateway;
use Illuminate\Database\Seeder;

class GatewaySeeder extends Seeder
{
    /**
     * Automatic gateways. The alias must match the folder name under
     * app/Http/Controllers/Gateway. Every gateway starts disabled with empty
     * credentials; the admin adds keys and currencies from the admin panel.
     */
    public function run(): void
    {
        $common = ['USD' => 'USD', 'EUR' => 'EUR', 'GBP' => 'GBP'];
        $crypto = ['BTC' => 'BTC', 'ETH' => 'ETH', 'LTC' => 'LTC', 'USDT' => 'USDT'];

        $gateways = [
            [101, 'Paypal', 'Paypal', 0, ['paypal_email' => 'PayPal Email'], $common],
            [102, 'Perfect Money', 'PerfectMoney', 0, ['passphrase' => 'Alternate Passphrase', 'wallet_id' => 'PM Wallet'], ['USD' => 'USD', 'EUR' => 'EUR']],
            [103, 'Stripe Hosted', 'Stripe', 0, ['secret_key' => 'Secret Key', 'publishable_key' => 'Publishable Key'], $common],
            [104, 'Skrill', 'Skrill', 0, ['pay_to_email' => 'Skrill Email', 'secret_key' => 'Secret Key'], $common],
            [105, 'PayTM', 'Paytm', 0, [
                'MID'                    => 'Merchant ID',
                'merchant_key'           => 'Merchant Key',
                'WEBSITE'                => 'Paytm Website',
                'INDUSTRY_TYPE_ID'       => 'Industry Type',
                'CHANNEL_ID'             => 'CHANNEL ID',
                'transaction_url'        => 'Transaction URL',
                'transaction_status_url' => 'Transaction STATUS URL',
            ], ['INR' => 'INR']],
            [106, 'Payeer', 'Payeer', 0, ['merchant_id' => 'Merchant ID', 'secret_key' => 'Secret Key'], ['USD' => 'USD', 'EUR' => 'EUR', 'RUB' => 'RUB']],
            [107, 'PayStack', 'Paystack', 0, ['public_key' => 'Public Key', 'secret_key' => 'Secret Key'], ['NGN' => 'NGN', 'USD' => 'USD', 'GHS' => 'GHS']],
            [109, 'Flutterwave', 'Flutterwave', 0, ['public_key' => 'Public Key', 'secret_key' => 'Secret Key', 'encryption_key' => 'Encryption Key'], ['USD' => 'USD', 'NGN' => 'NGN', 'GBP' => 'GBP', 'EUR' => 'EUR']],
            [110, 'RazorPay', 'Razorpay', 0, ['key_id' => 'Key Id', 'key_secret' => 'Key Secret'], ['INR' => 'INR']],
            [111, 'Stripe Storefront', 'StripeJs', 0, ['secret_key' => 'Secret Key', 'publishable_key' => 'Publishable Key'], $common],
            [112, 'Instamojo', 'Instamojo', 0, ['api_key' => 'API KEY', 'auth_token' => 'Auth Token', 'salt' => 'Salt'], ['INR' => 'INR']],
            [113, 'Paypal Express', 'PaypalSdk', 0, ['clientId' => 'Paypal Client ID', 'clientSecret' => 'Client Secret'], $common],
            [114, 'Stripe Checkout', 'StripeV3', 0, ['secret_key' => 'Secret Key', 'publishable_key' => 'Publishable Key', 'end_point' => 'End Point Secret'], $common, ['webhook' => ['title' => 'Webhook Endpoint', 'value' => 'ipn.StripeV3']]],
            [115, 'Mollie', 'Mollie', 0, ['api_key' => 'API Key'], $common],
            [116, 'Cashmaal', 'Cashmaal', 0, ['web_id' => 'Web Id', 'ipn_key' => 'IPN Key'], ['PKR' => 'PKR', 'USD' => 'USD'], ['webhook' => ['title' => 'IPN URL', 'value' => 'ipn.Cashmaal']]],
            [119, 'Mercado Pago', 'MercadoPago', 0, ['access_token' => 'Access Token'], ['USD' => 'USD', 'BRL' => 'BRL', 'ARS' => 'ARS', 'MXN' => 'MXN']],
            [120, 'Authorize.net', 'Authorize', 0, ['login_id' => 'Login ID', 'transaction_key' => 'Transaction Key'], $common],
            [121, 'NMI', 'NMI', 0, ['api_key' => 'API Key'], $common],
            [122, '2Checkout', 'TwoCheckout', 0, ['merchant_code' => 'Merchant Code', 'secret_key' => 'Secret Key'], $common, ['approved_url' => ['title' => 'Approved URL', 'value' => 'ipn.TwoCheckout']]],
            [123, 'Checkout', 'Checkout', 0, ['secret_key' => 'Secret Key', 'public_key' => 'Public Key', 'processing_channel_id' => 'Processing Channel'], $common],
            [124, 'SslCommerz', 'SslCommerz', 0, ['store_id' => 'Store ID', 'store_password' => 'Store Password'], ['BDT' => 'BDT', 'USD' => 'USD']],
            [125, 'Aamarpay', 'Aamarpay', 0, ['store_id' => 'Store ID', 'signature_key' => 'Signature Key'], ['BDT' => 'BDT']],
            [126, 'bKash', 'BKash', 0, ['username' => 'Username', 'password' => 'Password', 'app_key' => 'App Key', 'app_secret' => 'App Secret'], ['BDT' => 'BDT']],
            [501, 'Blockchain', 'Blockchain', 1, ['api_key' => 'API Key'], ['BTC' => 'BTC']],
            [503, 'CoinPayments', 'Coinpayments', 1, ['public_key' => 'Public Key', 'private_key' => 'Private Key', 'merchant_id' => 'Merchant ID'], $crypto],
            [504, 'CoinPayments Fiat', 'CoinpaymentsFiat', 0, ['merchant_id' => 'Merchant ID'], $common],
            [505, 'Coingate', 'Coingate', 0, ['api_key' => 'API Key'], $common],
            [506, 'Coinbase Commerce', 'CoinbaseCommerce', 0, ['api_key' => 'API Key', 'secret' => 'Webhook Shared Secret'], $common, ['webhook' => ['title' => 'Webhook Endpoint', 'value' => 'ipn.CoinbaseCommerce']]],
            [507, 'BTCPay', 'BTCPay', 1, ['store_id' => 'Store Id', 'api_key' => 'API Key', 'server_name' => 'Server Name', 'secret_code' => 'Secret Code'], ['BTC' => 'BTC'], ['webhook' => ['title' => 'IPN URL', 'value' => 'ipn.BTCPay']]],
            [508, 'Now Payments Hosted', 'NowPaymentsHosted', 1, ['api_key' => 'API Key', 'secret_key' => 'Secret Key'], $crypto],
            [509, 'Now Payments Checkout', 'NowPaymentsCheckout', 1, ['api_key' => 'API Key', 'secret_key' => 'Secret Key'], ['USD' => 'USD', 'EUR' => 'EUR']],
            [510, 'Binance', 'Binance', 1, ['api_key' => 'API Key', 'secret_key' => 'Secret Key'], ['USDT' => 'USDT', 'BTC' => 'BTC', 'BNB' => 'BNB'], ['cron' => ['title' => 'Cron Job URL', 'value' => 'ipn.Binance']]],
        ];

        foreach ($gateways as $row) {
            [$code, $name, $alias, $isCrypto, $params, $currencies] = $row;
            $extra = $row[6] ?? null;

            if (Gateway::where('code', $code)->exists()) {
                continue;
            }

            $parameters = [];
            foreach ($params as $key => $title) {
                $parameters[$key] = ['title' => $title, 'global' => true, 'value' => ''];
            }

            $gateway                       = new Gateway();
            $gateway->form_id              = 0;
            $gateway->code                 = $code;
            $gateway->name                 = $name;
            $gateway->alias                = $alias;
            $gateway->status               = 0;
            $gateway->gateway_parameters   = json_encode($parameters);
            $gateway->supported_currencies = $currencies;
            $gateway->crypto               = $isCrypto;
            $gateway->extra                = $extra;
            $gateway->save();
        }
    }
}
