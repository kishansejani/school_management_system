# JuniChat – Database ER Diagram & Table Relationships

Database: **MySQL 8** (`school_management_system`)

## Core ER Diagram (Mermaid)

```mermaid
erDiagram
    schools ||--o{ academic_years : has
    schools ||--o{ users : has
    schools ||--o{ school_settings : has
    schools ||--o{ standards : has
    standards ||--o{ divisions : has
    divisions ||--o{ students : contains
    users ||--o| teachers : profile
    users ||--o| parents : profile
    users ||--o| students : profile
    parents }o--o{ students : "parent_student"

    standards ||--o{ subjects : has
    divisions ||--o{ class_assignments : has
    teachers ||--o{ class_assignments : assigned
    subjects ||--o{ class_assignments : teaches

    students ||--o{ student_attendance : records
    students ||--o{ leave_applications : submits
    leave_applications ||--o{ leave_approvals : tracks

    students ||--o{ fee_installments : owes
    fee_categories ||--o{ fee_structures : defines
    fee_structures ||--o{ fee_installments : schedules
    students ||--o{ payments : makes
    payments ||--o{ transactions : logs
    payments ||--o{ accounting_entries : posts

    examinations ||--o{ examination_subjects : includes
    examinations ||--o{ marks : records
    examinations ||--o{ results : publishes

    students ||--o{ student_qr_codes : has
    student_qr_codes ||--o{ qr_scan_logs : logs

    schools ||--o{ circulars : publishes
    circulars ||--o{ circular_targets : targets
    circulars ||--o{ acknowledgements : tracks

    schools ||--o{ admission_applications : receives
    admission_applications ||--o{ admission_documents : attaches

    students ||--o{ certificates : receives
    certificate_templates ||--o{ certificates : formats
    certificates ||--o{ certificate_verifications : verifies

    chart_of_accounts ||--o{ journal_entries : debits_credits
    chart_of_accounts ||--o{ accounting_entries : classifies
```

## Complete Table List (58 Normalized Tables)

### Phase 1 & 2: Core Multi-School, Auth & Settings
1. `schools` – Tenant schools (`id`, `name`, `code`, `slug`, `email`, `phone`, `address`, `logo_path`, `is_active`, `subscription_plan`, `subscription_expires_at`, `opening_time`, `late_grace_minutes`)
2. `academic_years` – Per-school academic years (`school_id`, `name`, `start_date`, `end_date`, `is_current`)
3. `system_settings` – Platform-wide settings & default color theme (`key`, `value`, `group`)
4. `school_settings` – Per-school settings & dynamic color codes (`school_id`, `key`, `value`, `group`)
5. `roles` – `super_admin`, `school_admin`, `principal`, `teacher`, `parent`, `student`
6. `permissions` – Granular module permissions
7. `role_permission` – Role-to-permission pivot
8. `users` – Central auth table (`school_id` nullable for super_admin, `role_id`, `name`, `email`, `phone`, `password`, `avatar_path`, `is_active`, `fcm_token`)
9. `personal_access_tokens` – Laravel Sanctum tokens
10. `audit_logs` – Security & activity audit trail (`school_id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`)

### Phase 2 & 3: Academics & People
11. `standards` – Nursery, Jr. KG, Sr. KG, Std 1–12 (`school_id`, `name`, `code`, `sort_order`)
12. `divisions` – A, B, C per standard (`school_id`, `standard_id`, `name`, `capacity`, `class_teacher_id`)
13. `subjects` – Subjects per school/standard (`school_id`, `standard_id`, `name`, `code`, `type`)
14. `teachers` – Teacher profiles (`school_id`, `user_id`, `employee_id`, `qualification`, `joining_date`, `salary_base`)
15. `staff` – Non-teaching staff (`school_id`, `user_id`, `employee_id`, `designation`, `department`)
16. `parents` – Parent profiles (`school_id`, `user_id`, `occupation`, `emergency_contact`, `address`)
17. `students` – Student profiles (`school_id`, `user_id`, `academic_year_id`, `standard_id`, `division_id`, `admission_number`, `roll_number`, `first_name`, `last_name`, `dob`, `gender`, `blood_group`, `photo_path`, `status`)
18. `parent_student` – Many-to-many link (`parent_id`, `student_id`, `relationship`, `is_primary`)
19. `class_assignments` – Subject-teacher-division mapping (`school_id`, `academic_year_id`, `division_id`, `subject_id`, `teacher_id`)

### Phase 4: QR Student ID
20. `student_qr_codes` – Signed unique QR tokens (`school_id`, `student_id`, `token`, `is_active`, `issued_at`, `revoked_at`)
21. `qr_scan_logs` – Entry/exit scan history (`school_id`, `student_id`, `qr_code_id`, `scanned_by`, `scan_type`, `scanned_at`, `device_info`)

### Phase 5 & 6: Attendance, Leave & Calendar
22. `student_attendance` – Daily attendance (`school_id`, `academic_year_id`, `student_id`, `standard_id`, `division_id`, `date`, `status`, `arrival_time`, `is_late`, `marked_by`, `remarks`)
23. `teacher_attendance` – Staff daily attendance (`school_id`, `teacher_id`, `date`, `status`, `check_in`, `check_out`)
24. `leave_applications` – Student/staff leave requests (`school_id`, `student_id`, `teacher_id`, `applicant_user_id`, `leave_type`, `start_date`, `end_date`, `reason`, `document_path`, `status`)
25. `leave_approvals` – Approval & escalation history (`leave_application_id`, `reviewer_id`, `action`, `remarks`, `acted_at`)
26. `holidays` – Public/national/state/school holidays (`school_id`, `title`, `type`, `start_date`, `end_date`, `description`, `is_published`)
27. `calendar_events` – Exams, PTMs, sports, annual functions (`school_id`, `title`, `event_type`, `start_datetime`, `end_datetime`, `is_published`)

### Phase 7: Parent Acknowledgement & Circulars
28. `circulars` – Notices & circulars (`school_id`, `created_by`, `title`, `category`, `body`, `attachment_path`, `requires_acknowledgement`, `ack_deadline`, `published_at`)
29. `circular_targets` – Target all, standard, division, or student (`circular_id`, `target_type`, `target_id`)
30. `acknowledgements` – Parent read & acknowledge records (`circular_id`, `parent_id`, `student_id`, `status`, `acknowledged_at`)

### Phase 8 & 9: Fees, Payments & School Accounting
31. `fee_categories` – Tuition, Admission, Exam, Transport, Library (`school_id`, `name`, `code`)
32. `fee_structures` – Standard/division fee setup (`school_id`, `academic_year_id`, `standard_id`, `division_id`, `fee_category_id`, `amount`, `due_date`, `late_fee_per_day`)
33. `fee_installments` – Student-wise fee dues (`school_id`, `student_id`, `fee_structure_id`, `amount`, `discount`, `late_fee`, `paid_amount`, `status`, `due_date`)
34. `payments` – Payment records (`school_id`, `student_id`, `receipt_number`, `total_amount`, `payment_method`, `gateway`, `gateway_order_id`, `gateway_payment_id`, `status`, `paid_at`)
35. `transactions` – Gateway & webhook logs (`school_id`, `payment_id`, `transaction_ref`, `payload`, `status`)
36. `chart_of_accounts` – Assets, Liabilities, Income, Expense (`school_id`, `code`, `name`, `type`, `parent_id`)
37. `expense_categories` – Salaries, Electricity, Maintenance, etc. (`school_id`, `name`, `account_id`)
38. `expenses` – School expense entries (`school_id`, `expense_category_id`, `amount`, `expense_date`, `vendor`, `description`, `voucher_number`, `approved_by`)
39. `receipts` – Income/fee receipt records (`school_id`, `payment_id`, `receipt_number`, `amount`, `issued_at`)
40. `vouchers` – Payment/receipt/journal vouchers (`school_id`, `voucher_number`, `type`, `date`, `total_amount`, `narration`)
41. `journal_entries` – Double-entry header (`school_id`, `voucher_id`, `entry_date`, `reference_type`, `reference_id`, `memo`)
42. `accounting_entries` – Double-entry debit/credit lines (`journal_entry_id`, `account_id`, `debit`, `credit`)

### Phase 10 & 11: Examinations, Results, Homework & Timetable
43. `examinations` – Exam definitions (`school_id`, `academic_year_id`, `name`, `exam_type`, `start_date`, `end_date`, `is_published`)
44. `examination_subjects` – Exam schedule & max/passing marks (`examination_id`, `standard_id`, `subject_id`, `exam_date`, `max_marks`, `passing_marks`)
45. `marks` – Student subject marks (`school_id`, `examination_subject_id`, `student_id`, `marks_obtained`, `is_absent`, `entered_by`)
46. `grades` – Configurable grade rules (`school_id`, `name`, `min_percentage`, `max_percentage`, `grade_point`)
47. `results` – Published student exam summary & rank (`school_id`, `examination_id`, `student_id`, `total_marks`, `obtained_marks`, `percentage`, `grade`, `rank`, `status`)
48. `homework` – Teacher homework (`school_id`, `academic_year_id`, `standard_id`, `division_id`, `subject_id`, `teacher_id`, `title`, `description`, `attachment_path`, `due_date`)
49. `homework_submissions` – Student submissions (`homework_id`, `student_id`, `submission_text`, `attachment_path`, `submitted_at`, `feedback`, `graded_by`)
50. `timetables` – Division & teacher periods (`school_id`, `academic_year_id`, `division_id`, `subject_id`, `teacher_id`, `day_of_week`, `period_number`, `start_time`, `end_time`, `is_break`)

### Phase 12, 13 & 14: Admissions, Certificates, Messaging, Transport, Library & Imports
51. `admission_applications` – Online admission applications (`school_id`, `academic_year_id`, `standard_id`, `application_number`, `student_data`, `parent_data`, `status`, `remarks`)
52. `admission_documents` – Uploaded admission docs (`admission_application_id`, `document_type`, `file_path`)
53. `certificate_templates` – Custom certificate HTML/Blade templates (`school_id`, `type`, `name`, `template_body`)
54. `certificates` – Issued certificates (`school_id`, `student_id`, `template_id`, `certificate_number`, `verification_code`, `issue_date`, `status`, `issued_by`)
55. `certificate_verifications` – Verification scan logs (`certificate_id`, `verified_at`, `ip_address`)
56. `notifications` – In-app/push/email/SMS logs (`school_id`, `user_id`, `channel`, `title`, `body`, `data`, `read_at`, `status`)
57. `messages` – Parent-teacher messaging (`school_id`, `sender_id`, `recipient_id`, `student_id`, `body`, `attachment_path`, `read_at`)
58. `transport` / `vehicles`, `library_books` / `book_issues`, `import_jobs` – Transport, Library, and queued Excel import tracking tables.
