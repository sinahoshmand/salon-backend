<?php

namespace App\Http\Controllers\Admin\Salon;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Salon\SalonRequest;
use App\Http\Requests\Admin\Salon\SalonUpdateRequest;
use App\Http\Resources\Admin\Salon\SalonCollection;
use App\Http\Resources\Admin\Salon\SalonResource;
use App\Models\Salon;
use Illuminate\Http\Request;

class SalonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = Salon::latest();
        if ($request->has('search')) {
            $q->where('name' , 'like' , '%'.$request->search.'%');
        }
        $salons = $q->with(['owner'])
            ->paginate(15);
        return new SalonCollection($salons);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SalonRequest $request)
    {
        $inputs = $request->validated();


        $salon = Salon::create($inputs);

        $salon->addMediaFromRequest('image')
            ->toMediaCollection('image');
        $salon->addMediaFromRequest('video')
            ->toMediaCollection('video');

        return new SalonResource($salon);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $salon = Salon::withCount('services')->findOrFail($id);
        return new SalonResource($salon);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SalonUpdateRequest $request, string $id)
    {
        $inputs = $request->validated();
        $salon = Salon::findOrFail($id);
         $salon->update($inputs);

        if ($request->hasFile('image')) {
            $salon->clearMediaCollection('image');
            $salon->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }
        if ($request->hasFile('video')) {
            $salon->clearMediaCollection('video');
            $salon->addMediaFromRequest('video')
                ->toMediaCollection('video');
        }

        return new SalonResource($salon);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $salon = Salon::findOrFail($id);
         $salon->clearMediaCollection('image');
         $salon->delete();
        return response()->json([
            'message' => 'Category deleted successfully'
        ] , 200);
    }
}
