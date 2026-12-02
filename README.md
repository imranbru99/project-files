# Projectfile

Projectfile points at a file for a project, the version, and who uploaded it.

![List of Project Files records in Projectfile](docs/screenshots/list.svg)

![New Files form in Projectfile](docs/screenshots/form.svg)

![Pocket view of Projectfile](docs/screenshots/pocket.svg)

Projectfile is the Project Files for a person in Montreal. The only working list in the admin is **Files**. Records live in `project_files`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Projectfile when they need project written down before the day moves on. Projectfile points at a file for a project, the version, and who uploaded it. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Files, and add a row. Each row is one project files entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Projectfile screens, not a shared mock. The list shows saved rows. The form shows a new files entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Project, File, Version, Uploaded by.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Project | `project` | string | free value |
| File | `file_name` | string | free value |
| Version | `version` | string | free value |
| Uploaded by | `uploader` | string | free value |

- **Project** (`project`) is the string a person fills when they are working in Projectfile. On the Files screen it is not optional decoration. Example: Project 1.
- **File** (`file_name`) is the string a person fills when they are working in Projectfile. On the Files screen it is not optional decoration. Example: File 1.
- **Version** (`version`) is the string a person fills when they are working in Projectfile. On the Files screen it is not optional decoration. Example: Version 1.
- **Uploaded by** (`uploader`) is the string a person fills when they are working in Projectfile. On the Files screen it is not optional decoration. Example: Uploaded by 1.

## Three saved records

| Project | File | Version | Uploaded by |
| --- | --- | --- | --- |
| Project 1 | File 1 | Version 1 | Uploaded by 1 |
| Project 2 | File 2 | Version 2 | Uploaded by 2 |
| Project 3 | File 3 | Version 3 | Uploaded by 3 |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many files rows exist.
3. Open **Files**.
4. Create a row. Start with **Project**.
5. Fill File, Version, Uploaded by.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Projectfile does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on project files.

## What ships next

- Export the `project_files` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **File** falls due.
- Let two people share one Projectfile login without overwriting each other's last edit.
- Add a quiet weekly email that lists open files rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

