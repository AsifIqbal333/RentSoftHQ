<div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="search" class="form-control" placeholder="Search By Name,Email" wire:model.live="query">
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                @include('partials.alert')
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">All List</div>
                    </div>

                    <div class="row mt-2" style="flex: 1 1 auto;min-height: 1px; padding: 1.25rem;">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="date" id="start_date" class="form-control" placeholder="From"
                                    wire:model.live="start_date" />
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="date" id="end_date" class="form-control" placeholder="To"
                                    wire:model.live="end_date" />
                            </div>
                        </div>
                        <div class="col-sm-8 text-right">
                            <button class="btn btn-primary" onclick="window.print();">
                                <i class="ace-icon fa fa-print"></i> Print
                            </button>
                        </div>
                    </div>

                    <style>
                        @media print {
                            body * {
                                visibility: hidden;
                            }

                            .card-body * {
                                visibility: visible;
                            }
                        }
                    </style>

                    <div class="card-body table-responsive p-0" id="card-body">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    {{-- <th>ID</th> --}}
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>REGISTERED ON</th>
                                    <th>SUBSCRIPTION</th>
                                    <th>PLAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $user)
                                    @php
                                        $subscription = $user->subscription('default');
                                        // dd($subscription->canceled());
                                        $isOnGracePeriod = $subscription?->onGracePeriod();
                                        $isExpired = $subscription?->ended();
                                        $endsAt = $subscription?->ends_at;
                                        $plan = \App\Models\Plan::select(['name'])
                                            ->where('stripe_price_id', $subscription?->stripe_price)
                                            ->first();
                                    @endphp
                                    <tr>
                                        {{-- <td>{{ $index + 1 }}</td> --}}
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at->toDateTimeString() }}</td>
                                        <td>
                                            @if (!$subscription)
                                                <span class="badge bg-info">Not Subscribed</span>
                                            @elseif ($isExpired)
                                                <span class="badge bg-danger">Expired</span>
                                            @elseif ($isOnGracePeriod)
                                                <span class="badge bg-warning">Cancelled, ends on
                                                    {{ $endsAt->format('M d, Y') }}</span>
                                            @else
                                                <span class="badge bg-success">Active</span>
                                            @endif
                                        </td>
                                        <td>{{ $plan ? $plan->name : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Records not found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="px-4">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
