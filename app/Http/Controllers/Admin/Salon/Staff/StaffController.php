<?php

namespace App\Http\Controllers\Admin\Salon\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Salon\Staff\StaffRequest;
use App\Http\Requests\Admin\Salon\Staff\StaffUpdateRequest;
use App\Http\Resources\Admin\Salon\Staff\StaffCollection;
use App\Http\Resources\Admin\Salon\Staff\StaffResource;
use App\Models\SalonStaff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $id = $request->id;
        $q = SalonStaff::where('salon_id', $id)->latest();
        if ($request->has('search')) {
            $q->where('name' , 'like' , '%'.$request->search.'%');
        }
        $staffs = $q->paginate(15);
        return new StaffCollection($staffs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StaffRequest $request)
    {
        $inputs =  $request->validated();
        $inputs['social_media'] = [
           'instagram' => $inputs['instagram'] ?? "#",
           'whatsapp' => $inputs['whatsapp'] ?? "#",
           'tiktok' => $inputs['tiktok'] ?? "#",
        ];
       $staff = SalonStaff::create($inputs);
        $staff->addMediaFromRequest('image')
            ->toMediaCollection('image');
         return new StaffResource($staff);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $staff = SalonStaff::findOrFail($id);
         return new StaffResource($staff);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StaffUpdateRequest $request, string $id)
    {
        $inputs =  $request->validated();
        $staff = SalonStaff::findOrFail($id);
        $inputs['social_media'] = [
            'instagram' => $inputs['instagram'] ?? "#",
            'whatsapp' => $inputs['whatsapp'] ?? "#",
            'tiktok' => $inputs['tiktok'] ?? "#",
        ];
        $staff->update($inputs);
        if($request->hasFile('image')){
            $staff->clearMediaCollection('image');
            $staff->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }
        return new StaffResource($staff);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $staff = SalonStaff::findOrFail($id);
        $staff->clearMediaCollection('image');
        $staff->delete();
        return response()->json([
            'message' => 'Salon Staff deleted successfully'
        ] , 200);
    }
}
