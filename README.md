# Huddle

Huddle is a short team note: the decision, who was there, and the date.

![List of Team Collaboration records in Huddle](docs/screenshots/list.svg)

![New Huddles form in Huddle](docs/screenshots/form.svg)

![Pocket view of Huddle](docs/screenshots/pocket.svg)

Huddle is the Team Collaboration for a person in Dhaka. The only working list in the admin is **Huddles**. Records live in `huddle_notes`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Huddle when they need decision written down before the day moves on. Huddle is a short team note: the decision, who was there, and the date. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Huddles, and add a row. Each row is one team collaboration entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Huddle screens, not a shared mock. The list shows saved rows. The form shows a new huddles entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Decision, Who, Date, Detail.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Decision | `decision` | string | free value |
| Who | `who` | string | free value |
| Date | `on_date` | date | free value |
| Detail | `detail` | text | free value |

- **Decision** (`decision`) is the string a person fills when they are working in Huddle. On the Huddles screen it is not optional decoration. Example: Decision 1.
- **Who** (`who`) is the string a person fills when they are working in Huddle. On the Huddles screen it is not optional decoration. Example: Who 1.
- **Date** (`on_date`) is the date a person fills when they are working in Huddle. On the Huddles screen it is not optional decoration. Example: 2026-12-02.
- **Detail** (`detail`) is the text a person fills when they are working in Huddle. On the Huddles screen it is not optional decoration. Example: Notes for detail on record 1..

## Sample entries

| Decision | Who | Date | Detail |
| --- | --- | --- | --- |
| Decision 1 | Who 1 | 2026-12-02 | Notes for detail on record 1. |
| Decision 2 | Who 2 | 2026-12-03 | Notes for detail on record 2. |
| Decision 3 | Who 3 | 2026-12-04 | Notes for detail on record 3. |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many huddles rows exist.
3. Open **Huddles**.
4. Create a row. Start with **Decision**.
5. Fill Who, Date, Detail.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Huddle does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on team collaboration.

## Later

- Export the `huddle_notes` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Who** falls due.
- Let two people share one Huddle login without overwriting each other's last edit.
- Add a quiet weekly email that lists open huddles rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

