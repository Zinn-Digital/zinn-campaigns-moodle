# Zinn Campaigns for Moodle (local_zinncampaigns)

Sends each new Moodle user and each course enrolment to your Zinn Campaigns account, in the
background, labelled `Moodle: signup` or `Moodle: <course name>`, with source **connector** and
the consent the learner gave.

- Requires Moodle 4.5 LTS or later (tested on 5.3).
- Nothing is sent while the page loads: each contact is an ad-hoc task run by cron, retried on
  a network error, a 429 or a 5xx.
- No data is stored by the plugin. The privacy API declares what is sent.

## Install

1. Copy this folder to `<moodle>/local/zinncampaigns` (or upload the zip under Site
   administration > Plugins > Install plugins) and finish the upgrade.
2. In your Zinn dashboard: Campaigns > **Connect a website**. Copy the `zcs_...` key.
3. Site administration > Plugins > Local plugins > **Zinn Campaigns**: paste the key, tick
   _Send contacts to Zinn Campaigns_, choose sign-ups and/or enrolments.

## Consent

Marketing consent comes from a checkbox user profile field. Create one (Site administration >
Users > User profile fields, type _Checkbox_, shown on the sign-up page), then enter its short
name under _Consent profile field_ and the exact wording under _Consent wording_. Contacts whose
box is not ticked are sent without marketing consent.

## What is sent

`email`, first and last name, labels, consent and its wording, `form` (`signup` or
`enrol:<course short name>`), the course or site URL, and the time. The idempotency key is
fixed per site, user and course, so a retried task never makes a second contact.

## Licence and credit

GPL v3 or later. Made by Neil Lock — CEO, Zinn Digital® Ltd. https://zinndigital.com
