@extends('backend.admin-master')

@section('site-title')
    {{ __('Partner') }}: {{ $partner->name }}
@endsection

@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-12 mt-5">
                <x-msg.success/>
                <x-msg.error/>
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.partners.index') }}">{{ __('Affiliate Partners') }}</a></li>
                        <li class="breadcrumb-item active">{{ $partner->name }}</li>
                    </ol>
                </nav>

                {{-- Summary: earnings, withdrawn, available --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">{{ __('Total Earnings') }}</h6>
                                <h4>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalEarnings) : number_format($totalEarnings, 2) . ' ฿' }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">{{ __('Total Withdrawn') }}</h6>
                                <h4>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalWithdrawn) : number_format($totalWithdrawn, 2) . ' ฿' }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">{{ __('Available Balance') }}</h6>
                                <h4>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($availableBalance) : number_format($availableBalance, 2) . ' ฿' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="header-title">{{ __('Partner details') }}</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr><th width="200">{{ __('ID') }}</th><td>{{ $partner->id }}</td></tr>
                                    <tr><th>{{ __('Name') }}</th><td>{{ $partner->name }}</td></tr>
                                    <tr><th>{{ __('Username') }}</th><td>{{ $partner->username }}</td></tr>
                                    <tr><th>{{ __('Email') }}</th><td>{{ $partner->email }}</td></tr>
                                    <tr><th>{{ __('Phone') }}</th><td>{{ $partner->phone ?? '—' }}</td></tr>
                                    <tr><th>{{ __('Referral Code') }}</th><td><code>{{ $partner->referral_code }}</code></td></tr>
                                    <tr><th>{{ __('Referral link') }}</th><td><small class="text-muted">{{ url('/') }}/?ref={{ $partner->referral_code }}</small></td></tr>
                                    <tr><th>{{ __('User type') }}</th><td>{{ $partner->user_type == 0 ? __('Seller') : __('Buyer') }}</td></tr>
                                    <tr><th>{{ __('Status') }}</th><td>{{ $partner->user_status == 1 ? __('Active') : __('Inactive') }}</td></tr>
                                    <tr><th>{{ __('Registered at') }}</th><td>{{ $partner->created_at?->format('Y-m-d H:i') }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">{{ __('Back to list') }}</a>
                        @if($partner->user_type == 0)
                            <a href="{{ route('admin.frontend.seller.profile.view', $partner->id) }}" class="btn btn-info">{{ __('View seller profile') }}</a>
                        @endif
                    </div>
                </div>

                {{-- Earnings history --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="header-title">{{ __('Earnings history') }}</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Source') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Note') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($earnings as $e)
                                        <tr>
                                            <td>{{ $e->created_at?->format('Y-m-d H:i') }}</td>
                                            <td>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($e->amount) : number_format($e->amount, 2) }}</td>
                                            <td>{{ $e->source_type ?: '—' }} @if($e->source_id) #{{ $e->source_id }} @endif</td>
                                            <td><span class="badge badge-{{ $e->status === 'completed' ? 'success' : ($e->status === 'reversed' ? 'danger' : 'warning') }}">{{ $e->status }}</span></td>
                                            <td>{{ Str::limit($e->note, 40) ?: '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted">{{ __('No earnings yet.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $earnings->links() }}
                    </div>
                </div>

                {{-- Withdrawal history & approval --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="header-title">{{ __('Withdrawal history') }}</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Requested') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Admin note') }}</th>
                                        <th>{{ __('Processed') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payouts as $p)
                                        <tr>
                                            <td>#{{ $p->id }}</td>
                                            <td>{{ $p->requested_at?->format('Y-m-d H:i') ?: $p->created_at?->format('Y-m-d H:i') }}</td>
                                            <td>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($p->amount) : number_format($p->amount, 2) }}</td>
                                            <td>
                                                @if($p->status === 'pending')
                                                    <span class="badge badge-warning">{{ __('Pending') }}</span>
                                                @elseif($p->status === 'approved')
                                                    <span class="badge badge-success">{{ __('Approved') }}</span>
                                                @else
                                                    <span class="badge badge-danger">{{ __('Rejected') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($p->admin_note, 30) ?: '—' }}</td>
                                            <td>{{ $p->processed_at?->format('Y-m-d H:i') ?: '—' }}</td>
                                            <td>
                                                @if($p->status === 'pending')
                                                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#payoutModal{{ $p->id }}">{{ __('Approve / Reject') }}</button>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center text-muted">{{ __('No withdrawal requests yet.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $payouts->links() }}
                    </div>
                </div>

                @foreach($payouts as $p)
                    @if($p->status === 'pending')
                        <div class="modal fade" id="payoutModal{{ $p->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="post" action="{{ route('admin.partners.payout.update') }}">
                                        @csrf
                                        <input type="hidden" name="payout_id" value="{{ $p->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ __('Process withdrawal') }} #{{ $p->id }}</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>{{ __('Amount') }}: {{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($p->amount) : number_format($p->amount, 2) }}</p>
                                            <div class="form-group">
                                                <label>{{ __('Status') }}</label>
                                                <select name="status" class="form-control" required>
                                                    <option value="approved">{{ __('Approved') }}</option>
                                                    <option value="rejected">{{ __('Rejected') }}</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('Admin note') }}</label>
                                                <textarea name="admin_note" class="form-control" rows="2" maxlength="1000">{{ $p->admin_note }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('Payment receipt / reference') }}</label>
                                                <input type="text" name="payment_receipt" class="form-control" value="{{ $p->payment_receipt }}" placeholder="{{ __('e.g. transfer reference') }}" maxlength="255">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                                            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection
