# TaskFlow – Task Management System (Laravel)

ប្រព័ន្ធគ្រប់គ្រងការងារ (Laravel + Blade + Bootstrap 5 + jQuery). Covers the 7 modules:

| # | Module | Where |
|---|--------|-------|
| 1 | Dashboard (stats, charts, team productivity, live refresh every 30 s) | `DashboardController`, `dashboard.blade.php` |
| 2 | Task assignment & management (create/edit/delete, priority, dates, category, department, attachments, **+ New person**) | `TaskController`, `TaskPolicy`, `tasks/form.blade.php` |
| 3 | Progress tracking (To do / In progress / Pending review / Completed, % slider, notes, approve / send back, history) | `ProgressController`, `tasks/board`, `tasks/show` |
| 4 | Collaboration (comments, @mentions, attachments, activity log) | `CommentController`, `TaskAttachmentController` |
| 5 | Deadlines & notifications (calendar, daily schedule, in-app + email reminders) | `DeadlineController`, `NotificationController`, `tasks:remind` command |
| 6 | Performance & reports (daily/weekly/monthly, charts, Excel CSV and PDF export) | `ReportController` |
| 7 | Roles & security (Admin/Manager/Employee, login, users, departments, audit log, backup, validation) | `RoleMiddleware`, `UserController`, `AuditController`, `BackupController` |

## Install

This package contains only the application files. It is meant to be copied over a fresh Laravel 11/12 project.

Quick way (needs PHP 8.2+, Composer, and internet):

```bash
./install.sh taskflow
cd taskflow
php artisan migrate --seed
php artisan serve
```

Manual way: `composer create-project laravel/laravel taskflow`, copy the folders `app bootstrap database resources routes` into it (overwrite when asked), then:

```bash
composer require mpdf/mpdf
php artisan storage:link
php artisan migrate --seed
```

Laravel's default `.env` uses SQLite, so it runs immediately. For MySQL (e.g. Hostinger) set `DB_CONNECTION=mysql` and the `DB_*` values before migrating.

## Demo accounts (password: `password`)

- admin@example.com – Admin (everything, plus users, audit log, backup)
- manager@example.com – Manager (create/assign/edit/delete/approve tasks, reports)
- srey@example.com, vibol@example.com, malis@example.com – Employees (own tasks only)

Delete the demo hint in `resources/views/auth/login.blade.php` and change these passwords before going live.

## Roles

- **Admin**: everything, including users, departments, audit log and backup.
- **Manager**: tasks (create, assign, edit, delete, approve), reports, "+ New person".
- **Employee**: sees only tasks assigned to them (or unassigned tasks of their department); can update progress, comment and upload files; cannot mark a task completed (submits it for approval instead).

Authorization is enforced on the server in `TaskPolicy` and the `role:` middleware, not only by hiding buttons.

## Reminders by email / in-app

Reminders run through `php artisan tasks:remind` (scheduled daily at 07:30 in `routes/console.php`). Add the scheduler cron entry on the server:

```
* * * * * cd /path/to/taskflow && php artisan schedule:run >> /dev/null 2>&1
```

Set `MAIL_*` in `.env` to send real emails. With the default `MAIL_MAILER=log`, emails are written to `storage/logs`.

## Notes

- **PDF export** uses mPDF. For Khmer text in the PDF, register a Khmer font in mPDF (for example Khmer OS or Noto Sans Khmer through `fontDir` / `fontdata`) and set `default_font`.
- **Excel export** is a UTF-8 CSV that opens in Excel. For real `.xlsx`, install `maatwebsite/excel` and replace `ReportController::csv`.
- **Backup** downloads a JSON export of the main tables. For production, use `mysqldump` or `spatie/laravel-backup` on a schedule.
- Deleted tasks are soft-deleted (the `deleted_at` column), so they can be restored from the database.
- Front-end libraries (Bootstrap, jQuery, Chart.js, FullCalendar) load from CDNs. The layout is plain Bootstrap 5, so it can be moved onto your Metronic theme by changing `resources/views/layouts/app.blade.php`.
- This code was written without being run against a live Laravel install, so expect to fix small things on first run (`php artisan test` is not included).
# task_management_flow
