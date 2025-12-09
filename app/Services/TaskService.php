<?php
namespace App\Services;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
class TaskService {
    public function store(array $data): Task {
        $category = Category::find($data['category_id']);
        if (empty($data['image_url']))
        {
            $data['image_url'] = "https://picsum.photos/400/300?random="
            . ($category->image_seed_offset + rand(1, 1000));
        }
        return Task::create($data);
    }
    public function update(int $id, array $data): Task {
        $task = Task::findOrFail($id);
        $task->update($data);
        return $task;
    }
    public function destroy(int $id): void {
        $task = Task::findOrFail($id);
        $task->delete();
    }
    public function show(int $id): Task{
        return Task::findOrFail($id);
    }
    public function index(Request $request) {
        $query = Task::with('category')->orderBy('created_at', 'desc');
        if($request->filled('category_id')){
            $query->where('category_id', $request->query('category_id'));
        }
        if($request->filled('priority')){
            $query->where('priority', $request->query('priority'));
        }
        if (!is_null($request->query('completed'))) {
            $completed = filter_var(
                $request->query('completed'),
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );

            if (!is_null($completed)) {
                $query->where('completed', $completed);
            }
        }
        $limit  = (int) $request->query('limit', 10);
        $offset = (int) $request->query('offset', 0);

        if ($limit <= 0 || $limit > 100) {
            $limit = 10;
        }
        if ($offset < 0) {
            $offset = 0;
        }
        $total = (clone $query)->count();
        $tasks = $query
        ->offset($offset)
        ->limit($limit)
        ->get();
        return [
            'data' => $tasks,
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
        ];
    }
}
