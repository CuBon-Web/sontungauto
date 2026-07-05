<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\vehicle\VehicleMake;
use App\models\vehicle\VehicleModel;
use App\models\vehicle\VehicleYear;

class VehicleController extends Controller
{
    /* ===================== Hãng xe (Make) ===================== */
    public function listMakes()
    {
        $data = VehicleMake::orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->get();
        return response()->json(['message' => 'success', 'data' => $data], 200);
    }

    public function saveMake(Request $request)
    {
        $slug = $request->slug ?: to_slug($request->name);
        $make = VehicleMake::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'slug' => $slug,
                'status' => $request->status ?? 1,
                'sort_order' => $request->sort_order ?? 0,
            ]
        );
        return response()->json(['message' => 'success', 'data' => $make], 200);
    }

    public function deleteMake($id)
    {
        VehicleModel::where('make_id', $id)->delete();
        VehicleMake::where('id', $id)->delete();
        return response()->json(['message' => 'success'], 200);
    }

    /* ===================== Dòng xe (Model) ===================== */
    public function listModels(Request $request)
    {
        $query = VehicleModel::orderBy('sort_order', 'ASC')->orderBy('name', 'ASC');
        if ($request->make_id) {
            $query->where('make_id', $request->make_id);
        }
        return response()->json(['message' => 'success', 'data' => $query->get()], 200);
    }

    public function saveModel(Request $request)
    {
        $slug = $request->slug ?: to_slug($request->name);
        $model = VehicleModel::updateOrCreate(
            ['id' => $request->id],
            [
                'make_id' => $request->make_id,
                'name' => $request->name,
                'slug' => $slug,
                'status' => $request->status ?? 1,
                'sort_order' => $request->sort_order ?? 0,
            ]
        );
        return response()->json(['message' => 'success', 'data' => $model], 200);
    }

    public function deleteModel($id)
    {
        VehicleModel::where('id', $id)->delete();
        return response()->json(['message' => 'success'], 200);
    }

    /* ===================== Năm (Year) ===================== */
    public function listYears()
    {
        $data = VehicleYear::orderBy('year', 'DESC')->get();
        return response()->json(['message' => 'success', 'data' => $data], 200);
    }

    public function saveYear(Request $request)
    {
        $year = VehicleYear::updateOrCreate(
            ['id' => $request->id],
            [
                'year' => (int) $request->year,
                'status' => $request->status ?? 1,
            ]
        );
        return response()->json(['message' => 'success', 'data' => $year], 200);
    }

    public function deleteYear($id)
    {
        VehicleYear::where('id', $id)->delete();
        return response()->json(['message' => 'success'], 200);
    }
}
