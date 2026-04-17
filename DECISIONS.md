# Architectural decisions (Mini LMS)

## Stack version mapping (assessment doc vs repo)

The SWE02 brief references Laravel 11+, Filament v4, and Livewire v3. This repository targets **Laravel 13**, **Filament 5**, and **Livewire 4** with PHP 8.3. The implementation follows current framework conventions (for example Livewire full-page `#[Layout]`, Filament v5 schema/table APIs). Tests run with **Pest 4** and `php artisan test` on SQLite in-memory.

## Livewire component boundaries

**Full-page Livewire** components: `CourseIndex` (catalog + URL-synced filters), `CourseShow` (read model + lesson list), `LessonPlayer` (layout shell, sidebar, prev/next, progress aggregates), and `StudentDashboard` (embedded in the Breeze dashboard view).

**Nested Livewire** action components (focused UI + mutations): `CourseEnrollment` issues `enroll()` and dispatches `course-enrolled` so `CourseShow` can reload the course aggregate and lesson row states; `LessonMarkComplete` persists completion and dispatches `lesson-progress-updated` so `LessonPlayer` can recompute counts, sidebar checkmarks, and the progress bar without duplicating rules in the shell.

**Blade + Breeze** remain the shell for authenticated pages that are mostly static (for example the dashboard container) while the LMS dashboard body is the `StudentDashboard` Livewire component for query composition and testability.

**Alpine** is used lightly (for example Breeze navigation toggles and dismissing the enrollment reminder banner on the course page). The video UI uses **Plyr** loaded from Vite with a small inline script to instantiate/destroy the player on navigation; this keeps the player behavior client-side without pushing enrollment or progress rules into JavaScript.

Lesson URLs use **scoped** implicit route model binding (`scopeBindings()` on the lesson route) so `{lesson:slug}` always resolves within the `{course:slug}` parent, matching the database unique index on `(course_id, slug)`.

## Enrollment and progress model

Enrollments are stored as rows in `enrollments` with a **unique** `(user_id, course_id)` pair. Lesson completion is tracked in `lesson_progress` with a **unique** `(user_id, lesson_id)` pair and nullable `completed_at` plus integer `watch_time`. **`lessons.duration` and `lesson_progress.watch_time` are stored as integer minutes** (UI labels and dashboard totals assume minutes; marking complete sets `watch_time` to the lesson’s duration).

To support **resuming mid-video**, I would add explicit playback position (for example `last_position_seconds` on `lesson_progress`, updated periodically via a debounced Livewire/AJAX call), separate from `completed_at`. That avoids overloading `watch_time` and keeps completion semantics clean.

## Query performance and indexes

The catalog uses **conditional `withCount`** only where needed historically; the final catalog page uses **stable `withCount` for enrollments and published lessons** so cards never trigger per-row queries. Course detail eager-loads instructor, category, level, lessons, and filtered enrollments for the current user in one query.

Indexes added or relied on in this iteration:

- `courses.is_published` indexed to accelerate the primary student catalog filter.
- Existing foreign keys and uniqueness on enrollments/progress remain the backbone for integrity and join performance.

## Scalability (10,000 concurrent students)

At that scale, reads should move behind **HTTP caching** for anonymous catalog pages, **read replicas** for reporting-style queries, and **queue-backed denormalized counters** (enrollment counts) if hot spots appear. Writes for progress should be **idempotent** (already leaning on `updateOrCreate`) and potentially batched. Media should be **CDN-backed** objects, not served through PHP.

## What I would refactor with more time

Extract a small **application service** (or action classes) for `EnrollStudentInCourse` and `RecordLessonCompletion` to keep Livewire components thinner and make domain rules reusable from future API endpoints or jobs. Add **Filament feature tests** for each resource CRUD path and relation-manager reordering using Filament’s testing utilities rather than only smoke tests.

## Deprioritized / partial scope

Filament **form submission** is exercised indirectly (Eloquent writes mirror what the admin UI persists) plus **HTTP smoke tests** for list/create/edit routes under an admin user (`tests/Feature/Admin/FilamentCoursesTest.php`). Full Livewire-driven Filament form tests for every field and action would be the next increment if assessors require UI-level proof only.

Relation manager **drag reorder** is enabled on the lessons table (`reorderable('order')`); automated tests assert the underlying **order column behavior** and uniqueness of `(course_id, slug)` after the supporting migration.