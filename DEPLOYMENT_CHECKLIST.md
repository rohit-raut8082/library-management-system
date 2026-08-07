# Library Management System — Deployment Checklist

## Before upload
- Export the production database from phpMyAdmin as `lms_db.sql`.
- Update the production values in `config/config.php`:
  - `BASE_URL`
  - `SERVER_NAME`
  - `USER_NAME`
  - `PASSWORD`
  - `DATABASE`
- Do not commit real production database credentials to a public repository.
- Confirm the PHP version supported by the hosting provider.

## After upload
1. Import `lms_db.sql` into the hosting MySQL/MariaDB database.
2. Update `config/config.php` with the hosting database credentials.
3. Open the application URL.
4. Test admin login and logout.
5. Test dashboard access while logged out and logged in.
6. Test Books CRUD.
7. Test Students CRUD.
8. Test Issue/Return Loan.
9. Test overdue display.
10. Test Subscription Plans and purchase history.
11. Test profile/email/password update.
12. Check browser console and PHP/server logs for errors.

## Security follow-up
- Convert state-changing GET endpoints to POST requests.
- Add CSRF protection to state-changing forms/actions.
- Configure secure session cookies for HTTPS production hosting.
- Add login rate limiting if the application becomes publicly accessible.
