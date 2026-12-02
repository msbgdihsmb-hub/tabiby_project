<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
{
    $doctors = Doctor::query()
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('specialty', 'like', "%$search%")
                  ->orWhere('area', 'like', "%$search%");
            });
        })
        ->when($request->specialty, function ($query, $specialty) {
            $query->where('specialty', $specialty);
        })
        ->get();

    return view('doctors.index', compact('doctors'));
}
public function home(Request $request)
{
    $doctors = Doctor::query()
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('specialty', 'like', "%$search%")
                  ->orWhere('area', 'like', "%$search%");
            });
        })
        ->when($request->specialty, function ($query, $specialty) {
            $query->where('specialty', $specialty);
        })
        ->when($request->area, function ($query, $area) {
    $query->where('area', $area);
})
        ->get();
$areas = Doctor::whereNotNull('area')->where('area', '!=', '')->distinct()->pluck('area');
    return view('welcome', compact('doctors','areas'));
}
public function show(Doctor $doctor)
{
    return view('doctors.show', compact('doctor'));
}
}