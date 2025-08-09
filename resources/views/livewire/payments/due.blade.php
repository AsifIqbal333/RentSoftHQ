<div class="container">
    <div class="row mt-4">
        <div class="col-md-12">
            @include('partials.alert')
            <div class="card">
                <div class="card-header bg-purple text-white">
                    <div class="card-header-title">Due Payments List</div>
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

                    {{-- <button class="btn btn-primary" onclick="window.print();">
                            <i class="ace-icon fa fa-print"></i> Print
                        </button> --}}
                </div>

                <div class="card-body table-responsive p-0" id="card-body">
                    <table class="table table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <x-owner-th />
                                <th>TENANT</th>
                                <th>PROPERTY</th>
                                <th>LOCATION</th>
                                <th>RENT</th>
                                <th>BALANCE</th>
                                <th>LEASE DATE</th>
                                <th>DUE DATE</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->id }}</td>
                                    @admin()
                                        <x-owner-td :owner="$invoice->owner" />
                                    @endadmin

                                    <td>{{ $invoice->lease ? $invoice->lease->tenant?->fullname : '-' }}</td>
                                    <td>{{ $invoice->lease ? $invoice->lease->property?->house_no : '-' }}</td>
                                    <td>{{ $invoice->lease ? $invoice->lease->property?->location : '-' }}</td>
                                    <td>{{ number_format($invoice->amount, 2) }}</td>
                                    <td>{{ lease_current_balance($invoice) }}</td>
                                    <td>{{ $invoice->lease ? $invoice->lease->started_at->format('m-d-Y') : '-' }}</td>
                                    <td>{{ $invoice->due_date->format('m-d-Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 9 : 8 }}">Records not found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="px-4">
                        {{ $invoices->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
