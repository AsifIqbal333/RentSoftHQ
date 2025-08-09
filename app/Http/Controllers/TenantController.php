<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\TenantRequest;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\TenantWelcomeNotification;
use App\Traits\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    use FileUpload;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tenants.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tenants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TenantRequest $request)
    {
        if (is_onwer()) {
            $plan = request()->user()->plan();
            if (!$plan) {
                return back()->with('error', 'You need to subscribe to a plan to create tenants.');
            }
            if ($plan->tenants <= Tenant::count()) {
                return back()->with('error', 'You have reached your tenants limit for your subscribed plan.');
            }
        }


        try {
            DB::transaction(function () use ($request) {
                // create user
                $name = "$request->first_name $request->last_name";
                $user = User::create([
                    'role_id' => UserRole::TENANT->value,
                    'name' => $name,
                    'username' => unique_username($name),
                    'email' => $request->email,
                    'password' => Hash::make('password')
                ]);

                // arraneg tenant data
                $validatedData = $request->validated();

                $validatedData['user_id'] = $user->id;
                $validatedData['owner_id'] = is_admin() ? $validatedData['owner_id'] : auth()->id();

                $validatedData['active'] = true;

                $image = $request->file('image');
                $driving_licence = $request->file('driving_licence');

                unset($validatedData['email']);
                unset($validatedData['image']);
                unset($validatedData['driving_licence']);

                // Create the tenant
                $tenant = Tenant::create($validatedData);

                // Handle image upload
                if ($request->hasFile('image')) {
                    $imageUrl = $this->fileUpload($image, 'tenants/images');
                    $tenant->images()->create(['url' => $imageUrl]);

                    // add some delay (1s) to have different created time between two images
                    sleep(1);
                }

                // Handle driving licence upload
                if ($request->hasFile('driving_licence')) {
                    $drivingLicenceUrl = $this->fileUpload($driving_licence, 'tenants/driving_licences');
                    $tenant->images()->create(['url' => $drivingLicenceUrl]);
                }

                // Send welcome notification
                $user->notify(new TenantWelcomeNotification($user->username, $user->email));
            });



            return redirect()
                ->route(route_name() . '.tenants.index')
                ->with('success', 'Tenant created successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                // ->with('error', 'An error occurred while creating the tenant. Please try again.');
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tenant $tenant)
    {
        $tenant->load(['images', 'user']);

        return view('tenants.show', compact('tenant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tenant $tenant)
    {
        return view('tenants.edit', compact('tenant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TenantRequest $request, Tenant $tenant)
    {
        try {
            $validatedData = $request->validated();
            $image = $request->hasFile('image') ? $request->file('image') : null;
            $driving_licence = $request->hasFile('driving_licence') ? $request->file('driving_licence') : null;

            // update user
            User::find($tenant->user_id)->update([
                'name' => "$request->first_name $request->last_name",
                'email' => $request->email,
            ]);

            unset($validatedData['email']);
            unset($validatedData['image']);
            unset($validatedData['driving_licence']);

            // Update the tenant
            $tenant->update($validatedData);

            // Handle image upload
            if ($image) {
                // Delete old image if exists
                if ($tenant->image) {
                    $this->deleteFile($tenant->image);
                }
                $imageUrl = $this->fileUpload($image, 'tenants/images');
                $tenant->images()->where(['url' => $tenant->image])->update(['url' => $imageUrl]);
            }

            // Handle driving licence upload
            if ($driving_licence) {
                // Delete old driving licence if exists
                if ($tenant->driving_licence) {
                    $this->deleteFile($tenant->driving_licence);
                }
                $drivingLicenceUrl = $this->fileUpload($driving_licence, 'tenants/driving_licences');

                $tenant->images()->where(['url' => $tenant->driving_licence])->update(['url' => $drivingLicenceUrl]);
            }

            return redirect()
                ->route(route_name() . '.tenants.index')
                ->with('success', 'Tenant updated successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                // ->with('error', 'An error occurred while updating the tenant. Please try again.');
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tenant $tenant)
    {
        //
    }
}
