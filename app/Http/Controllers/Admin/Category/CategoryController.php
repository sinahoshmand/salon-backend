<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryRequest;
use App\Http\Requests\Admin\Category\CategoryUpdateRequest;
use App\Http\Resources\Admin\Category\CategoryCollection;
use App\Http\Resources\Admin\Category\CategoryResource;
use App\Http\Services\Image\ImageService;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $q = Category::latest();
         if ($request->has('search')) {
              $q->where('name' , 'like' , '%'.$request->search.'%');
         }
         $categories = $q->paginate(15);
         return new CategoryCollection($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request , ImageService $imageService)
    {
        $inputs = $request->validated();
        $inputs['name'] = [
            'fa' => $inputs['name_fa']  ?? '',
            'en' => $inputs['name'],
        ];

        if($request->hasFile('image')){
            $imageService->setExclusiveDirectory('uploads'.DIRECTORY_SEPARATOR.'services');
            $result = $imageService->save($inputs['image'] , 100);
            $inputs['image'] = $result;
        }

        if($request->hasFile('icon')){
            $imageService->setExclusiveDirectory('uploads'.DIRECTORY_SEPARATOR.'icon');
            $result = $imageService->save($inputs['icon'] , 100);
            $inputs['icon'] = $result;
        }

        $cat =  Category::create($inputs);

        $cat
            ->addMediaFromRequest('image')
            ->toMediaCollection('image');

        $cat
            ->addMediaFromRequest('icon')
            ->toMediaCollection('icon');


          return new CategoryResource($cat);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = Category::findOrFail($id);
        return new CategoryResource($service);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, string $id , ImageService $imageService)
    {

        $inputs = $request->validated();
        $service = Category::findOrFail($id);

        $inputs['name'] = [
            'fa' => $inputs['name_fa']  ?? '',
            'en' => $inputs['name'],
        ];

        if($request->hasFile('image')){
            $imageService->setExclusiveDirectory('uploads'.DIRECTORY_SEPARATOR.'services');
            $result = $imageService->save($inputs['image'] , 100);
            $inputs['image'] = $result;
        }else{
            $inputs['image'] = $service->image ?? null;
        }

        if($request->hasFile('icon')){
            $imageService->setExclusiveDirectory('uploads'.DIRECTORY_SEPARATOR.'icon');
            $result = $imageService->save($inputs['icon'] , 100);
            $inputs['icon'] = $result;
        }else{
            $inputs['icon'] = $service->icon ?? null;
        }

        $service->update($inputs);
        return new CategoryResource($service->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id , ImageService $imageService)
    {
         $service = Category::findOrFail($id);
        $service->clearMediaCollection('image');
        $service->clearMediaCollection('icon');
        $service->delete();
        return response()->json([
            'message' => 'Category deleted successfully'
        ] , 200);
    }
}
