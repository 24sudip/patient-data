<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Patient, Prescription};
use Illuminate\Support\Facades\{Validator, File};

class PrescriptionController extends Controller
{
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name'=>'required|string|max:255',
            'age'=>'required|numeric',
            'gender'=>'required|in:Male,Female,Other',
            'weight'=>'required',
            'phone'=>'required|min:11',
            'address'=>'required|string|max:255',
            'disease'=>'required|string|max:255'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>$validator->messages()->first()
            ]);
        }
        $patient_exist = Patient::where('phone', $request->phone)->first();
        if ($patient_exist) {
            $patient_exist->update([
                'age'=>$request->age,
                'weight'=>$request->weight,
                'address'=>$request->address
            ]);
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = rand().$image->getClientOriginalName();
                $image->move(public_path('/prescription-photo'), $imageName);
                $imagePath = "/prescription-photo/". $imageName;
            }
            $prescription = Prescription::create([
                'patient_id'=>$patient_exist->id,
                'disease'=>$request->disease,
                'image'=>isset($imagePath) ? $imagePath : null,
                'date_time'=>now()->format('d-m-Y H:i:sa'),
            ]);
            return response()->json([
                'status'=>'success',
                'message'=>'Prescription for previous patient created successfully',
                'patient'=>$patient_exist,
                'prescription'=>$prescription,
            ], 201);
        } else {
            $patient = Patient::create([
                'name'=>$request->name,
                'age'=>$request->age,
                'gender'=>$request->gender,
                'weight'=>$request->weight,
                'phone'=>$request->phone,
                'address'=>$request->address
            ]);
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = rand().$image->getClientOriginalName();
                $image->move(public_path('/prescription-photo'), $imageName);
                $imagePath = "/prescription-photo/". $imageName;
            }
            $prescription = Prescription::create([
                'patient_id'=>$patient->id,
                'disease'=>$request->disease,
                'image'=>isset($imagePath) ? $imagePath : null,
                'date_time'=>now()->format('d-m-Y H:i:sa'),
            ]);
            return response()->json([
                'status'=>'success',
                'message'=>'Prescription created successfully',
                'patient'=>$patient,
                'prescription'=>$prescription,
            ], 201);
        }
    }
    // ==========
    // ==========
    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'name'=>'required',
            'age'=>'required|numeric',
            'gender'=>'required|in:Male,Female,Other',
            'weight'=>'required',
            'phone'=>'required|min:11',
            'address'=>'required',
            'disease'=>'required',
            'prescription_id'=>'required|numeric|exists:prescriptions,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>'validation error',
                'errors'=>$validator->messages(),
            ],422);
        }
        $patient_exist = Patient::where('phone', $request->phone)->first();
        $prescription = Prescription::find($request->prescription_id);
        if ($patient_exist) {
            $patient_exist->update([
                'name'=>$request->name,
                'age'=>$request->age,
                'gender'=>$request->gender,
                'weight'=>$request->weight,
                'address'=>$request->address
            ]);
            if ($request->hasFile('image')) {
                if (File::exists(public_path($prescription->image))) {
                    File::delete(public_path($prescription->image));
                }
                $image = $request->file('image');
                $imageName = rand().$image->getClientOriginalName();
                $image->move(public_path('/prescription-photo'), $imageName);
                $imagePath = "/prescription-photo/". $imageName;
            }
            Prescription::find($request->prescription_id)->update([
                'patient_id'=>$patient_exist->id,
                'disease'=>$request->disease,
                'image'=>isset($imagePath) ? $imagePath : $prescription->image,
                'date_time'=>now()->format('d-m-Y H:i:sa'),
            ]);
            return response()->json([
                'status'=>'success',
                'message'=>'Prescription for previous patient updated successfully',
                'patient'=>$patient_exist,
                'prescription'=>Prescription::find($request->prescription_id),
            ], 200);
        } else {
            $patient = Patient::create([
                'name'=>$request->name,
                'age'=>$request->age,
                'gender'=>$request->gender,
                'weight'=>$request->weight,
                'phone'=>$request->phone,
                'address'=>$request->address
            ]);
            if ($request->hasFile('image')) {
                if (File::exists(public_path($prescription->image))) {
                    File::delete(public_path($prescription->image));
                }
                $image = $request->file('image');
                $imageName = rand().$image->getClientOriginalName();
                $image->move(public_path('/prescription-photo'), $imageName);
                $imagePath = "/prescription-photo/". $imageName;
            }
            Prescription::find($request->prescription_id)->update([
                'patient_id'=>$patient->id,
                'disease'=>$request->disease,
                'image'=>isset($imagePath) ? $imagePath : $prescription->image,
                'date_time'=>now()->format('d-m-Y H:i:sa'),
            ]);
            return response()->json([
                'status'=>'success',
                'message'=>'Prescription updated successfully',
                'patient'=>$patient,
                'prescription'=>Prescription::find($request->prescription_id),
            ], 200);
        }
    }

    public function history($patient_id) {
        $prescriptions = Prescription::with('patient')->where('patient_id', $patient_id)->get();
        if ($prescriptions->isNotEmpty()) {
            return response()->json(data: [
                'status'=>'success',
                'message'=>'History visited successfully',
                'prescriptions'=>$prescriptions,
            ], status: 201);
        } else {
            return response()->json(data: [
                'status'=>'failed',
                'message'=>'No prescription belongs to this patient'
            ], status: 500);
        }
    }

    public function destroy($id) {
        $prescription = Prescription::where('id', $id)->first();
        if (!$prescription) {
            return response()->json([
                'status'=>'failed',
                'message'=>'No prescription found'
            ], 404);
        }
        if (File::exists(public_path($prescription->image))) {
            File::delete(public_path($prescription->image));
        }
        $prescription->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'Prescription deleted successfully'
        ], 200);
    }
}
