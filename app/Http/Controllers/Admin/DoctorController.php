<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        return view('layout.doctor.index', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'        => 'required|string|max:255|unique:doctors,username',
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'nullable|string|max:255',
            'email'           => 'required|email|max:255|unique:doctors,email',
            'hospital'        => 'nullable|string|max:255',
            'designation'     => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'joined_date'     => 'nullable|date',
            'status'          => 'required|in:active,inactive',
            'bio_data'        => 'nullable|string',
            'availability'    => 'nullable|array',
            'availability.*'  => 'string',
            'photo'           => 'nullable|image|max:2048',
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/doctors'), $photoName);
        }

        Doctor::create([
            'username'        => $request->username,
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'email'           => $request->email,
            'password'        => bcrypt('doctor123'), // ✅ hardcoded password
            'hospital'        => $request->hospital,
            'designation'     => $request->designation,
            'experience_years' => $request->experience_years ?? 0,
            'joined_date'     => $request->joined_date,
            'status'          => $request->status,
            'bio_data'        => $request->bio_data,
            'availability'    => $request->availability, // stored as array
            'photo'           => $photoName,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully.');
    }
}
