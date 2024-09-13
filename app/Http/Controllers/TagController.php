<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Traits\ResponseAPI;
use Illuminate\Support\Facades\Gate;

class TagController extends Controller
{
    use ResponseAPI;

    public function index(Request $request)
    { 
        if(!Gate::allows('manage-tags')){
            return $this->error('Unauthorized access', 403);
        }

        $search = $request->query('name');

        $query = Tag::query();

        if($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $data = $query->paginate(10);

        return $this->success('Request data success', $data, 200);
    }
    
    public function show($id)
    {
        if(!Gate::allows('manage-tags')){
            return $this->error('Unauthorized access', 403);
        }

        $data = Tag::findOrFail($id);

        return $this->success('Request data success', $data, 200);
    }
    
    public function store(Request $request)
    {
        if(!Gate::allows('manage-tags')){
            return $this->error('Unauthorized access', 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:tags',
        ]);

        $data = Tag::create([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        return $this->success('Tag created successfully.', $data, 200);
    }
    
    public function update(Request $request, $id)
    {
        if(!Gate::allows('manage-tags')){
            return $this->error('Unauthorized access', 403);
        }

        $data = Tag::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:tags',
        ]);
        
        $data->update($validated);
        
        return $this->success('Tag updated successfully', ['tags' => $data], 200);
    }
    
    public function destroy($id)
    {
        if(!Gate::allows('manage-tags')){
            return $this->error('Unauthorized access', 403);
        }

        $data = Tag::findOrFail($id);

        if ($data->posts()->count() > 0) {
            return $this->error('Cannot delete tag with associated posts', 400);
        }

        $data->delete();
        
        return $this->success('Tag deleted successfully', null, 200);
    }
}
