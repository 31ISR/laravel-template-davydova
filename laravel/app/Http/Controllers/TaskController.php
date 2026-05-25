<?php

namespace App\Http\Controllers;

use App\Models\User;
use Database\Seeders\TaskSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    
    public function index()
    {
        /**@var User $user
         */
        $user = Auth::user();
        $tasks = $user->tasks()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
        
    }

    public function store()
    {
        $validated= $request->validate([
            'title' => "required|string|max:255",
            'desripption' => 
            'status' => "required|
            'priority' =>"required|
            'due_data' =>
            'category_id' =>
        ])

    }
     
    public function create()
    {
        $user = Auth::user();
        $categories = $user->categories()->get();
        return view('tasks.create', compact('categories'));
        
    }

    public function edit()
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update()
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
