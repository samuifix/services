@extends('backend.admin-master')

@section('site-title')
    {{ __('Affiliate Partners') }}
@endsection

@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-12 mt-5">
                <x-msg.success/>
                <x-msg.error/>
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">{{ __('Affiliate Partners') }}</h4>
                        <p class="text-muted">{{ __('Earnings, balance, withdrawal requests and history.') }}</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">
                                <thead class="text-capitalize">
                                    <tr>
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Username') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Referral Code') }}</th>
                                        <th>{{ __('Total Earnings') }}</th>
                                        <th>{{ __('Withdrawn') }}</th>
                                        <th>{{ __('Available') }}</th>
                                        <th>{{ __('Pending Payouts') }}</th>
                                        <th>{{ __('Registered') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($partners as $partner)
                                        @php
                                            $totalEarned = (float) ($earningsByUser[$partner->id] ?? 0);
                                            $totalWithdrawn = (float) ($withdrawnByUser[$partner->id] ?? 0);
                                            $available = $totalEarned - $totalWithdrawn;
                                            $pendingCount = $partner->partner_payout_requests_count ?? 0;
                                        @endphp
                                        <tr>
                                            <td>{{ $partner->id }}</td>
                                            <td>{{ $partner->name }}</td>
                                            <td>{{ $partner->username }}</td>
                                            <td>{{ $partner->email }}</td>
                                            <td><code>{{ $partner->referral_code }}</code></td>
                                            <td>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalEarned) : number_format($totalEarned, 2) . ' ฿' }}</td>
                                            <td>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalWithdrawn) : number_format($totalWithdrawn, 2) . ' ฿' }}</td>
                                            <td>{{ function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($available) : number_format($available, 2) . ' ฿' }}</td>
                                            <td>
                                                @if($pendingCount > 0)
                                                    <span class="badge badge-warning">{{ $pendingCount }}</span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>{{ $partner->created_at?->format('Y-m-d') }}</td>
                                            <td>
                                                <a href="{{ route('admin.partners.show', $partner->id) }}" class="btn btn-sm btn-info">
                                                    <i class="ti-eye"></i> {{ __('View') }}
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center text-muted">{{ __('No partners yet. Referral codes are generated when users open the affiliate dashboard.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $partners->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
