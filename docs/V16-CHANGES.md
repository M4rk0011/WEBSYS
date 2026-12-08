# V16 — simplified interface

- All application-provided bilingual interface labels are now English. Existing resident data, submitted concerns, and barangay terminology are preserved.
- Removed the larger-text switch and associated CSS and JavaScript. Normal browser zoom and responsive layout remain.
- Removed the footer from the login page only. The login screen fills the viewport.
- Removed the Backup & Recovery and Activity Logs pages, navigation links, administrative audit writes, and activity-log schema requirement. Fresh installations no longer create the activity_logs table. Existing databases are not modified to delete old log tables or records. Complaint action history, timeline, resident archive/restore, and server-side error logging remain functional.
- Sidebar scroll position is saved per role and desktop/mobile layout using sessionStorage. Desktop navigation restores the saved position. On mobile, the menu closes after a selection and restores its position on reopening. Pages still load normally using PHP; no AJAX or framework was added. If browser storage is unavailable, normal navigation continues.
- V15 users: replace the project folder, preserve the custom DB configuration values and storage folder, and reuse the existing database. Do not copy the old config/db.php wholesale because the required-table checks have changed. No new database or database upgrade is needed. If merging, manually remove activity.php and backup.php.

## Verification
- 50 PHP files passed syntax checking; JS parsed successfully with Node.
- 15 CSV parser checks and 9 household/age/upgrade checks passed.
- 20 Chromium layout checks passed on four sample-data screens at widths 320, 390, 768, 1024, 1440 px; no horizontal page overflow. Login footer absence, password visibility, larger-text control absence and mobile menu opening/closing verified in isolated renders.
- Real cross-page navigation testing was blocked by the browser environment; the sidebar persistence must be verified in XAMPP. Live MySQL and PHP database driver tests were unavailable. No claim of complete bug-free operation is made.
