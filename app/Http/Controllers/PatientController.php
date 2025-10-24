<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Validator;

class PatientController extends Controller
{
    public function index() {
        return response()->json(data: [
            'status'=>'success',
            'message'=>'All patients retrieved successfully',
            'patient'=>Patient::latest()->get(),
        ], status: 201);
    }

    public function search(Request $request) {
        $validator = Validator::make($request->all(), [
            'search'=>'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>$validator->messages()->first()
            ]);
        }
        $patients = Patient::
        where('name','like','%'.$request->search.'%')->
        orWhere('phone','like','%'.$request->search.'%')->
        get();
        return response()->json(data: [
            'status'=>'success',
            'message'=>'Patient searched successfully',
            'patients'=>$patients,
        ], status: 201);
    }
}

