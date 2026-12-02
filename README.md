# Karmakriya

Karmakriya lists one step of a samskara, who performs it, and whether your family has completed that step.

![List in Karmakriya](docs/screenshots/list.svg)

![Form in Karmakriya](docs/screenshots/form.svg)

![Pocket view of Karmakriya](docs/screenshots/pocket.svg)

Karmakriya is a Hinduism desk for **Hindu Ritual Guide**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Rituals** and **Families**.

## Why it exists now

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Karmakriya, that week is not a banner. You open **Rituals** and write **Step** while the date is still true. Karmakriya lists one step of a samskara, who performs it, and whether your family has completed that step.

## Pictures

The three pictures are this product. The list shows saved rituals rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Step | `step_name` | string | written by the steward |
| Samskara | `samskara` | select | namakarana, annaprashana, upanayana, vivaha, antyeshti |
| Done | `done_on` | date | written by the steward |
| Performer | `performer` | string | written by the steward |
| Completed | `completed` | bool | written by the steward |
| Family | `family_name` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Step.** On the Rituals form this is the string a steward fills for Karmakriya. A saved example from the seeder looks like: Step 1.

**Samskara.** On the Rituals form this is the select a steward fills for Karmakriya. A saved example from the seeder looks like: namakarana.

**Done.** On the Rituals form this is the date a steward fills for Karmakriya. A saved example from the seeder looks like: 2026-12-02.

**Performer.** On the Rituals form this is the string a steward fills for Karmakriya. A saved example from the seeder looks like: Performer 1.

**Completed.** On the Rituals form this is the bool a steward fills for Karmakriya. A saved example from the seeder looks like: yes.

**Family.** On the Rituals form this is the string a steward fills for Karmakriya. A saved example from the seeder looks like: Family 1.

**Note.** On the Rituals form this is the text a steward fills for Karmakriya. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Step | Samskara | Done | Performer | Completed | Family | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Step 1 | namakarana | 2026-12-02 | Performer 1 | yes | Family 1 | Notes for note on record 1. |
| Step 2 | annaprashana | 2026-12-03 | Performer 2 | no | Family 2 | Notes for note on record 2. |
| Step 3 | upanayana | 2026-12-04 | Performer 3 | yes | Family 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Rituals can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts rituals rows and families.
3. Open **Rituals**. Edit a seeded row or create one.
4. Fill Step, Samskara, Done, Performer, Completed, Family, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Karmakriya does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `ritual_steps` when a household asks for its own copy.
- Remind stewards the day before a dated **Samskara** falls due.
- Let two people edit the same Karmakriya row without overwriting each other’s last note.
- Keep a weekly digest that lists open rituals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

