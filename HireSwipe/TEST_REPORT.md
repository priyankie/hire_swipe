# HireSwipe verification report

## Changes included in this rebuild
- Centralized application URL generation detects the install folder from `SCRIPT_NAME` when `base_url` is blank.
- Sign-out clears session data, expires the session cookie and destroys the server session.
- Role-specific POST actions now check the active workspace before processing.
- Employer candidate actions validate that the selected job belongs to the signed-in employer and that the candidate exists.
- Notification preferences persist both enabled and disabled states (including unchecked boxes).
- Project documentation explains setup, path handling, GitHub hygiene and the no-demo-account decision.

## Automated/static checks performed
- `php -l` passed for every PHP source file.
- SQL source reviewed; no demo user/account inserts are present.
- Static route and form action review performed.
- ZIP archive integrity checked after packaging.

## Not tested here
This environment has PHP CLI but does not have `pdo_mysql` enabled or a running MySQL server. Therefore the following have **not** been live-tested: registration, duplicate-account handling, password sign-in, browser session persistence, sign-out cookie behavior, uploads, map integration, and end-to-end employer/job-seeker journeys. Run the README acceptance checklist in XAMPP before presenting the project as fully verified.
