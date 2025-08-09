<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactusQuery;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index()
    {
        return view('admin.contact-us-queries.index');
    }

    public function show(ContactusQuery $query)
    {
        // Mark the query as read when it is viewed
        if (!$query->is_read) {
            $query->update(['is_read' => true]);
        }

        return view('admin.contact-us-queries.show', compact('query'));
    }
}
