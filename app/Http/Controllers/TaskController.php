<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class TaskController extends Controller
{

    public function __construct() {
    $this->middleware('auth:sanctum');
    }

     public function createTask(Request $request){
    /** @var \App\Models\User $user */
     $user = Auth::user();
     $validate = $request->validate([
        'task_title'   => 'required|string|max:256',
        'description'  => 'nullable|string',
        'status'       => 'required|in:pending,in-progress,completed',
    ]);

    $createTask= $user->tasks()->create([
    "title" => $validate['task_title'],
    "description" => $validate['description'],
    "status" => $validate['status'],
    ]);

    return response()->json([
    'message' => 'Task created successfully!',
    'task'    => $createTask,
    ], 201);


 }
public function updateTask(Request $request, $id) {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $task = $user->tasks()->findOrFail($id);

    $validate_details = $request->validate([
        "task_title" => 'string|nullable',
        "status" => 'string|in:pending,in-progress,completed|nullable',
        "description" => "string|nullable",
    ]);
    if (isset($validate_details['task_title'])) {
        $task->title = $validate_details['task_title'];
    }
    if (isset($validate_details['status'])) {
        $task->status = $validate_details['status'];
    }
    if (isset($validate_details['description'])) {
        $task->description = $validate_details['description'];
    }
    $task->save();

    return response()->json([
        'message' => 'Task updated successfully',
        'task' => $task
    ], 201);
}

 public function deleteTask(Request $request, $id){
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $task = $user->tasks()->findOrFail($id);

   $task->delete();
 }
}
