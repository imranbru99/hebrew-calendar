# Luachdesk

Luachdesk pairs a civil date with the Hebrew date, the parasha of that week, and any festival that begins at sunset.

![List in Luachdesk](docs/screenshots/list.svg)

![Form in Luachdesk](docs/screenshots/form.svg)

![Pocket view of Luachdesk](docs/screenshots/pocket.svg)

Luachdesk is a Judaism desk for **Hebrew Calendar**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Luach** and **Households**.

## The work this week

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Luachdesk, that week is not a banner. You open **Luach** and write **Civil label** while the date is still true. Luachdesk pairs a civil date with the Hebrew date, the parasha of that week, and any festival that begins at sunset.

## Screens

The three pictures are this product. The list shows saved luach rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Civil label | `civil_label` | string | written by the steward |
| Civil date | `civil_on` | date | written by the steward |
| Hebrew date | `hebrew_date` | string | written by the steward |
| Parasha | `parasha` | string | written by the steward |
| Festival | `festival` | string | written by the steward |
| Candle note | `candle_note` | string | written by the steward |
| Begins at sunset | `erev` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Civil label.** On the Luach form this is the string a steward fills for Luachdesk. A saved example from the seeder looks like: Civil label 1.

**Civil date.** On the Luach form this is the date a steward fills for Luachdesk. A saved example from the seeder looks like: 2026-12-02.

**Hebrew date.** On the Luach form this is the string a steward fills for Luachdesk. A saved example from the seeder looks like: Hebrew date 1.

**Parasha.** On the Luach form this is the string a steward fills for Luachdesk. A saved example from the seeder looks like: Parasha 1.

**Festival.** On the Luach form this is the string a steward fills for Luachdesk. A saved example from the seeder looks like: Festival 1.

**Candle note.** On the Luach form this is the string a steward fills for Luachdesk. A saved example from the seeder looks like: Candle note 1.

**Begins at sunset.** On the Luach form this is the bool a steward fills for Luachdesk. A saved example from the seeder looks like: yes.

**Note.** On the Luach form this is the text a steward fills for Luachdesk. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Civil label | Civil date | Hebrew date | Parasha | Festival | Candle note | Begins at sunset | Note |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Civil label 1 | 2026-12-02 | Hebrew date 1 | Parasha 1 | Festival 1 | Candle note 1 | yes | Notes for note on record 1. |
| Civil label 2 | 2026-12-03 | Hebrew date 2 | Parasha 2 | Festival 2 | Candle note 2 | no | Notes for note on record 2. |
| Civil label 3 | 2026-12-04 | Hebrew date 3 | Parasha 3 | Festival 3 | Candle note 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Luach can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts luach rows and households.
3. Open **Luach**. Edit a seeded row or create one.
4. Fill Civil label, Civil date, Hebrew date, Parasha, Festival, Candle note, Begins at sunset, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Luachdesk does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `luach_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Civil date** falls due.
- Let two people edit the same Luachdesk row without overwriting each other’s last note.
- Keep a weekly digest that lists open luach rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

