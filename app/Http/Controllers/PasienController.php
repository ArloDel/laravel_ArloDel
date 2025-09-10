<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller {
    public function index(Request $request) {
        $rumahSakit = RumahSakit::all();
        $query = Pasien::with('rumahSakit');
        if ($request->has('rumah_sakit_id') && $request->rumah_sakit_id != '') {
            $query->where('rumah_sakit_id',$request->rumah_sakit_id);
        }
        $data = $query->get();
        if ($request->ajax()) {
            return view('pasien.table', compact('data'))->render();
        }
        return view('pasien.index', compact('data','rumahSakit'));
    }
    public function store(Request $request) {
        Pasien::create($request->all());
        return redirect()->back();
    }
    public function update(Request $request, $id) {
        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());
        return redirect()->back();
    }
    public function destroy($id) {
        Pasien::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}
