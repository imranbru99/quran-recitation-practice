# Tajweedlab

Tajweedlab logs a practice surah, the tajweed rule you drilled, and the correction your teacher gave.

![List in Tajweedlab](docs/screenshots/list.svg)

![Form in Tajweedlab](docs/screenshots/form.svg)

![Pocket view of Tajweedlab](docs/screenshots/pocket.svg)

Tajweedlab is a Islam desk for **Quran Recitation Practice**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Tajweed** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Tajweedlab, that week is not a banner. You open **Tajweed** and write **Surah** while the date is still true. Tajweedlab logs a practice surah, the tajweed rule you drilled, and the correction your teacher gave.

## How it looks

The three pictures are this product. The list shows saved tajweed rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Surah | `surah_name` | string | written by the steward |
| Tajweed rule | `rule_name` | string | written by the steward |
| Drilled | `drilled_on` | date | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Correction | `correction` | string | written by the steward |
| Passed | `passed` | bool | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Surah.** On the Tajweed form this is the string a steward fills for Tajweedlab. A saved example from the seeder looks like: Surah 1.

**Tajweed rule.** On the Tajweed form this is the string a steward fills for Tajweedlab. A saved example from the seeder looks like: Tajweed rule 1.

**Drilled.** On the Tajweed form this is the date a steward fills for Tajweedlab. A saved example from the seeder looks like: 2026-12-02.

**Teacher.** On the Tajweed form this is the string a steward fills for Tajweedlab. A saved example from the seeder looks like: Teacher 1.

**Correction.** On the Tajweed form this is the string a steward fills for Tajweedlab. A saved example from the seeder looks like: Correction 1.

**Passed.** On the Tajweed form this is the bool a steward fills for Tajweedlab. A saved example from the seeder looks like: yes.

**Minutes.** On the Tajweed form this is the int a steward fills for Tajweedlab. A saved example from the seeder looks like: 3.

**Note.** On the Tajweed form this is the text a steward fills for Tajweedlab. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Surah | Tajweed rule | Drilled | Teacher | Correction | Passed | Minutes | Note |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Surah 1 | Tajweed rule 1 | 2026-12-02 | Teacher 1 | Correction 1 | yes | 3 | Notes for note on record 1. |
| Surah 2 | Tajweed rule 2 | 2026-12-03 | Teacher 2 | Correction 2 | no | 7 | Notes for note on record 2. |
| Surah 3 | Tajweed rule 3 | 2026-12-04 | Teacher 3 | Correction 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Tajweed can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts tajweed rows and households.
3. Open **Tajweed**. Edit a seeded row or create one.
4. Fill Surah, Tajweed rule, Drilled, Teacher, Correction, Passed, Minutes, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Tajweedlab does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `tajweed_drills` when a household asks for its own copy.
- Remind stewards the day before a dated **Tajweed rule** falls due.
- Let two people edit the same Tajweedlab row without overwriting each other’s last note.
- Keep a weekly digest that lists open tajweed rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

