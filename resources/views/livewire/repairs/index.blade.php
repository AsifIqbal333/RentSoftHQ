<div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="search" class="form-control" placeholder="Search.." wire:model.live="query">
                </div>
            </div>
            @if ($isTenant)
                <div class="col-md-8 text-right mt-1" wire:ignore>
                    <a href="{{ route('tenant.repairs.create') }}" class="btn btn-primary">New Request</a>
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
                        <div class="card-header-title">All Repair Requests</div>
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
                                    <x-owner-th />
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>PHONE</th>
                                    <th>PROPERTY</th>
                                    <th>STATUS</th>
                                    <th>FILES</th>
                                    <th>CREATED</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requests as $request)
                                    <tr>
                                        {{-- <td>{{ $loop->iteration }}</td> --}}
                                        {{-- <td>
                                            <span>{{ $request->name }}</span>
                                            <span class="d-block">{{ $request->email }}</span>
                                            <span class="d-block">{{ $request->phone }}</span>
                                        </td> --}}
                                        @admin()
                                            <x-owner-td :owner="$request->owner" />
                                        @endadmin

                                        <td>{{ $request->name }}</td>
                                        <td>{{ $request->email }}</td>
                                        <td>{{ $request->phone }}</td>
                                        <td>{{ $request->property?->house_no . '-' . $request->property?->location }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $request->status_badge }}">
                                                {{ $request->status_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ $request->files_count }}</span>
                                        </td>
                                        <td>{{ $request->created_at->format('M d, Y') }}</td>

                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route(route_name() . '.repairs.show', $request->id) }}"
                                                    class="btn btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if ($isTenant)
                                                    <a href="{{ route('tenant.repairs.edit', $request->id) }}"
                                                        class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if ($isOwner || $isAdmin)
                                                    <div class="dropdown">
                                                        <button class="btn btn-outline-secondary dropdown-toggle"
                                                            type="button" data-toggle="dropdown">
                                                            <i class="fas fa-cog"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <form
                                                                action="{{ route(route_name() . '.repairs.updateStatus', $request->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" name="status" value="pending"
                                                                    class="dropdown-item {{ $request->status === 'pending' ? 'active' : '' }}">
                                                                    <i class="fas fa-clock text-warning"></i> Pending
                                                                </button>
                                                                <button type="submit" name="status"
                                                                    value="in_progress"
                                                                    class="dropdown-item {{ $request->status === 'in_progress' ? 'active' : '' }}">
                                                                    <i class="fas fa-cog text-info"></i> In Progress
                                                                </button>
                                                                <button type="submit" name="status" value="completed"
                                                                    class="dropdown-item {{ $request->status === 'completed' ? 'active' : '' }}">
                                                                    <i class="fas fa-check text-success"></i> Completed
                                                                </button>
                                                                <button type="submit" name="status" value="cancelled"
                                                                    class="dropdown-item {{ $request->status === 'cancelled' ? 'active' : '' }}">
                                                                    <i class="fas fa-times text-danger"></i> Cancelled
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $isAdmin ? 9 : 8 }}">Records not found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="px-4">
                            {{ $requests->links() }}
                        </div>

                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div> <!-- col-md-12 -->
        </div> <!-- row -->
    </div> <!-- container -->
</div> <!-- outermost div -->
