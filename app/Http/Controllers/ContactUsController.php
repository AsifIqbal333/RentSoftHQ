<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\ContactUsRequest;
use App\Models\ContactusQuery;
use App\Models\User;
use App\Notifications\ContactUsNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ContactUsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ContactUsRequest $request)
    {
        $data = $request->validated();
        $data['is_read'] = false;
        $query = ContactusQuery::create($data);

        // send email to admin
        Notification::route('mail', 'jared@istudiosinc.com')->notify(new ContactUsNotification($query));
        // foreach (User::where('role_id', UserRole::ADMIN->value)->get() as $admin) {
        //     $admin->notify(new ContactUsNotification($query));
        // }

        return back()->withFragment('contact')->with('success', 'Your message has been sent successfully.');
    }
}
