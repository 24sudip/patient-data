<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Observation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ObservationController extends Controller
{
    public function storeSingle(Request $request) {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|numeric|exists:patients,id',
            'category_id' => 'required|numeric|exists:categories,id',
            'sub_category_id' => 'required|numeric|exists:sub_categories,id',
            'date' => 'required|date_format:d-M-Y',
            'detail' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(data: [
                'status'=>'failed',
                'message'=>$validator->messages()->first()
            ], status: 500);
        }
        $observation = Observation::create([
            'patient_id'=>$request->patient_id,
            'category_id'=>$request->category_id,
            'sub_category_id'=>$request->sub_category_id,
            'date'=>Carbon::createFromFormat('d-M-Y', $request->date)->format("Y-m-d H:i:s"),
            'detail'=>$request->detail
        ]);
        return response()->json(data: [
            'status'=>'success',
            'message'=>'Observation created successfully',
            'observation'=>$observation,
        ], status: 201);
    }

    public function storeMultiple(Request $request) {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|numeric|exists:patients,id',
            'category_id' => 'required|numeric|exists:categories,id',
            'sub_category_id' => 'required|numeric|exists:sub_categories,id',
            'dates' => 'required|array|min:1',
            'dates.*' => 'required|date_format:d-M-Y',
            'details' => 'required|array|min:1',
            'details.*' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(data: [
                'status'=>'failed',
                'message'=>$validator->messages()->first()
            ], status: 500);
        }
        $date_items = Count($request->dates);
        for ($i=0; $i < $date_items; $i++) {
            $observation_item = new Observation();
            $observation_item->patient_id = $request->patient_id;
            $observation_item->category_id = $request->category_id;
            $observation_item->sub_category_id = $request->sub_category_id;
            $observation_item->date = Carbon::createFromFormat('d-M-Y', $request->dates[$i])->format("Y-m-d H:i:s");
            $observation_item->detail = $request->details[$i];
            $observation_item->save();
        }
        $observations = Observation::latest()->limit($date_items)->get();
        return response()->json(data: [
            'status'=>'success',
            'message'=>'Observation created successfully',
            'observations'=>$observations,
        ], status: 201);
    }

    public function observBySub($patient_id) {
        // \DB
        $latestIds = Observation::where('patient_id', $patient_id)->select(DB::raw('MAX(id) as id'))->groupBy('sub_category_id')->pluck('id');
        $observations = Observation::with(['category','sub_category'])->whereIn('id', $latestIds)->orderByDesc('id')->get();
        if ($observations->isEmpty()) {
            return response()->json(data:[
                'status'=>'failed',
                'message'=>'No observation found'
            ],status:404);
        }
        return response()->json(data: [
            'status'=>'success',
            'message'=>'Group observations retrieved successfully',
            'observations'=>$observations,
        ], status: 200);
    }

    public function observByPatient($patient_id, $sub_category_id) {
        $observations = Observation::with(['category', 'sub_category', 'patient'])
        ->where(['patient_id'=>$patient_id,'sub_category_id'=>$sub_category_id])->get();
        if ($observations->isEmpty()) {
            return response()->json(data:[
                'status'=>'failed',
                'message'=>'No observation found'
            ],status:404);
        }
        return response()->json(data: [
            'status'=>'success',
            'message'=>'All observations retrieved successfully',
            'observations'=>$observations,
        ], status:201);
    }

    public function destroy($id) {
        $observation = Observation::where('id', $id)->first();
        if ($observation) {
            $observation->delete();
            return response()->json(data:[
                'status'=>'success',
                'message'=>'observation deleted successfully'
            ], status:200);
        } else {
            return response()->json(data:[
                'status'=>'failed',
                'message'=>'This observation does not exist'
            ], status:404);
        }
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'date' => 'required|date_format:d-M-Y',
            'detail' => 'required',
            'observation_id' => 'required|exists:observations,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>'validation error',
                'errors'=>$validator->messages(),
            ], 422);
        }
        Observation::find($request->observation_id)->update([
            'patient_id'=>$request->patient_id,
            'category_id'=>$request->category_id,
            'sub_category_id'=>$request->sub_category_id,
            'date'=>Carbon::createFromFormat('d-M-Y', $request->date)->format("Y-m-d H:i:s"),
            'detail'=>$request->detail
        ]);
        return response()->json([
            'status'=>'success',
            'message'=>'observation updated successfully',
            'observation'=>Observation::find($request->observation_id),
        ], 200);
    }
}
