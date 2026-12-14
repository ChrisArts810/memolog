# Demo administrator (opens directly, no email code)

A normal **Administrator** account with the same permissions as the real admin. The only difference: it skips the email code at sign in.
The real admin (`admin@memolog.local`) still uses the email code.

## Local (Laragon + pgAdmin)
1. In pgAdmin open the Query Tool on your `memolog` database, open `database/seed_demo_admin.sql` and run it.
2. Sign in with `demo_admin` (or `demo.admin@memolog.local`) and password `DemoAdmin2026`.
It works automatically when `APP_ENV` is `local`.

## Hosted (Railway)
1. Push this folder's files to the repo (copy them over the project, keeping the same paths), commit and push.
2. In Railway, open the app, then Variables, and add:
   - `DEMO_ADMIN_ENABLED` = `1`
   - `DEMO_ADMIN_PASSWORD` = your own password (letters and numbers only, 12+ characters; the sign-in form removes symbols)
3. Redeploy. The logs should show: `Creating/updating demo administrator`.
4. Sign in with `demo_admin` and that password.

## Turn it off after the defense
Delete `DEMO_ADMIN_ENABLED` (or set it to `0`) and redeploy. The account is deactivated automatically and can no longer sign in.

## Safety
- Anyone with this password has full admin power. Do not put it in the repo, screenshots or chats.
- `seed_demo_admin.sql` uses a public password: use it only on your local database, never on the live one.
- The demo admin is OFF on a hosted site unless `DEMO_ADMIN_ENABLED=1` is set.

## What changed
- `app/core/Config.php`: demoAdminEnabled(), demoAdminEmail(), isDemoAdminEmail()
- `app/controllers/AuthController.php`: demo admin signs in directly; a disabled demo account is refused
- `docker/entrypoint.sh`: creates/updates (or deactivates) the demo admin from the variables on each start
- `database/seed_demo_admin.sql`: local seed for pgAdmin
