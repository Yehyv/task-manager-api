<?php

namespace App\Services;
use App\Models\Category;

class CategoryService {
    public function index(int $limit = 10) {
        return Category::paginate($limit);
    }
    public function findById(int $id){
        return Category::findOrFail($id);
    }
}
