<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ResponseAPI;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    use ResponseAPI;

    public function index(Request $request)
    {
        if(!Gate::allows('manage')){
            return $this->error('Unauthorized access', 403);
        }

        $search = $request->query('name');

        $query = Category::query();

        if($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $data = $query->paginate(10);

        return $this->success('Data Success', $data, 200);
    }

    public function show($id)
    {
        if(!Gate::allows('manage')){
            return $this->error('Unauthorized access', 403);
        }

        $data = Category::findOrFail($id);

        return $this->success('Data Success', $data, 200);
    }

    public function store(Request $request)
    {
        if(!Gate::allows('manage')){
            return $this->error('Unauthorized access', 403);
        }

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
        if(!Gate::allows('manage')){
            return $this->error('Unauthorized access', 403);
        }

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
        if(!Gate::allows('manage')){
            return $this->error('Unauthorized access', 403);
        }
        
        $data = Category::findOrFail($id);
        $data->delete();
        
        return $this->success('Category deleted successfully', null, 200);
    }
}
