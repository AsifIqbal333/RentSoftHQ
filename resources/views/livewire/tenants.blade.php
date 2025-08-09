<div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="search" class="form-control" placeholder="Search" wire:model.live="query">
                </div>
            </div>
            <div class="col-md-8 text-right mt-1">
                <a href="{{ route(route_name() . '.tenants.create') }}" class="btn btn-primary">Add Tenant</a>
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
                        <div class="card-header-title">All Tenants List</div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <x-owner-th />
                                    <th>NAME</th>
                                    <th>ADDRESS</th>
                                    <th>PHONE NUMBER</th>
                                    <th>EMAIL</th>
                                    <th>LICENSE ID</th>
                                    <th width="150">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenants as $index => $tenant)
                                    <tr @if (!$tenant->active) style="background-color: #dc3545;" @endif>
                                        @admin()
                                            <x-owner-td :owner="$tenant->owner" />
                                        @endadmin

                                        <td>{{ $tenant->full_name }}</td>
                                        <td>{{ $tenant->address ? str($tenant->address)->limit(30) : 'N/A' }}</td>
                                        <td>{{ $tenant->phone_number ?? 'N/A' }}</td>
                                        <td>{{ $tenant->email ?? 'N/A' }}</td>
                                        <td>
                                            @if ($tenant->driving_licence)
                                                <a href="{{ route(route_name() . '.tenants.show', $tenant->id) }}">
                                                    <img src="{{ asset($tenant->driving_licence) }}"
                                                        alt="Driving Licence"
                                                        style="width: 50px; height: 50px; object-fit: cover;"
                                                        class="rounded">
                                                </a>
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route(route_name() . '.tenants.edit', $tenant) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <button wire:confirm="Are you want to delete?"
                                                wire:click="deleteTenant({{ $tenant->id }})"
                                                class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center text-muted py-4">
                                            No tenants found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="px-4">
                            {{ $tenants->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
