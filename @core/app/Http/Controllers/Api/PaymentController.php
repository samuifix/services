<?php

namespace App\Http\Controllers\Api;

use App\Category;
use App\Http\Controllers\Controller;
use App\Subcategory;
use Illuminate\Http\Request;
use Str;
use App\Mail\OrderMail;
use App\Order;
use App\User;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    private const CANCEL_ROUTE = 'frontend.order.payment.cancel.static';
    private const SUCCESS_ROUTE = 'frontend.order.payment.success';
    
    protected function cancel_page()
    {
        return redirect()->route('frontend.order.payment.cancel.static');
    }
    
    public function mollieIpn(Request $request){
        return response()->error(['message' => __('Online payment is disabled.')], 503);
    }

    public function mollieChargeCustomer(Request $request){
        return response()->error(['message' => __('Online payment is disabled.')], 503);
    }
    
    public function send_order_mail($order_id)
    {
        if(empty($order_id)){
            //
        }
        
        $order_details = Order::find($order_id);
        $seller_email = User::select('email')->where('id',$order_details->seller_id)->first();
        //Send order email to buyer
        try {
            Mail::to($order_details->email)->send(new OrderMail(__('You have successfully placed an order #').$order_details->id,$order_details));
            Mail::to($seller_email->email)->send(new OrderMail(__('You have a new order #').$order_details->id,$order_details));
            Mail::to(get_static_option('site_global_email'))->send(new OrderMail(__('You have a new order #').$order_details->id,$order_details));

        } catch (\Exception $e) {
            //handle exception
        }

    }

    private function update_database($order_id, $transaction_id)
    {
        Order::where('id', $order_id)->update([
            'payment_status' => 'complete',
            'transaction_id' => $transaction_id,
        ]);

    }

    
}
