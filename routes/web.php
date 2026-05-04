<?php

use App\Models\Contact;

use Illuminate\Http\Request;
Route::post('/contact', function (Request $request) {

    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message
    ]);

    return back()->with('success', 'Message Sent Successfully!');
});


// Admin page (data show)
Route::get('/admin', function (Request $request) {

    if (!Auth::check()) return redirect('/login');

    $query = \App\Models\Contact::query();

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
    }
$contacts = $query->latest()->paginate(5);
  
    return view('admin', compact('contacts'));
});

// Delete
Route::delete('/delete/{id}', function ($id) {

    $contact = Contact::find($id);

    if ($contact) {
        $contact->delete();
    }

    return response()->json(['success' => true]);
});
Route::get('/', function () {
    return view('home');
});
// Login page
Route::get('/login', function () {
    return view('login');
});

// Login submit
Route::post('/login', function (Request $request) {

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        return redirect('/admin');
    }

    return back()->with('error', 'Invalid Credentials');
});

// Logout
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});
