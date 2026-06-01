# Student Management System Architecture

## Domain Model

- `Course` owns reusable `Module` records.
- `CourseSet` is the cohort/batch instance of one course, displayed as `{course.code} {course_set.code}`.
- `Student` is independent and uniquely identified by `service_number`.
- `Enrollment` is a full lifecycle entity joining a student to a course set.
- `Result` stores one normalized result summary per student and course set.
- `ResultItem` stores one module score per result and references the reusable course module.

## Filament-First Operations

- Student upload uses `StudentImporter` and `StudentImportService`.
- Result upload uses `ResultImporter`, `ResultImportService`, and `ResultCalculationService`.
- Excel/CSV workbook uploads use queued Laravel Excel imports:
  - `StudentWorkbookImport`
  - `ResultWorkbookImport`
- Exports are queued through Filament export actions:
  - `StudentExporter`
  - `EnrollmentExporter`
  - `ResultExporter`
  - `TranscriptExporter`

## Service Layer

- `EnrollmentService` handles idempotent enrollment creation.
- `StudentImportService` normalizes students and enrolls them into selected course sets.
- `ResultImportService` validates enrollment, creates result summaries, and writes module score items.
- `ResultCalculationService` centralizes grading.
- `TranscriptService` builds transcript payloads for reporting.

## Import Templates

- `storage/app/templates/student_import_template.csv`
- `storage/app/templates/result_import_template.csv`

## Dashboard

The admin dashboard includes:

- Total students
- Course sets
- Active enrollments
- Pass rate
- Recent uploads
- Grade distribution
