# Spendline

Spendline compares a planned amount with what you actually spent in one envelope.

![List of Budget Tracker records in Spendline](docs/screenshots/list.svg)

![New Budget form in Spendline](docs/screenshots/form.svg)

![Pocket view of Spendline](docs/screenshots/pocket.svg)

Spendline is the Budget Tracker for a person in Busan. The only working list in the admin is **Budget**. Records live in `budget_lines`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Spendline when they need envelope written down before the day moves on. Spendline compares a planned amount with what you actually spent in one envelope. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Budget, and add a row. Each row is one budget tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Spendline screens, not a shared mock. The list shows saved rows. The form shows a new budget entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Envelope, Planned, Spent, Month.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Envelope | `envelope` | string | free value |
| Planned | `planned` | decimal | free value |
| Spent | `spent` | decimal | free value |
| Month | `month` | string | free value |
| Note | `note` | text | free value |

- **Envelope** (`envelope`) is the string a person fills when they are working in Spendline. On the Budget screen it is not optional decoration. Example: Envelope 1.
- **Planned** (`planned`) is the decimal a person fills when they are working in Spendline. On the Budget screen it is not optional decoration. Example: 18.50.
- **Spent** (`spent`) is the decimal a person fills when they are working in Spendline. On the Budget screen it is not optional decoration. Example: 18.50.
- **Month** (`month`) is the string a person fills when they are working in Spendline. On the Budget screen it is not optional decoration. Example: Month 1.
- **Note** (`note`) is the text a person fills when they are working in Spendline. On the Budget screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Envelope | Planned | Spent | Month | Note |
| --- | --- | --- | --- | --- |
| Envelope 1 | 18.50 | 18.50 | Month 1 | Notes for note on record 1. |
| Envelope 2 | 36.50 | 36.50 | Month 2 | Notes for note on record 2. |
| Envelope 3 | 54.50 | 54.50 | Month 3 | Notes for note on record 3. |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many budget rows exist.
3. Open **Budget**.
4. Create a row. Start with **Envelope**.
5. Fill Planned, Spent, Month, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Spendline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on budget tracker.

## What ships next

- Export the `budget_lines` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Planned** falls due.
- Let two people share one Spendline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open budget rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

