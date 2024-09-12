<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Traits\ResponseAPI;

class TagController extends Controller
{
    use ResponseAPI;

    public function index()
    {
        $data = Tag::all();

        return $this->success('Data Success', $data, 200);
    }
    
    public function show($id)
    {
        $data = Tag::findOrFail($id);

        return $this->success('Data Success', $data, 200);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|',
            'slug' => 'required|string|unique:tags',
        ]);

        $data = Tag::create([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        return $this->success('Tag Created Successfully.', $data, 200);
    }
    
    public function update(Request $request, $id)
    {
        $data = Tag::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:tags',
        ]);
        
        $data->update($validated);
        
        return $this->success('Tag updated successfully', ['tag' => $data], 200);
    }
    
    public function destroy($id)
    {
        $data = Tag::findOrFail($id);
        $data->delete();
        
        return $this->success('Tag deleted successfully', null, 200);
    }
}
