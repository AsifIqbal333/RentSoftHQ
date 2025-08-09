<div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="input-group">
                    <input type="search" class="form-control" placeholder="Search..." wire:model.live="query">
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
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>PHONE</th>
                                    <th>SUBJECT</th>
                                    <th>READ</th>
                                    <th>CREATED ON</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($queries as $query)
                                    <tr>
                                        <td>{{ $query->name }}</td>
                                        <td>{{ $query->email }}</td>
                                        <td>{{ $query->phone }}</td>
                                        <td>{{ $query->subject }}</td>
                                        <td>{{ $query->is_read ? 'Yes' : 'No' }}</td>
                                        <td>{{ $query->created_at->toDateTimeString() }}</td>
                                        <td>
                                            <a href="{{ route('admin.contact-us-queries.show', $query->id) }}"
                                                class="btn btn-primary btn-sm">View</a>
                                            <button class="btn btn-danger btn-sm" wire:confirm="Are you sure to delete?"
                                                wire:click="deleteQuery({{ $query->id }})">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">Records not found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="px-4">
                            {{ $queries->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
