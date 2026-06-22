# 🎓 SIMS — School Information Management System
**Saraswati Secondary School, Damak-9, Jhapa**

---

## Overview

SIMS is a Laravel-based web portal for teachers and students. Teachers can upload homework and manage student results; students can view homework and download printable grade sheets.

### Streams & Classes
| Stream | Classes |
|--------|---------|
| General | Nursery, KG, 1–12 |
| Technical | 9–12 |

---

## File Structure

```
app/
├── Helpers/
│   └── StudentData.php          ← All student lists + subject maps
├── Http/Controllers/
│   ├── SimsController.php       ← Portal entry point
│   ├── TeacherController.php    ← Homework & result CRUD
│   └── StudentController.php    ← Student views

resources/views/
├── sims/
│   └── dashboard.blade.php      ← Portal home (CONSTANT – do not edit)
├── teacher/
│   ├── dashboard.blade.php      ← Teacher home with stats
│   ├── homework/
│   │   └── index.blade.php      ← Upload + list + delete homework
│   └── result/
│       └── index.blade.php      ← Enter/edit results per student
└── student/
    ├── select.blade.php         ← Student identity selection
    ├── dashboard.blade.php      ← Student home
    ├── homework.blade.php       ← View homework (CONSTANT – do not edit)
    └── result/
        ├── index.blade.php      ← Result list with GPA cards
        └── marksheet.blade.php  ← Printable grade sheet (CONSTANT – do not edit)

routes/
└── web.php                      ← All routes
```

---

## Setup

### 1. Install Laravel (if not done)
```bash
composer create-project laravel/laravel sims
```

### 2. Copy files
Copy all files from this package into your Laravel project, preserving the directory structure.

### 3. Register the Helper
In `config/app.php` (or use auto-discovery), or simply use the full namespace `\App\Helpers\StudentData` in Blade files.

Alternatively, add to `composer.json` autoload:
```json
"autoload": {
    "classmap": ["app/Helpers"]
}
```
Then run `composer dump-autoload`.

### 4. Storage
The app stores homework and results as JSON in Laravel's storage:
- `storage/app/homework.json`
- `storage/app/results.json`

File uploads go to `storage/app/public/homework/`. Run:
```bash
php artisan storage:link
```

### 5. Run
```bash
php artisan serve
```
Visit: `http://localhost:8000/sims`

---

## Routes Summary

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/sims` | `sims.dashboard` | Portal home |
| GET | `/sims/{role}` | `sims.role` | Role redirect |
| GET | `/teacher/dashboard` | `teacher.dashboard` | Teacher home |
| GET | `/teacher/homework` | `teacher.homework.index` | Homework list |
| POST | `/teacher/homework/upload` | `teacher.homework.upload` | Upload homework |
| DELETE | `/teacher/homework/{id}` | `teacher.homework.delete` | Delete homework |
| GET | `/teacher/result` | `teacher.result.index` | Result entry |
| POST | `/teacher/result/upload` | `teacher.result.upload` | Save result |
| GET | `/student/select` | `student.select` | Student login |
| POST | `/student/select` | `student.select.post` | Set session |
| GET | `/student/dashboard` | `student.dashboard` | Student home |
| GET | `/student/homework` | `student.homework` | View homework |
| GET | `/student/result` | `student.result` | Result list |
| GET | `/student/result/marksheet` | `student.result.marksheet` | Printable sheet |

---

## Adding Students

Edit `app/Helpers/StudentData.php`:
- `class9General()`, `class10General()`, `class11General()`, `class12General()` — add/remove names from the arrays.
- For lower classes (Nursery–8), populate the empty arrays in `all()`.

## Adding Subjects

Edit the `subjects()` method in `StudentData.php` and the `match` blocks inside `generalSubjects()`.

---

## Grade Point Scale (NEB)

| Grade Point | Letter Grade |
|-------------|--------------|
| 3.6 – 4.0   | A+ |
| 3.2 – 3.59  | A  |
| 2.8 – 3.19  | B+ |
| 2.4 – 2.79  | B  |
| 2.0 – 2.39  | C+ |
| 1.6 – 1.99  | C  |
| 1.2 – 1.59  | D+ |
| 0.8 – 1.19  | D  |
| < 0.8       | NG |

---

## Constant Files (Do Not Modify)
- `resources/views/sims/dashboard.blade.php`
- `resources/views/student/result/marksheet.blade.php`
- `resources/views/student/homework.blade.php`
