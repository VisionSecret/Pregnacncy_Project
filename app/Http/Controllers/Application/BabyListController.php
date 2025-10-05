<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use App\Models\BabyList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BabyListController extends Controller
{
    public function index(Request $request)
    {
        $mother = $request->user();
        $babies = BabyList::where('mother_id', $mother->id)->get();

        return response()->json($babies);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'nullable|date',
            'first_move' => 'nullable|date',
            'first_heartbeat' => 'nullable|date',
            'baby_serial' => 'nullable|integer',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $baby = new BabyList();
        $baby->mother_id = $request->user()->id;
        $baby->name = $request->name;
        $baby->gender = $request->gender;
        $baby->birth_date = $request->birth_date;
        $baby->first_move = $request->first_move;
        $baby->first_heartbeat = $request->first_heartbeat;
        $baby->baby_serial = $request->baby_serial;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/babies'), $filename);
            $baby->photo = 'uploads/babies/' . $filename;
        }

        $baby->save();

        return response()->json([
            'message' => 'Baby added successfully',
            'baby' => $baby
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $baby = BabyList::where('mother_id', $request->user()->id)->find($id);

        if (!$baby) {
            return response()->json(['message' => 'Baby not found'], 404);
        }

        return response()->json($baby);
    }

    public function update(Request $request, $id)
    {
        $baby = BabyList::where('mother_id', $request->user()->id)->find($id);

        if (!$baby) {
            return response()->json(['message' => 'Baby not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'gender' => 'sometimes|required|in:male,female,other',
            'birth_date' => 'nullable|date',
            'first_move' => 'nullable|date',
            'first_heartbeat' => 'nullable|date',
            'baby_serial' => 'nullable|integer',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->has('name')) $baby->name = $request->name;
        if ($request->has('gender')) $baby->gender = $request->gender;
        if ($request->has('birth_date')) $baby->birth_date = $request->birth_date;
        if ($request->has('first_move')) $baby->first_move = $request->first_move;
        if ($request->has('first_heartbeat')) $baby->first_heartbeat = $request->first_heartbeat;
        if ($request->has('baby_serial')) $baby->baby_serial = $request->baby_serial;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/babies'), $filename);
            $baby->photo = 'uploads/babies/' . $filename;
        }

        $baby->save();

        return response()->json([
            'message' => 'Baby updated successfully',
            'baby' => $baby
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $baby = BabyList::where('mother_id', $request->user()->id)->find($id);

        if (!$baby) {
            return response()->json(['message' => 'Baby not found'], 404);
        }

        $baby->delete();

        return response()->json(['message' => 'Baby deleted successfully']);
    }
}
