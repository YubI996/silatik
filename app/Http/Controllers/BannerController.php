<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\Banner\CreateBannerRequest;
use App\Http\Requests\Banner\UpdateBannerRequest;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class BannerController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('Banner/BannerManage');
    }

    public function dataProcessing(Request $request)
    {
        $loadData = Banner::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateBannerRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            if (!empty($request->images)) {
                # code...    
                // Get the file from the request
                $file = $request->file('images')[0]['raw'];
                // Define the upload path in the public directory
                $destinationPath = public_path('storage/uploads/banner');
                // Move the file to the public/uploads directory
                $fileName = time() . '-' . $file->getClientOriginalName();
                $file->move($destinationPath, $fileName);

                $validated['images'] = $fileName;
            } else {
                $validated['images'] = null;
            }
            $banner = Banner::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','Berhasil menambahkan data Banner');
        } catch (\Throwable $e) {
            dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Gagal menambahkan data Banner'
            ]);
        }
    }
    public function update(Banner $banner, UpdateBannerRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            if (!empty($request->images)) {
                # code...    
                // Get the file from the request
                $file = $request->file('images')[0]['raw'];
                // Define the upload path in the public directory
                $destinationPath = public_path('storage/uploads/banner');
                // Move the file to the public/uploads directory
                $fileName = time() . '-' . $file->getClientOriginalName();
                $file->move($destinationPath, $fileName);

                $validated['images'] = $fileName;
            } else {
                $validated['images'] = null;
            }
            $banner->update($validated);

            DB::commit();
            return redirect()->back()->with('message','Berhasil update Banner');
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Berhasil update Banner'
            ]);
        }
    }
    public function delete(Banner $banner, Request $request)
    {
        $banner->delete();
        return redirect()->back()->with('message','Berhasil menghapus data Banner');
    }
}
