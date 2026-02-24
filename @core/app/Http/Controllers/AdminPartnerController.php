<?php

namespace App\Http\Controllers;

use App\Helpers\FlashMsg;
use App\PartnerEarning;
use App\PartnerPayoutRequest;
use App\User;
use Illuminate\Http\Request;

/**
 * Admin: list and view affiliate partners with earnings, payouts, withdrawal history.
 * Standard: earnings balance, approve/reject withdrawals, full history.
 */
class AdminPartnerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * List all partners with earnings and payout aggregates.
     */
    public function index(Request $request)
    {
        $partners = User::whereNotNull('referral_code')
            ->withCount(['partnerPayoutRequests' => function ($q) {
                $q->where('status', 'pending');
            }])
            ->orderByDesc('id')
            ->paginate(20);

        $earningsByUser = PartnerEarning::completed()
            ->selectRaw('user_id, COALESCE(SUM(amount), 0) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $withdrawnByUser = PartnerPayoutRequest::approved()
            ->selectRaw('user_id, COALESCE(SUM(amount), 0) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('backend.partners.index', compact('partners', 'earningsByUser', 'withdrawnByUser'));
    }

    /**
     * Show single partner: details, earnings list, withdrawal history.
     */
    public function show($id)
    {
        $partner = User::whereNotNull('referral_code')->findOrFail($id);
        $earnings = PartnerEarning::where('user_id', $partner->id)->orderByDesc('created_at')->paginate(10, ['*'], 'earnings_page');
        $payouts = PartnerPayoutRequest::where('user_id', $partner->id)->orderByDesc('created_at')->paginate(10, ['*'], 'payouts_page');

        $totalEarnings = (float) PartnerEarning::where('user_id', $partner->id)->completed()->sum('amount');
        $totalWithdrawn = (float) PartnerPayoutRequest::where('user_id', $partner->id)->approved()->sum('amount');
        $availableBalance = $totalEarnings - $totalWithdrawn;

        return view('backend.partners.show', compact('partner', 'earnings', 'payouts', 'totalEarnings', 'totalWithdrawn', 'availableBalance'));
    }

    /**
     * Approve or reject a partner payout request (standard workflow).
     */
    public function updatePayout(Request $request)
    {
        $request->validate([
            'payout_id' => 'required|integer|exists:partner_payout_requests,id',
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:1000',
            'payment_receipt' => 'nullable|string|max:255',
        ]);

        $payout = PartnerPayoutRequest::findOrFail($request->payout_id);
        if ($payout->status !== 'pending') {
            return redirect()->back()->with(['type' => 'danger', 'msg' => __('This request was already processed.')]);
        }

        $payout->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
            'payment_receipt' => $request->payment_receipt,
            'processed_at' => now(),
            'processed_by' => auth('admin')->id(),
        ]);

        $msg = $request->status === 'approved' ? __('Payout approved.') : __('Payout rejected.');
        return redirect()->back()->with(FlashMsg::item_new($msg));
    }
}
