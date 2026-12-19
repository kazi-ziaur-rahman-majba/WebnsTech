# WEBNS Technology

Laravel 11 serves the WEBNS Blade site and admin panel. CashBoi uses Inertia, React and Vite. The review at [CODEBASE_REVIEW.bn.md](CODEBASE_REVIEW.bn.md) records the original findings and a follow-up summary.

## Local setup

Use PHP 8.3 with Composer, PDO for your application database, SQLite, GD, Fileinfo and Mbstring. Use Node 22 or 24 and npm. Work from the repository root.

1. Copy `.env.example` to `.env` for a new checkout. Configure `APP_URL` and an empty local database. Keep the existing application key on established installations.
2. Run `composer install`. For a new installation only, generate the application key with `php artisan key:generate`.
3. Run `php artisan migrate` and `php artisan db:seed`. The default seeder syncs menu defaults and adds missing CashBoi sections. It preserves custom URLs and existing section content.
4. Run `php artisan storage:link` for public client logos, banners and blog images. Configure `RESUME_STORAGE_PATH` on persistent private storage outside the document root. Its default is `storage/app/resumes`. The public link must point only to `storage/app/public`.
5. Run `npm ci` and `npm run build`. For ongoing frontend development use `npm run dev` with the PHP server running.
6. Use `php artisan serve` or point the web server at `public/`. Preserve the existing static-file mappings for `company/` and `admin/` on older installations. Check legacy images in staging. The root entry point and tracked `build/` folder are legacy files. Vite generates its manifest under `public/build/`.
7. Assign **Manage client records** in the staff permissions form to staff who maintain clients. Existing job application management or detail permission allows resume access.

## Verification

```sh
composer validate --no-check-publish
composer check-platform-reqs
php vendor/bin/phpunit
node --test tests/js/cashboi-path.test.js
php vendor/bin/pint --test app routes database tests config bootstrap/app.php
npm run build
```

The PHPUnit configuration selects in-memory SQLite and a separate route and config cache. The test bootstrap checks the resolved connection before database refresh. Never run a database reset against an existing environment. CI additionally builds the route and view caches in a disposable checkout.

## Releasing an existing installation

- Take a restorable database and media backup. Test the career migration on a sanitized staging copy. It adds department slugs and application prefixes as needed, retains historical `post_id` values and converts phone numbers to strings. Zeros already lost in integer storage cannot be reconstructed. The migration leaves these fields in place during rollback to avoid data loss.
- Install the locked dependencies, build the frontend, configure persistent media and run `php artisan migrate --force`. Run `php artisan db:seed --force` with the default seeder and refresh the configuration, route and view caches. Run route caching against the intended database after slug changes. Long-running workers should reload the application.
- Check the active URLs for About, Blog and CashBoi. Changing a public slug does not create historical redirects. The product URL remains the software slug. The optional landing page association controls a parent breadcrumb. Switching the landing page off returns HTTP 404 on the custom product URL.
- Confirm that submitted applications are visible to authorized staff and that a new PDF opens through the application. Verify client logos, blog updates, landing banners, SEO output and the category and tag menus.

## Existing resumes

`php artisan career:copy-resumes` counts eligible and skipped files for database rows referencing `admin/pdf/career/`. It writes no files. After checking the backup and private disk, `php artisan career:copy-resumes --apply` copies each eligible PDF, compares the file digests and updates the row only if the original reference is unchanged. It keeps source files and skips rows already migrated. A nonzero exit indicates skipped rows or an operation that requires review.

Check unmatched files separately. Block direct serving of legacy CV folders at the web server. After confirming access to the private copies, coordinate retention, retirement of old copies and removal from Git tracking with the repository owner. Ignore rules do not remove existing tracked files or earlier commits. Do not use a history rewrite as a deployment step.
