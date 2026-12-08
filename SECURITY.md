# Security

## Credentials

This repository is public. `.env.example` contains placeholders only.

If you deployed from an earlier version of this repository, rotate:

- the database password,
- the mail password,
- the seeded admin passwords.

The seeders create local demo admins. Set `DEMO_ADMIN_PASSWORD` in `.env` before seeding. Never use the demo password on a live site.

## Reporting

Email kelvinramsiel@gmail.com with the repository name and a short description. Do not open a public issue for a live credential.
