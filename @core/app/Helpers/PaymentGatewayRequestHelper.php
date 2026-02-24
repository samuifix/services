<?php

namespace App\Helpers;

use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

/**
 * Online payment gateways have been removed.
 * All methods throw to prevent use of removed Xgenious\Paymentgateway package.
 */
class PaymentGatewayRequestHelper
{
    private static function disabled()
    {
        throw new ServiceUnavailableHttpException(null, __('Online payment is disabled.'));
    }

    public static function paypal() { self::disabled(); }
    public static function mollie() { self::disabled(); }
    public static function paytm() { self::disabled(); }
    public static function stripe() { self::disabled(); }
    public static function razorpay() { self::disabled(); }
    public static function flutterwave() { self::disabled(); }
    public static function paystack() { self::disabled(); }
    public static function marcadopago() { self::disabled(); }
    public static function instamojo() { self::disabled(); }
    public static function cashfree() { self::disabled(); }
    public static function payfast() { self::disabled(); }
    public static function midtrans() { self::disabled(); }
    public static function squareup() { self::disabled(); }
    public static function cinetpay() { self::disabled(); }
    public static function paytabs() { self::disabled(); }
    public static function billplz() { self::disabled(); }
    public static function zitopay() { self::disabled(); }
}
