# Harbor Mutual Aid

WordPress Playground demo: [Ultimate Member](https://wordpress.org/plugins/ultimate-member/) with two custom role dashboards (Volunteer / Sponsor).

## Open the demo

[Launch in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/rbmrs/rbmrs.github.io/main/wordpress-demos/harbor-mutual-aid/blueprint.json)

Demo accounts (also on **Member Login**):

| Role | Username | Password |
|------|----------|----------|
| Volunteer | `maya.chen` | `VolunteerDemo1!` |
| Sponsor | `jordan.okonkwo` | `SponsorDemo1!` |

Use the **Demo accounts** switcher on either dashboard to flip users without typing credentials.

## What’s in this folder

- `blueprint.json` — Playground blueprint (Ultimate Member from wordpress.org + this plugin, seeded content, logs in as Maya)
- `plugin/hma-dashboards/` — custom plugin kept outside Ultimate Member so plugin updates don’t overwrite it

## Why Playground

Needs a real WordPress + Ultimate Member install that anyone can open for free. Playground runs that in the browser from a blueprint in this repo — no paid host, and the portfolio page links out (no iframe).
