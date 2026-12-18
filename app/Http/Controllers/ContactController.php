<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'اكتب رقم موبايل صحيح، مثال: 01012345678',
        ]);

        Lead::create($data + ['kind' => Lead::KIND_CONTACT, 'status' => 'new']);

        return redirect()
            ->route('contact.show')
            ->with('status', 'وصلت الرسالة، وهرد عليك على واتساب.');
    }
}
