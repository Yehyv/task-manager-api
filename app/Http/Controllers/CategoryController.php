<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use App\Services\CategoryService;
class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ){}

    public function index(Request $request){
        $limit = (int) $request->query('limit', 10);
        if($limit <= 0 || $limit > 100) $limit = 10;

        $categories = $this->categoryService->index($limit);
        return new CategoryCollection($categories);
    }
    public function show(int $id){
        $categories = $this->categoryService->findById($id);
        return new CategoryResource($categories);
    }
}
