<?php

namespace Database\Seeders;

use App\Models\PaymentSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSettingSeeder extends Seeder
{
    public function run(): void
    {
        $paymentData = [
            "currency" => "USD",
            "currency_symbol" => "$",
            "is_manually_enabled" => false,
            "is_bank_enabled" => true,
            "bank_detail" => "Bank: ICICI\nA/C No.: **************",
            "is_stripe_enabled" => true,
            "stripe_key" => env("STRIPE_KEY", ""),
            "stripe_secret" => env("STRIPE_SECRET", ""),
            "is_paypal_enabled" => true,
            "paypal_mode" => "sandbox",
            "paypal_client_id" => env("PAYPAL_CLIENT_ID", ""),
            "paypal_secret_key" => env("PAYPAL_SECRET_KEY", ""),
            "is_razorpay_enabled" => true,
            "razorpay_key" => env("RAZORPAY_KEY", ""),
            "razorpay_secret" => env("RAZORPAY_SECRET", ""),
            "is_mercadopago_enabled" => true,
            "mercadopago_mode" => "sandbox",
            "mercadopago_access_token" => env("MERCADOPAGO_ACCESS_TOKEN", ""),
            "is_paystack_enabled" => true,
            "paystack_public_key" => env("PAYSTACK_PUBLIC_KEY", ""),
            "paystack_secret_key" => env("PAYSTACK_SECRET_KEY", ""),
            "is_flutterwave_enabled" => true,
            "flutterwave_public_key" => env("FLUTTERWAVE_PUBLIC_KEY", ""),
            "flutterwave_secret_key" => env("FLUTTERWAVE_SECRET_KEY", ""),
            "is_tap_enabled" => true,
            "tap_secret_key" => env("TAP_SECRET_KEY", ""),
            "is_xendit_enabled" => true,
            "xendit_api_key" => env("XENDIT_API_KEY", ""),
            "is_paytr_enabled" => true,
            "paytr_merchant_id" => env("PAYTR_MERCHANT_ID", ""),
            "paytr_merchant_key" => env("PAYTR_MERCHANT_KEY", ""),
            "paytr_merchant_salt" => env("PAYTR_MERCHANT_SALT", ""),
            "is_mollie_enabled" => true,
            "mollie_api_key" => env("MOLLIE_API_KEY", ""),
            "is_toyyibpay_enabled" => true,
            "toyyibpay_category_code" => env("TOYYIBPAY_CATEGORY_CODE", ""),
            "toyyibpay_secret_key" => env("TOYYIBPAY_SECRET_KEY", ""),
            "is_benefit_enabled" => true,
            "benefit_mode" => "sandbox",
            "benefit_secret_key" => env("BENEFIT_SECRET_KEY", ""),
            "benefit_public_key" => env("BENEFIT_PUBLIC_KEY", ""),
            "is_iyzipay_enabled" => true,
            "iyzipay_mode" => "sandbox",
            "iyzipay_secret_key" => env("IYZIPAY_SECRET_KEY", ""),
            "iyzipay_public_key" => env("IYZIPAY_PUBLIC_KEY", ""),
            "is_aamarpay_enabled" => true,
            "aamarpay_store_id" => env("AAMARPAY_STORE_ID", ""),
            "aamarpay_signature" => env("AAMARPAY_SIGNATURE", ""),
            "is_midtrans_enabled" => true,
            "midtrans_mode" => "sandbox",
            "midtrans_secret_key" => env("MIDTRANS_SECRET_KEY", ""),
            "is_yookassa_enabled" => true,
            "yookassa_shop_id" => env("YOOKASSA_SHOP_ID", ""),
            "yookassa_secret_key" => env("YOOKASSA_SECRET_KEY", ""),
            "is_nepalste_enabled" => false,
            "nepalste_mode" => "sandbox",
            "nepalste_secret_key" => "",
            "nepalste_public_key" => "",
            "is_paiement_enabled" => true,
            "paiement_merchant_id" => env("PAIEMENT_MERCHANT_ID", ""),
            "is_cinetpay_enabled" => true,
            "cinetpay_site_id" => env("CINETPAY_SITE_ID", ""),
            "cinetpay_api_key" => env("CINETPAY_API_KEY", ""),
            "cinetpay_secret_key" => env("CINETPAY_SECRET_KEY", ""),
            "is_payhere_enabled" => true,
            "payhere_mode" => "sandbox",
            "payhere_merchant_id" => env("PAYHERE_MERCHANT_ID", ""),
            "payhere_merchant_secret" => env("PAYHERE_MERCHANT_SECRET", ""),
            "payhere_app_id" => env("PAYHERE_APP_ID", ""),
            "payhere_app_secret" => env("PAYHERE_APP_SECRET", ""),
            "is_fedapay_enabled" => true,
            "fedapay_mode" => "sandbox",
            "fedapay_secret_key" => env("FEDAPAY_SECRET_KEY", ""),
            "fedapay_public_key" => env("FEDAPAY_PUBLIC_KEY", ""),
            "is_authorizenet_enabled" => true,
            "authorizenet_mode" => "sandbox",
            "authorizenet_merchant_id" => env("AUTHORIZENET_MERCHANT_ID", ""),
            "authorizenet_transaction_key" => env("AUTHORIZENET_TRANSACTION_KEY", ""),
            "is_khalti_enabled" => true,
            "khalti_secret_key" => env("KHALTI_SECRET_KEY", ""),
            "khalti_public_key" => env("KHALTI_PUBLIC_KEY", ""),
            "is_easebuzz_enabled" => true,
            "easebuzz_merchant_key" => env("EASEBUZZ_MERCHANT_KEY", ""),
            "easebuzz_salt_key" => env("EASEBUZZ_SALT_KEY", ""),
            "easebuzz_environment" => "demo",
            "is_ozow_enabled" => true,
            "ozow_mode" => "sandbox",
            "ozow_site_key" => env("OZOW_SITE_KEY", ""),
            "ozow_private_key" => env("OZOW_PRIVATE_KEY", ""),
            "ozow_api_key" => env("OZOW_API_KEY", ""),
            "is_cashfree_enabled" => true,
            "cashfree_mode" => "sandbox",
            "cashfree_secret_key" => env("CASHFREE_SECRET_KEY", ""),
            "cashfree_public_key" => env("CASHFREE_PUBLIC_KEY", ""),
            "is_paytabs_enabled" => true,
            "paytabs_profile_id" => env("PAYTABS_PROFILE_ID", ""),
            "paytabs_server_key" => env("PAYTABS_SERVER_KEY", ""),
            "paytabs_region" => "ARE",
            "paytabs_mode" => "sandbox",
            "is_skrill_enabled" => true,
            "skrill_merchant_id" => env("SKRILL_MERCHANT_ID", ""),
            "skrill_secret_word" => env("SKRILL_SECRET_WORD", ""),
            "is_coingate_enabled" => true,
            "coingate_api_token" => env("COINGATE_API_TOKEN", ""),
            "coingate_mode" => "sandbox",
            "is_payfast_enabled" => true,
            "payfast_merchant_id" => env("PAYFAST_MERCHANT_ID", ""),
            "payfast_merchant_key" => env("PAYFAST_MERCHANT_KEY", ""),
            "payfast_passphrase" => env("PAYFAST_PASSPHRASE", ""),
            "payfast_mode" => "sandbox"
        ];

        // Create for superadmin (user_id = 1)
        foreach ($paymentData as $key => $value) {
            PaymentSetting::firstOrCreate([
                'key' => $key,
                'user_id' => 1
            ], [
                'value' => $value
            ]);
        }

        // Create for all company users
        $companyUsers = User::where('type', 'company')->get();
        foreach ($companyUsers as $companyUser) {
            foreach ($paymentData as $key => $value) {
                PaymentSetting::firstOrCreate([
                    'key' => $key,
                    'user_id' => $companyUser->id
                ], [
                    'value' => $value
                ]);
            }
        }
    }
}
