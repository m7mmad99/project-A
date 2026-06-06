<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {

        $tasks = DB::table('tasks')->get();

        return view('tasks', compact('tasks'));
    }
    public function create()
    {

        DB::table('tasks')->insert([
            'name' => $_POST['name']
        ]);

        return redirect()->back();
    }
    public function destroy($id)
    {
        $task = Task::find($id);
    
        $task->delete();
    
        return redirect()->back();
    }

    public function edit($id)
{
    $task = Task::find($id);

    $tasks = Task::all();

    return view('tasks', compact('task', 'tasks'));
}
public function update()
{
    $id = $_POST['id'];

    $task = Task::find($id);

    $task->name = $_POST['name'];

    $task->save();

    return redirect('tasks');
}


}
