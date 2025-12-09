# Task Manager REST API (Laravel)

This project is a REST API for managing tasks and categories.  
The API supports full CRUD operations for tasks and read-only access for categories.

---

## Setup Instructions

### 1. Clone the repository

```bash
git clone <REPO_URL>
cd task-manager
```

### 2. Install dependencies

```bash
composer install
```

### 3. Create environment file

```bash
cp .env.example .env
```

### 4. Configure your database in .env

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task-manager_db
DB_USERNAME=root
DB_PASSWORD=root
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Run migrations + seed categories

```bash
php artisan migrate:fresh --seed
```

### 7. Run the API server

```bash
php artisan serve
```

### API BASE URL -:
http://127.0.0.1:8000/api


### Authorization Headers

```
Authorization: Bearer task-manager-key
Accept: application/json
Content-Type: application/json
```


## API Endpoint

 ### Category (Read Only)
    - GET /api/categories
    ### list all categories with pagination
    - Example:
        GET /api/categories?limit=10&page=1
        Authorization: Bearer task-manager-key


    - GET /api/categories/{id}
    ### get single category
    - Example:
        GET /api/categories/1
        Authorization: Bearer task-manager-key


 ### Tasks (CRUD)
    - GET /api/tasks
    list all tasks with filtering and pagination
        supports: 
            - limit
            - offset
            - category_id
            - priority -> low/medium/high
            - completed -> true/false/1/0/yes/no
    - Example:
        GET /api/tasks?limit=10&offset=0&priority=high&completed=true
        Authorization: Bearer task-manager-key
    
    - GET /api/tasks/{id}
    get single task
    - Example:
        GET /api/tasks/1

    - POST /api/tasks
    Example :
        {
        "title": "Complete proposal",
        "description": "Write the Q4 proposal",
        "priority": "high",
        "category_id": 1,
        "due_date": "2025-08-30"
        }

    - PATCH /api/tasks/{id}
    Example:
        {
        "completed": true
        }
    
    - DELETE /api/tasks/{id}
    Result:
        {
        "message": "Task with id 7 deleted successfully"
        }

## Database Design Decisions
 - Categories are read-only and seeded.

 - Tasks belong to categories (category_id foreign key).

 - priority stored as enum (low, medium, high).

 - completed stored as boolean with default false.

 - Auto-generate image_url using category image_seed_offset.

 - Categories → Laravel pagination.

 - Tasks → custom limit/offset pagination.

## Assumptions
 - API Key static, no real authentication system.

 - All tasks are global (no users).

 - Categories not editable via API.

 - Placeholder images via Picsum.

## Testing with cURL
 - Create Task
    curl -X POST "http://127.0.0.1:8000/api/tasks" \
    -H "Authorization: Bearer task-manager-key" \
    -H "Content-Type: application/json" \
    -d '{"title":"Test","priority":"medium","category_id":1}'

 - List Tasks
    curl -X GET "http://127.0.0.1:8000/api/tasks?limit=10&offset=0" \
    -H "Authorization: Bearer task-manager-key"

 - Delete Task
    curl -X DELETE "http://127.0.0.1:8000/api/tasks/1" \
    -H "Authorization: Bearer task-manager-key"

---

## Postman Collection
 - Path:
    /task-manager/postman

## Requirements Completed

- Migrations ✔️  
- Seeders ✔️  
- Models + Relationships ✔️  
- CRUD for Tasks ✔️  
- Read-only Categories ✔️  
- Validation (Form Requests) ✔️  
- API Resources (Transformers) ✔️  
- Image Auto-Generation ✔️  
- Filtering (category_id, priority, completed) ✔️  
- Custom Pagination (limit + offset) ✔️  
- Sorting (created_at desc) ✔️  
- API Key Authentication ✔️  
- Custom Error Handling ✔️  



    
    

 









