 <div class="container">
     <div class="row mt-4">
         <div class="col-md-4">
             <form method="Get" action="#">
                 <div class="input-group">
                     <input type="search" name="search" class="form-control" placeholder="Search" wire:model.live="query">
                     {{-- <button class="btn btn-dark" type="submit">Search</button> --}}
                 </div>
             </form>
         </div>
         <div class="col-md-8 text-right mt-1">
             <a href="{{ route(route_name() . '.properties.create') }}" class="btn btn-primary">Add Property</a>
         </div>
     </div>

     <div class="row mt-4">
         <div class="col-md-12">
             @include('partials.alert')
         </div>
         <div class="col-md-12">
             <div class="card">
                 <div class="card-header bg-purple text-white">
                     <div class="card-header-title">Properties List</div>
                 </div>

                 <div class="card-body table-responsive p-0">
                     <!-- <table class="table table-striped mb-4"> -->
                     <table class="table table-head-fixed text-nowrap">
                         <tr>
                             <x-owner-th />
                             <th>NAME</th>
                             <th>TYPE</th>
                             <th>ADDRESS</th>
                             <th>TENANT</th>
                             <th>RATE</th>
                             <th>STATUS</th>
                             <th>IMAGE</th>
                             <th width="150">ACTION</th>
                         </tr>
                         @forelse ($properties as $property)
                             @php
                                 $note =
                                     strlen($property->note) > 30
                                         ? substr($property->note, 0, 30) . '...'
                                         : $property->note;
                                 $location =
                                     strlen($property->location) > 30
                                         ? substr($property->location, 0, 30) . '...'
                                         : $property->location;
                                 $lease = $property->lease;
                                 $tenant = $lease?->tenant;
                             @endphp
                             <tr>
                                 @admin()
                                     <x-owner-td :owner="$property->owner" />
                                 @endadmin

                                 <td>{{ $property->house_no }}</td>
                                 <td>{{ $property->type }}</td>
                                 <td>{{ $location }}</td>
                                 <td>
                                     @if ($tenant)
                                         <a href="{{ route(route_name() . '.tenants.show', $tenant->id) }}">
                                             {{ $tenant->fullname }}
                                         </a>
                                     @else
                                         -
                                     @endif
                                 </td>
                                 <td>{{ $property->rent }}</td>
                                 <td>
                                     @if ($property->status === \App\Enums\PropertyStatus::OCCUPIED->value)
                                         <a href="{{ route(route_name() . '.leases.show', $lease->id) }}"
                                             class="btn-link">{{ $property->status }}</a>
                                     @else
                                         {{ $property->status }}
                                     @endif
                                 </td>
                                 <td>
                                     <img src="{{ asset($property->image) }}" style="width: 50px;height: 50px;">
                                 </td>
                                 <td>

                                     <a href="{{ route(route_name() . '.properties.edit', $property->id) }}"
                                         class="btn btn-primary btn-sm">Edit</a>
                                     <button wire:confirm="Are you want to delete?"
                                         wire:click="deleteProperty({{ $property->id }})"
                                         class="btn btn-danger btn-sm">Delete</button>
                                 </td>


                             </tr>
                         @empty
                             <tr>
                                 <td colspan="{{ $isAdmin ? 9 : 8 }}">Records not found.</td>
                             </tr>
                         @endforelse
                     </table>

                     <div class="px-4">
                         {{ $properties->links() }}
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
