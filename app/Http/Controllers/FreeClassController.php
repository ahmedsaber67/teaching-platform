<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FreeClassController extends Controller
{
    public function show(): View
    {
        return view('free-class');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'track' => ['required', 'string', 'max:60'],
            'grade' => ['required', 'string', 'max:60'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'اكتب رقم موبايل صحيح، مثال: 01012345678',
        ]);

        Lead::create($data + ['kind' => Lead::KIND_FREE_CLASS, 'status' => 'new']);

        return redirect()
            ->route('free-class.show')
            ->with('status', 'وصل الطلب. هبعتلك رسالة على واتساب بميعاد الحصة.');
    }
}
