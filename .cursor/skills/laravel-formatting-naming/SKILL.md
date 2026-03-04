---
name: laravel-formatting-naming
description: Apply PSR-12 formatting and Laravel naming conventions to PHP/Laravel code. Use at the end of tasks to check and fix formatting and naming for all changed files, or when the user asks about code style, Pint, naming, or PSR-12.
---

# Laravel Formatting & Naming

Apply this skill when completing tasks: **check formatting and naming conventions for all changed files** and fix them using the project tooling below. Use it whenever code style or naming is in scope.

## When to Run

- **End of every task** that touches PHP/Blade files: run the checks in "End-of-task checklist" for all changed files.
- When the user asks to fix style, run Pint, or align with naming conventions.
- When creating new classes, routes, migrations, or tests — follow the naming tables so new code is consistent.

## Formatting (PSR-12 + project)

- **Imports:** Use `use` at the top; never use fully qualified class names in the body (`\App\Models\User`, `Illuminate\Support\Facades\Route`, etc.).
- **Quotes:** Single quotes unless string interpolation is needed.
- **Visibility:** Always declare `public`, `private`, or `protected` on methods and properties.
- **Blank lines:** After namespace; after class property block; between methods.
- **Trailing commas:** Avoid in method parameters; allowed in arrays and multiline declarations.

## Naming (summary)

| Element          | Convention           | Example                    |
| ---------------- | -------------------- | -------------------------- |
| Classes          | PascalCase           | `UserController`, `AuthService` |
| Methods          | camelCase            | `handleRequest()`, `createUser()` |
| Variables        | camelCase            | `$userId`, `$authToken`    |
| Constants        | UPPER_SNAKE_CASE     | `MAX_ATTEMPTS`             |
| Migration names  | snake_case + action  | `create_users_table`       |

## Laravel naming (detailed)

| What                    | How                            | Good                          | Bad                                    |
| ----------------------- | ------------------------------ | ----------------------------- | -------------------------------------- |
| Controller              | singular                       | ArticleController             | ArticlesController                     |
| Route                   | plural                         | articles/1                    | article/1                             |
| Route name              | kebab-case, dot notation       | users.show-active             | users.show_active, show_active_users   |
| Model                   | singular                       | User                          | Users                                  |
| hasOne / belongsTo      | singular                       | articleComment                | articleComments, article_comment       |
| Other relationships     | plural                         | articleComments               | articleComment, article_comments       |
| Table                   | plural                         | article_comments              | article_comment, articleComments       |
| Pivot table             | singular model names, alpha    | article_user                  | user_article, articles_users           |
| Table column            | snake_case, no model name      | meta_title                    | MetaTitle; article_meta_title         |
| Model property          | snake_case                     | $model->created_at            | $model->createdAt                      |
| Foreign key             | singular model + _id           | article_id                    | ArticleId, id_article, articles_id     |
| Primary key             | -                              | id                            | custom_id                              |
| Migration               | -                              | 2017_01_01_000000_create_articles_table | 2017_01_01_000000_articles |
| Method                  | camelCase                      | getAll                        | get_all                                |
| Resource controller     | standard names                 | store                         | saveArticle                            |
| Test method             | camelCase                      | testGuestCannotSeeArticle     | test_guest_cannot_see_article          |
| Variable                | camelCase                      | $articlesWithAuthor           | $articles_with_author                  |
| Collection variable     | descriptive, plural            | $activeUsers = User::active()->get() | $active, $data                |
| Object variable         | descriptive, singular          | $activeUser = User::active()->first() | $users, $obj                 |
| Config/lang index       | snake_case                     | articles_enabled              | ArticlesEnabled; articles-enabled      |
| View                    | kebab-case                     | show-filtered.blade.php       | showFiltered.blade.php, show_filtered  |
| Config file             | snake_case                     | google_calendar.php           | googleCalendar.php, google-calendar.php |
| Contract (interface)    | adjective or noun              | AuthenticationInterface       | Authenticatable, IAuthentication       |
| Trait                   | adjective                      | Notifiable                    | NotificationTrait                      |
| Enum                    | singular                       | UserType                      | UserTypes, UserTypeEnum                |
| FormRequest             | singular                       | UpdateUserRequest             | UpdateUserFormRequest, UserRequest     |
| Seeder                  | singular                       | UserSeeder                    | UsersSeeder                            |

## Tooling (run in Docker)

All commands run inside the API container:

```bash
# Format only changed files (use at end of task)
docker compose exec api ./vendor/bin/pint --dirty

# Static analysis (optional but recommended after changes)
docker compose exec api ./vendor/bin/phpstan analyse
```

- **Pint:** Fixes formatting to match project style (PSR-12 + Laravel). Run `pint --dirty` so only changed files are touched.
- **PHPStan/Larastan:** Catches type and convention issues; fix any new issues before considering the task done.

## End-of-task checklist

For every task that changes PHP or Blade files:

1. **Run Pint** on changed files: `docker compose exec api ./vendor/bin/pint --dirty`.
2. **Run PHPStan** (if the project uses it): `docker compose exec api ./vendor/bin/phpstan analyse` and fix reported issues.
3. **Review naming** of any new or renamed symbols (classes, methods, routes, tables, variables) against the tables above and adjust if they don’t match.

Only consider the task complete after formatting and naming have been checked (and fixed) for all changed files.
