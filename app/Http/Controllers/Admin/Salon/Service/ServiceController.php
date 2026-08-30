<?php

namespace App\Http\Controllers\Admin\Salon\Service;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Salon\Service\ServiceRequest;
use App\Http\Requests\Admin\Salon\Service\ServiceUpdateRequest;

use App\Http\Resources\Admin\Salon\Service\Category\CategoryCollection;
use App\Http\Resources\Admin\Salon\Service\ServiceCollection;
use App\Http\Resources\Admin\Salon\Service\ServiceResource;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $id = $request->id;
        $q = Service::where('salon_id', $id)->latest();
        if ($request->has('search')) {
            $q->where('name' , 'like' , '%'.$request->search.'%');
        }
        $services = $q->with('category')->paginate(15);
        return new ServiceCollection($services);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceRequest $request)
    {
         $inputs = $request->validated();
         $inputs['salon_id'] = $request->id;
         $service = Service::create($inputs);
        $service->addMediaFromRequest('image')
            ->toMediaCollection('image');
         return new ServiceResource($service);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = Service::findOrFail($id);
        return new ServiceResource($service);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceUpdateRequest $request, string $id)
    {
        $inputs = $request->validated();
        $service = Service::findOrFail($id);
          $service->update($inputs);
        if($request->hasFile('image')){
            $service->clearMediaCollection('image');
            $service->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }
        return new ServiceResource($service);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Service::findOrFail($id);
        $service->clearMediaCollection('image');
        $service->delete();
        return response()->json([
            'message' => 'Category deleted successfully'
        ] , 200);
    }


    public function getCategories()
    {
         $cats = Category::select(['id' , 'name'])->get();
        return new CategoryCollection($cats);
    }
}
