<?php

namespace App\Http\Controllers\Frontend;

use App\ExtraService;
use App\Http\Controllers\Controller;
use App\Mail\BasicMail;
use App\Mail\OrderMail;
use App\Notifications\TicketNotificationSeller;
use App\Report;
use App\Review;
use DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\OrderAdditional;
use App\OrderInclude;
use App\ServiceCity;
use App\ServiceArea;
use App\Country;
use App\Order;
use App\User;
use Auth;
use App\SupportTicket;
use App\SupportDepartment;
use App\SupportTicketMessage;
use App\Events\SupportMessage;
use App\Helpers\FlashMsg;
use Illuminate\Support\Facades\Mail;

class ExtraServicePaymentController extends Controller
{
    private const CANCEL_ROUTE = 'buyer.order.extra.service.payment.cancel';
    private const SUCCESS_ROUTE = 'buyer.order.extra.service.payment.success';

    public function __construct(){
        $this->middleware('inactiveuser');
    }

    public function paypal_ipn(Request $request) { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function mollie_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function paytm_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function stripe_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function razorpay_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function flutterwave_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function marcadopago_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function cashfree_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function instamojo_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function payfast_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function midtrans_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function squareup_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function cinetpay_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function paytabs_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function billplz_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }
    public function zitopay_ipn() { return redirect()->route('homepage')->with('msg', __('Online payment is disabled.')); }

    private function PaymentUpdateHandle($payment_data){

        if (isset($payment_data['status']) && $payment_data['status'] === 'complete'){

            $extraService = ExtraService::find($payment_data['order_id']);

            $this->update_database($payment_data['order_id'], $payment_data['transaction_id']);
            $this->send_order_mail($extraService);

            return redirect()->route('buyer.order.details',$extraService->order_id);
        }

        abort(404);
    }


    private function update_database($order_id,$transaction_id){
        ExtraService::find($order_id)->update([
           'payment_status' => 'complete',
           'transaction_id' => $transaction_id
        ]);
    }

    private function send_order_mail($extra_service)
    {
        //todo send mail to seller and buyer
        try {
            //send mail to seller
            $seller_details = User::select('name','email')->find(optional($extra_service->order)->seller_id);
            $message = get_static_option('buyer_to_seller_extra_service_message');
            $message = str_replace(["@seller_name","@order_id"],[$seller_details->name,$extra_service->order_id],$message);

            Mail::to($seller_details->email)->send(new BasicMail([
                'subject' => __('Extra service added in your order #').$extra_service->order_id,
                'message' => $message
            ]));

            $buyer_details = User::select('name','email')->find(optional($extra_service->order)->buyer_id);
            //send mail to buyer
            $message = get_static_option('buyer_extra_service_message');
            $message = str_replace(["@buyer_name","@order_id"],[$buyer_details->name,$extra_service->order_id],$message);

            Mail::to($buyer_details->email)->send(new BasicMail([
                'subject' => __('Extra service added in your order #').$extra_service->order_id,
                'message' => $message
            ]));

        }catch (\Exception $e){
            //handle error
        }

    }

}
