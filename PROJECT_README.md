# Freelance Project Manager System

A comprehensive Laravel application for freelancers to manage clients, projects, tasks, and invoices.

## 📋 Features

### 1. Authentication
- User Registration
- User Login
- User Logout

### 2. Client Management
- Create, Read, Update, Delete (CRUD) clients
- Fields: name, email, phone, company, address

### 3. Project Management
- CRUD operations for projects
- Fields: client_id, name, description, start_date, deadline, status, budget
- Status: planning, progress, completed, cancelled

### 4. Task Management
- CRUD operations for tasks within projects
- Fields: project_id, title, description, status, priority, deadline
- Status: todo, doing, done
- Priority: low, medium, high

### 5. Invoice System
- CRUD operations for invoices
- Fields: project_id, invoice_number, amount, status, due_date
- Status: unpaid, paid, overdue
- Auto-generate invoice numbers

### 6. Dashboard
- Total clients count
- Total projects count
- Total invoices count
- Total revenue (paid invoices)
- Tasks completed
- Tasks pending

---

## 🗄️ Database Structure

### Tables

#### 1. users
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| name | VARCHAR(255) | User name |
| email | VARCHAR(255) | Unique email |
| password | VARCHAR(255) | Hashed password |
| remember_token | VARCHAR(100) | For remember me |
| timestamps | TIMESTAMP | created_at, updated_at |

#### 2. clients
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| user_id | BIGINT | Foreign key to users |
| name | VARCHAR(255) | Client name |
| email | VARCHAR(255) | Unique email |
| phone | VARCHAR(20) | Phone number |
| company | VARCHAR(255) | Company name |
| address | TEXT | Full address |
| timestamps | TIMESTAMP | created_at, updated_at |

#### 3. projects
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| client_id | BIGINT | Foreign key to clients |
| name | VARCHAR(255) | Project name |
| description | TEXT | Project description |
| start_date | DATE | Project start date |
| deadline | DATE | Project deadline |
| status | ENUM | planning/progress/completed/cancelled |
| budget | DECIMAL(15,2) | Project budget |
| timestamps | TIMESTAMP | created_at, updated_at |

#### 4. tasks
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| project_id | BIGINT | Foreign key to projects |
| title | VARCHAR(255) | Task title |
| description | TEXT | Task description |
| status | ENUM | todo/doing/done |
| priority | ENUM | low/medium/high |
| deadline | DATE | Task deadline |
| timestamps | TIMESTAMP | created_at, updated_at |

#### 5. invoices
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| project_id | BIGINT | Foreign key to projects |
| invoice_number | VARCHAR(255) | Unique invoice number |
| amount | DECIMAL(15,2) | Invoice amount |
| status | ENUM | unpaid/paid/overdue |
| due_date | DATE | Invoice due date |
| timestamps | TIMESTAMP | created_at, updated_at |

---

## 🔗 Database Relationships

```
User (1) ────── (N) Client
                        │
                        └───── (N) Project
                                       │
                                       ├───── (N) Task
                                       │
                                       └───── (1) Invoice
```

### Relationship Details:
- **User → Client**: One-to-Many (User hasMany Clients)
- **Client → Project**: One-to-Many (Client hasMany Projects)
- **Project → Task**: One-to-Many (Project hasMany Tasks)
- **Project → Invoice**: One-to-One (Project hasOne Invoice)

---

## 📁 Project Structure

```
belajar-laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── ClientController.php
│   │       ├── ProjectController.php
│   │       ├── TaskController.php
│   │       ├── InvoiceController.php
│   │       ├── DashboardController.php
│   │       └── Api/
│   │           ├── AuthController.php
│   │           ├── ClientController.php
│   │           ├── ProjectController.php
│   │           ├── TaskController.php
│   │           ├── InvoiceController.php
│   │           └── DashboardController.php
│   └── Models/
│       ├── User.php
│       ├── Client.php
│       ├── Project.php
│       ├── Task.php
│       └── Invoice.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_clients_table.php
│       ├── 2024_01_01_000002_create_projects_table.php
│       ├── 2024_01_01_000003_create_tasks_table.php
│       └── 2024_01_01_000004_create_invoices_table.php
├── routes/
│   ├── web.php
│   └── api.php
└── resources/
    └── views/
        ├── layouts/app.blade.php
        ├── auth/
        │   ├── login.blade.php
        │   └── register.blade.php
        ├── dashboard/
        │   └── index.blade.php
        ├── clients/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   ├── edit.blade.php
        │   └── show.blade.php
        ├── projects/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   ├── edit.blade.php
        │   └── show.blade.php
        ├── tasks/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   ├── edit.blade.php
        │   └── show.blade.php
        └── invoices/
            ├── index.blade.php
            ├── create.blade.php
            ├── edit.blade.php
            └── show.blade.php
```

---

## 🚀 How to Run

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=freelance_manager
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Start Server
```bash
php artisan serve
```

### 6. Install API Authentication (Optional)
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

---

## 🌐 Routes

### Web Routes (Frontend)

| Method | URI | Controller | Action |
|--------|-----|------------|--------|
| GET | / | DashboardController | index |
| GET | /login | AuthController | showLogin |
| POST | /login | AuthController | login |
| GET | /register | AuthController | showRegister |
| POST | /register | AuthController | register |
| POST | /logout | AuthController | logout |
| GET | /dashboard | DashboardController | index |
| GET | /clients | ClientController | index |
| POST | /clients | ClientController | store |
| GET | /clients/create | ClientController | create |
| GET | /clients/{client} | ClientController | show |
| GET | /clients/{client}/edit | ClientController | edit |
| PUT | /clients/{client} | ClientController | update |
| DELETE | /clients/{client} | ClientController | destroy |
| GET | /projects | ProjectController | index |
| POST | /projects | ProjectController | store |
| GET | /projects/create | ProjectController | create |
| GET | /projects/{project} | ProjectController | show |
| GET | /projects/{project}/edit | ProjectController | edit |
| PUT | /projects/{project} | ProjectController | update |
| DELETE | /projects/{project} | ProjectController | destroy |
| GET | /tasks | TaskController | index |
| POST | /tasks | TaskController | store |
| GET | /tasks/create | TaskController | create |
| GET | /tasks/{task} | TaskController | show |
| GET | /tasks/{task}/edit | TaskController | edit |
| PUT | /tasks/{task} | TaskController | update |
| DELETE | /tasks/{task} | TaskController | destroy |
| GET | /invoices | InvoiceController | index |
| POST | /invoices | InvoiceController | store |
| GET | /invoices/create | InvoiceController | create |
| GET | /invoices/{invoice} | InvoiceController | show |
| GET | /invoices/{invoice}/edit | InvoiceController | edit |
| PUT | /invoices/{invoice} | InvoiceController | update |
| DELETE | /invoices/{invoice} | InvoiceController | destroy |
| PATCH | /invoices/{invoice}/mark-paid | InvoiceController | markAsPaid |

### API Routes

| Method | URI | Controller | Action |
|--------|-----|------------|--------|
| POST | /api/auth/login | AuthController | login |
| POST | /api/auth/register | AuthController | register |
| POST | /api/auth/logout | AuthController | logout |
| GET | /api/auth/user | AuthController | user |
| GET | /api/dashboard/statistics | DashboardController | statistics |
| GET | /api/dashboard/monthly-revenue | DashboardController | monthlyRevenue |
| GET | /api/dashboard/project-status | DashboardController | projectStatusDistribution |
| GET | /api/clients | ClientController | index |
| POST | /api/clients | ClientController | store |
| GET | /api/clients/{client} | ClientController | show |
| PUT | /api/clients/{client} | ClientController | update |
| DELETE | /api/clients/{client} | ClientController | destroy |
| GET | /api/projects | ProjectController | index |
| POST | /api/projects | ProjectController | store |
| GET | /api/projects/{project} | ProjectController | show |
| PUT | /api/projects/{project} | ProjectController | update |
| DELETE | /api/projects/{project} | ProjectController | destroy |
| GET | /api/projects/client/{client} | ProjectController | byClient |
| GET | /api/tasks | TaskController | index |
| POST | /api/tasks | TaskController | store |
| GET | /api/tasks/{task} | TaskController | show |
| PUT | /api/tasks/{task} | TaskController | update |
| DELETE | /api/tasks/{task} | TaskController | destroy |
| PATCH | /api/tasks/{task}/status | TaskController | updateStatus |
| GET | /api/invoices | InvoiceController | index |
| POST | /api/invoices | InvoiceController | store |
| GET | /api/invoices/{invoice} | InvoiceController | show |
| PUT | /api/invoices/{invoice} | InvoiceController | update |
| DELETE | /api/invoices/{invoice} | InvoiceController | destroy |
| PATCH | /api/invoices/{invoice}/mark-paid | InvoiceController | markAsPaid |

---

## 💻 Eloquent Query Examples

### 1. Get All Clients for Current User
```php
$clients = Client::where('user_id', auth()->id())->get();
```

### 2. Get Projects with Client Relationship
```php
$projects = Project::with('client')->get();
```

### 3. Get Tasks with Project and Client
```php
$tasks = Task::with('project.client')->get();
```

### 4. Get Invoice with Project and Client
```php
$invoice = Invoice::with('project.client')->find($id);
```

### 5. Get Dashboard Statistics
```php
$stats = [
    'total_clients' => Client::where('user_id', auth()->id())->count(),
    'total_projects' => Project::whereHas('client', function ($q) {
        $q->where('user_id', auth()->id());
    })->count(),
    'total_revenue' => Invoice::whereHas('project.client', function ($q) {
        $q->where('user_id', auth()->id());
    })->where('status', 'paid')->sum('amount'),
];
```

### 6. Get Projects by Status
```php
$planningProjects = Project::where('status', 'planning')->get();
$completedProjects = Project::where('status', 'completed')->get();
```

### 7. Get Tasks by Priority
```php
$highPriorityTasks = Task::where('priority', 'high')
    ->where('status', '!=', 'done')
    ->get();
```

### 8. Get Overdue Invoices
```php
$overdueInvoices = Invoice::where('status', 'unpaid')
    ->where('due_date', '<', now()->toDateString())
    ->get();
```

### 9. Get Monthly Revenue
```php
$monthlyRevenue = Invoice::where('status', 'paid')
    ->whereYear('created_at', date('Y'))
    ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
    ->groupBy('month')
    ->get();
```

### 10. Get Projects with Task Count
```php
$projects = Project::withCount('tasks')
    ->with('client')
    ->get();
```

---

## 🔄 System Flow

### Client → Project → Task → Invoice → Dashboard

#### Step 1: Create Client
1. User creates a new client with name, email, phone, company, address
2. Client is associated with the logged-in user (user_id)

#### Step 2: Create Project
1. User creates a project for a client
2. Project has status: planning (default)
3. Project can have deadline and budget

#### Step 3: Create Tasks
1. User creates tasks for a project
2. Tasks have status: todo (default)
3. Tasks can have priority and deadline

#### Step 4: Create Invoice
1. User creates an invoice for a project
2. Invoice number is auto-generated
3. Status: unpaid (default)

#### Step 5: View Dashboard
1. Dashboard shows all statistics
2. Total clients, projects, invoices
3. Total revenue from paid invoices
4. Tasks completed vs pending

---

## 🔐 API Response Examples

### Success Response
```json
{
    "success": true,
    "message": "Client created successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "+1234567890",
        "company": "ABC Corp",
        "address": "123 Main St",
        "user_id": 1,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### Error Response
```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "email": [
            "The email has already been taken."
        ]
    }
}
```

### Dashboard Statistics Response
```json
{
    "success": true,
    "data": {
        "total_clients": 10,
        "total_projects": 25,
        "total_invoices": 15,
        "total_revenue": 50000.00,
        "tasks_completed": 45,
        "tasks_pending": 20
    }
}
```

---

## ✅ Best Practices Implemented

1. **Controller Separation**: Web and API controllers are separate
2. **Model Relationships**: Proper Eloquent relationships defined
3. **Request Validation**: All inputs are validated
4. **Authorization**: Users can only access their own data
5. **Scopes**: Query scopes for common filters
6. **Constants**: Status constants in models
7. **Accessors/Mutators**: For data formatting
8. **Soft Deletes**: Ready for future implementation
9. **API Resources**: Ready for API transformation
10. **Blade Templates**: Clean and reusable views with Tailwind CSS

---

## 📝 License

MIT License

