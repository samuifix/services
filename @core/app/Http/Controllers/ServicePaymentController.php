<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Helpers\FlashMsg;
use App\Mail\OrderMail;
use App\Order;
use App\User;
use Str;
use Modules\Wallet\Entities\Wallet;
use Modules\Wallet\Entities\WalletHistory;
use App\Mail\BasicMail;
use Illuminate\Support\Facades\Http;

class ServicePaymentController extends Controller
{
    protected function cancel_page()
    {
        return redirect()->route('frontend.order.payment.cancel.static');
    }

    public function paypal_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function razorpay_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function paytm_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function mollie_ipn()
    {
        return $this->cancel_page();
    }

    public function stripe_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function flutterwave_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function paystack_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function send_wallet_mail($last_deposit_id)
    {
        if(empty($last_deposit_id)){
            return redirect()->route('homepage');
        }
        //Send order email to buyer
        try {
            $message_body = __('Hello a buyer just deposit to his wallet.').'</br>'.'<span class="verify-code">'.__('Deposit ID: ').$last_deposit_id.'</span>';
            Mail::to(get_static_option('site_global_email'))->send(new BasicMail([
                'subject' => __('Deposit Confirmation'),
                'message' => $message_body
            ]));

        } catch (\Exception $e) {
            //return redirect()->back()->with(FlashMsg::error($e->getMessage()));
        }
    }

    private function update_wallet_database($last_deposit_id, $transaction_id, $history_id)
    {
        $deposit_details = WalletHistory::find($last_deposit_id);
        WalletHistory::where('id', $last_deposit_id)->update([
            'payment_status' => 'complete',
            'transaction_id' => $transaction_id,
            'status' => 1,
        ]);

        $get_balance_from_wallet = Wallet::where('buyer_id',$deposit_details->buyer_id)->first();
        Wallet::where('buyer_id', $deposit_details->buyer_id)
            ->update([
                'balance' => $get_balance_from_wallet->balance + $deposit_details->amount,
            ]);
    }
  
    public function midtrans_ipn()
    {
        return $this->cancel_page();
    }

    public function payfast_ipn()
    {
        return $this->cancel_page();
    }

    public function cashfree_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function instamojo_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function squareup_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function cinetpay_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function paytabs_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function billplz_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function zitopay_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function marcadopago_ipn(Request $request)
    {
        return $this->cancel_page();
    }

    public function send_order_mail($order_id)
    {
        if(empty($order_id)){
            return redirect()->route('homepage');    
        }
        
        $order_details = Order::find($order_id);
        $seller_email = User::select('email')->where('id',$order_details->seller_id)->first();
        //Send order email to buyer
        try {
            $message_for_buyer = get_static_option('new_order_buyer_message') ?? __('You have successfully placed an order #');
            $message_for_seller_admin = get_static_option('new_order_admin_seller_message') ?? __('You have a new order #');
            Mail::to($order_details->email)->send(new OrderMail(strip_tags($message_for_buyer).$order_details->id,$order_details));
            Mail::to($seller_email)->send(new OrderMail(strip_tags($message_for_seller_admin).$order_details->id,$order_details));
            Mail::to(get_static_option('site_global_email'))->send(new OrderMail(strip_tags($message_for_seller_admin).$order_details->id,$order_details));
        } catch (\Exception $e) {
            return redirect()->back()->with(FlashMsg::error($e->getMessage()));
        }

    }

    private function update_status_cancel($id){
        if(!empty($id)){
            return Order::find($id)->update(['status' => 4]);
        }
    }

    private function update_database($order_id, $transaction_id)
    {
        Order::where('id', $order_id)->update([
            'payment_status' => 'complete',
            'status' => 1,
            'transaction_id' => $transaction_id,
        ]);
        
        $pusher_auth = get_static_option('pusher_app_push_notification_auth_token'); //"A4EEE003A0AEB2B95F78FAD12EA11D8E1C281448DD8D9B33B47F6E5EC47CEDEA";
        $pusher_auth_url = get_static_option('pusher_app_push_notification_auth_url'); //'https://fcaf9caf-509c-4611-a225-2e508593d6af.pushnotifications.pusher.com/publish_api/v1/instances/fcaf9caf-509c-4611-a225-2e508593d6af/publishes';
        
           $orderInfo = Order::find( $order_id);
        if(!is_null($orderInfo) && !is_null($pusher_auth) && !is_null($pusher_auth_url)){
            $response = Http::withToken($pusher_auth)->acceptJson()->post(
                $pusher_auth_url
            ,[
                "interests" => ["debug-seller".$orderInfo->seller_id, 'message'],
                "fcm" =>[
                    "notification" => [
                        "title" => "You have received a new order id #".$orderInfo->id,
                        "body" => ""
                    ]
                ]
            ]);
        }
    }
}