<div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="search" class="form-control" placeholder="Search By Property,Tenant"
                        wire:model.live="query">
                </div>
            </div>
            @if ($isOwner || $isAdmin)
                <div class="col-md-8 text-right mt-1">
                    <a href="{{ route(route_name() . '.leases.create') }}" class="btn btn-primary">Create Lease</a>
                </div>
            @endif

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
                        <div class="card-header-title">All Leases List</div>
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
                                    <x-owner-th />
                                    <th>ADDRESS</th>
                                    <th>TENANT</th>
                                    <th>RATE</th>
                                    <th>START DATE</th>
                                    <th>GRACE DAYS</th>
                                    <th>VIEW LEASE</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    @if ($isOwner || $isAdmin)
                                        <th>ACTION</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leases as $index => $lease)
                                    <tr>
                                        @admin()
                                            <x-owner-td :owner="$lease->owner" />
                                        @endadmin

                                        <td>{{ $lease->property?->location }}</td>
                                        <td>
                                            <a href="{{ route(route_name() . '.tenants.show', $lease->tenant?->id) }}">
                                                {{ $lease->tenant?->fullname }}
                                            </a>
                                        </td>
                                        <td>{{ $lease->amount }}</td>
                                        <td>
                                            {{ $lease->started_at->format('m-d-Y') }}
                                        </td>
                                        {{-- <td>{{ $lease->ended_at->format('m-d-Y') }}</td> --}}
                                        <td>{{ $lease->grace_days }}</td>
                                        <td style="text-align: center;">
                                            <a href="{{ route(route_name() . '.leases.show', $lease->id) }}">
                                                <i class="nav-icon fa fa-eye"></i>
                                            </a>
                                        </td>
                                        <td>
                                            @if ($lease->active)
                                                <a href="{{ route(route_name() . '.leases.payment', $lease) }}"
                                                    class="btn btn-info btn-sm">Payment</a>
                                            @else
                                                <button type="button" class="btn btn-danger btn-sm">Inactive</button>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($lease->active)
                                                <button type="button" class="btn btn-success btn-sm">Active</button>
                                            @else
                                                <button type="button" class="btn btn-danger btn-sm">Inactive</button>
                                            @endif
                                        </td>
                                        @if ($isOwner || $isAdmin)
                                            <td>
                                                <a href="{{ route(route_name() . '.leases.edit', $lease->id) }}"
                                                    class="btn btn-primary btn-sm">Edit</a>
                                                <button class="btn btn-danger btn-sm"
                                                    wire:confirm="Are you sure to delete?"
                                                    wire:click="deleteLease({{ $lease->id }})">Delete</button>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ ($isAdmin ? 10 : $isOwner) ? 9 : 8 }}">Records not found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="px-4">
                            {{ $leases->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- @script
    <script>
        $("#start_date").datepicker();
        $("#end_date").datepicker();
    </script>
@endscript --}}
