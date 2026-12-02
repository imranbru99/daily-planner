# Daygrid

Daygrid is a slot on today's grid: a start time, a label, and whether it happened.

![List of Daily Planner records in Daygrid](docs/screenshots/list.svg)

![New Day form in Daygrid](docs/screenshots/form.svg)

![Pocket view of Daygrid](docs/screenshots/pocket.svg)

Daygrid is the Daily Planner for a person in Dhaka. The only working list in the admin is **Day**. Records live in `day_slots`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Daygrid when they need start written down before the day moves on. Daygrid is a slot on today's grid: a start time, a label, and whether it happened. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Day, and add a row. Each row is one daily planner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Daygrid screens, not a shared mock. The list shows saved rows. The form shows a new day entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Start, Label, Happened, Note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Start | `start_at` | string | free value |
| Label | `label` | string | free value |
| Happened | `happened` | bool | free value |
| Note | `note` | text | free value |

- **Start** (`start_at`) is the string a person fills when they are working in Daygrid. On the Day screen it is not optional decoration. Example: Start 1.
- **Label** (`label`) is the string a person fills when they are working in Daygrid. On the Day screen it is not optional decoration. Example: Label 1.
- **Happened** (`happened`) is the bool a person fills when they are working in Daygrid. On the Day screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Daygrid. On the Day screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Start | Label | Happened | Note |
| --- | --- | --- | --- |
| Start 1 | Label 1 | yes | Notes for note on record 1. |
| Start 2 | Label 2 | no | Notes for note on record 2. |
| Start 3 | Label 3 | yes | Notes for note on record 3. |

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
2. The dashboard counts how many day rows exist.
3. Open **Day**.
4. Create a row. Start with **Start**.
5. Fill Label, Happened, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Daygrid does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on daily planner.

## Later

- Export the `day_slots` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Label** falls due.
- Let two people share one Daygrid login without overwriting each other's last edit.
- Add a quiet weekly email that lists open day rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

