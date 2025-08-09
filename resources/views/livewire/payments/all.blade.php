<div class="container">
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="input-group">
                <input type="search" name="search" class="form-control" placeholder="Search By Tenant, Property"
                    wire:model.live="query">
            </div>
        </div>
    </div>

    <div class="row mt-4">

        <div class="col-md-12">
            @include('partials.alert')
            <div class="card">
                <div class="card-header bg-purple text-white">
                    <div class="card-header-title">All Payments List</div>
                </div>

                <div class="row mt-2" style="flex: 1 1 auto;min-height: 1px; padding: 1.25rem;">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <input type="date" class="form-control" placeholder="From"
                                wire:model.live="start_date" />
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <input type="date" class="form-control" placeholder="To" wire:model.live="end_date" />
                        </div>
                    </div>
                    <div class="col-sm-6 d-flex align-items-center justify-content-end">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button type="button" class="btn btn-secondary" wire:click="export('csv')"
                                wire:loading.attr="disabled">CSV</button>
                            <button type="button" class="btn btn-secondary" wire:click="export('excel')"
                                wire:loading.attr="disabled">Excel</button>
                            <button type="button" class="btn btn-secondary" wire:click="export('pdf')"
                                wire:loading.attr="disabled">PDF</button>
                            <button type="button" class="btn btn-secondary" onclick="window.print();"
                                wire:loading.attr="disabled">Print</button>
                        </div>
                        <div class="spinner-border text-purple ml-2" role="status" wire:loading>
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>

                <div class="card-body table-responsive p-0" id="card-body">
                    <table class="table table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <x-owner-th />
                                <th>TENANT</th>
                                <th>ADDRESS</th>
                                <th>RATE</th>
                                <th>DUE DATE</th>
                                <th>AMOUNT PAID</th>
                                <th>LATE FEE</th>
                                <th>TYPE</th>
                                <th>MODE</th>
                                <th>PREVIOUS BALANCE</th>
                                {{-- <th>CURRENT BALANCE</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td>{{ $payment->id }}</td>
                                    @admin()
                                        <x-owner-td :owner="$payment->owner" />
                                    @endadmin

                                    <td>{{ $payment->lease ? $payment->lease->tenant?->fullname : '-' }}</td>
                                    <td>{{ $payment->lease ? $payment->lease->property?->location : '-' }}</td>
                                    <td>{{ $payment->lease ? $payment->lease->property?->rent : '-' }}</td>
                                    <td>{{ $payment->paid_at->format('m-d-Y') }}</td>
                                    <td>{{ $payment->amount }}</td>
                                    <td>{{ $payment->invoice->fine ? $payment->invoice->fine->amount : '0' }}</td>
                                    <td>{{ $payment->type->name }}</td>
                                    <td>{{ $payment->mode->name }}</td>
                                    <td>{{ $payment->previous_balance }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 11 : 10 }}">Records not found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="px-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
