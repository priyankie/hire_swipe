# HireSwipe User Guide

## Create your account
1. Open the HireSwipe website and select **Create an account**.
2. Enter your name, email, phone number and password. Use a valid email and a password of at least eight characters.
3. Sign in, then choose whether you are **Looking for an Employee** or **Looking for Work**.

## Employer journey
1. Complete company name, location, industry, position, employment type and contact information.
2. Pin the company location on the map and upload a JPG/PNG company logo (maximum 1 MB).
3. Open **Post a job** and enter the job title, employment type, experience, salary, job type, workplace type and location.
4. Open **Manage jobs** to edit a role or delete it. Deletion is soft deletion: the record remains in the database but is hidden from discovery.
5. Open **Discover people**, search by name and send an invitation for one of your active jobs.
6. Review applicants and schedule an interview. A meeting link is created for both parties.

## Job-seeker journey
1. Complete your personal details, age, address, nationality, qualification, experience, expected salary and employment type.
2. Select at least one industry and enter at least one ticket/certificate (up to five).
3. Upload a JPG/PNG profile image (maximum 1 MB) and a PDF CV (maximum 5 MB).
4. On Home, use **Interested** or **Not for me** on job cards. Rejected jobs are not shown again.
5. Open **Applications** to accept/decline invitations, view applications or apply to more jobs.
6. Open **Interviews** to launch your Jitsi meeting link.

## Profile, notifications and plans
- **Profile** lets you edit basic details, switch role and sign out.
- **Notification preferences** stores your switches per role and account.
- **Plans** records Monthly, Quarterly or Yearly selection. No payment is taken in Phase 1.

## Troubleshooting
- If the database connection fails, import `database/hireswipe.sql` and verify `app/config.local.php`.
- If uploads fail, check PHP upload limits and write permission on `uploads/`.
- If the map is blank, check the internet connection; you can still type an address and enter coordinates manually.
- If geolocation is blocked, allow location permission or click a point on the map.
