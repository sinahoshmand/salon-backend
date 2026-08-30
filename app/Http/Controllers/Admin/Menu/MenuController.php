<?php

namespace App\Http\Controllers\Admin\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Menu\MenuRequest;
use App\Http\Resources\Admin\Menu\MenuCollection;
use App\Http\Resources\Admin\Menu\MenuResource;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = Menu::oldest('order');
        if ($request->has('search')) {
            $q->where('name' , 'like' , '%'.$request->search.'%');
        }
        $menus = $q->with('children')->paginate(15);
        return new MenuCollection($menus);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MenuRequest $request)
    {
        $inputs = $request->validated();
        $inputs['name'] = [
            'fa' => $inputs['name_fa'] ?? '',
            'en' => $inputs['name'],
        ];
        $menu = Menu::create($inputs);
        return new MenuResource($menu);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $menu = Menu::findOrFail($id);
        return new MenuResource($menu);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MenuRequest $request, string $id)
    {
        $inputs = $request->validated();
        $menu = Menu::findOrFail($id);
        $inputs['name'] = [
            'fa' => $inputs['name_fa'] ?? '',
            'en' => $inputs['name'],
        ];
         $menu->update($inputs);
        return new MenuResource($menu);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return response()->json([
            'message' => 'Menu deleted successfully'
        ] , 200);
    }
}
