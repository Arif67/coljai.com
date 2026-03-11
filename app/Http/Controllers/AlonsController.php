<?php

namespace App\Http\Controllers;
use App\Models\TheAlonsModel;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class AlonsController extends Controller
{
   public function index(Request $request)
    {
        $data = TheAlonsModel::orderBy('id', 'DESC')->get();
        return view('backEnd.alosbd.index', compact('data'));
    }
    public function create()
    {
        return view('backEnd.alosbd.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        try {
            if ($request->input('id')) {
                $data = TheAlonsModel::find($request->input('id'));
                if (!$data) {
                    throw new \Exception('Data not found.');
                }
            } else {
                $data = new TheAlonsModel();
            }
            $data->title = $request->input('title');
            $data->description = $request->input('description');
            $data->note = $request->input('note');
            $data->status = $request->input('status') ?? 0;

            if ($data->save()) {
                Toastr::success('Data ' . ($request->input('id') ? 'updated' : 'created') . ' successfully.', 'Success');
                return redirect()->route('alons.index');
            } else {
                throw new \Exception('Failed to save data.');
            }
        } catch (\Exception $e) {
            Log::error('Data save failed: ' . $e->getMessage());
            Toastr::error($e->getMessage(), 'Error');
            return back();
        }
    }


    public function edit($id)
    {
        $data['data'] = TheAlonsModel::find($id);
        return view('backEnd.alosbd.edit', $data);
    }

    public function inactive(Request $request)
    {
        $inactive = TheAlonsModel::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = TheAlonsModel::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $data = TheAlonsModel::find($request->hidden_id);
        $data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
}
