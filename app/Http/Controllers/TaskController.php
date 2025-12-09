<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ){}
    public function store(StoreTaskRequest $request){
        $data = $request->validated();
        $task = $this->taskService->store($data);
        return new TaskResource($task);
    }
    public function update(UpdateTaskRequest $request, int $id){
        $data = $request->validated();
        $task = $this->taskService->update($id, $data);
        return new TaskResource($task);
    }
    public function destroy(int $id){
        $this->taskService->destroy($id);
        return response()->json([
        "message" => "Task with id {$id} deleted successfully"
    ], 200);
    }
    public function show(int $id){
        $task = $this->taskService->show($id);
        return new TaskResource($task);
    }
    public function index(Request $request)
        {
            $result = $this->taskService->index($request);

            return response()->json([
                'data' => TaskResource::collection($result['data']),
                'offset' => $result['offset'],
                'pagination' => [
                    'page'       => (int) floor($result['offset'] / $result['limit']) + 1,
                    'limit'      => $result['limit'],
                    'total'      => $result['total'],
                    'totalPages' => (int) ceil($result['total'] / $result['limit']),
                    'hasNext'    => $result['offset'] + $result['limit'] < $result['total'],
                    'hasPrev'    => $result['offset'] > 0,
                ],
            ]);
        }
}
