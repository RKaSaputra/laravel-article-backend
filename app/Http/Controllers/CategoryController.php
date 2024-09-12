<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ResponseAPI;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    use ResponseAPI;

    public function index()
    {
        $data = Category::all();

        return $this->success('Data Success', $data, 200);
    }

    public function show($id)
    {
        $data = Category::findOrFail($id);

        return $this->success('Data Success', $data, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|',
            'slug' => 'required|string|unique:categories',
        ]);

        $data = Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        return $this->success('Category Created Successfully.', $data, 200);
    }

    public function update(Request $request, $id)
    {
        $data = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories',
        ]);
        
        $data->update($validated);
        
        return $this->success('Category updated successfully', ['categories' => $data], 200);
    }

    public function destroy($id)
    {
        $data = Category::findOrFail($id);
        $data->delete();
        
        return $this->success('Category deleted successfully', null, 200);
    }
}
