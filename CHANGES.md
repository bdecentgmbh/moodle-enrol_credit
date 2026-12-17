# Changes

## 1.3 (2026121701)

- Moodle 5.0 to 5.3; Moodle 5.0 is now the minimum (Moodle 4.5 stays on 1.2).
- New: an enrolment instance can deduct the credits of another profile field than the site-wide
  "Profile field mapping", for example to keep separate balances per product or customer. The
  administrator chooses the fields teachers may pick in "Profile fields per instance"; instances
  without a choice keep using the site-wide field. The `enrol_credit_credit_users` web service
  takes the field's shortname in the new optional `attribute`.
- New: Moodle App support (app 4.3 and later): the app shows the cost and the balance and enrols
  with the credits.
- Security: credits are only read from and written to profile fields that users cannot change: text
  input fields that are locked, not shown on the signup page (the signup form saves signup fields
  even when they are locked) and not unique. Other fields cannot be chosen in the settings; a field
  that is configured but does not qualify is not used (enrolment shows a message instead) and is
  reported in the plugin settings and in Reports > Security checks. The upgrade locks the configured
  "Profile field mapping" and takes it off the signup page.
- Security: `enrol_credit_credit_users` needs the new capability `enrol/credit:managecredits` and
  refuses negative amounts and deleted or guest users.
- Security: credits are deducted under a per-user lock, so concurrent or repeated submissions can
  neither charge twice nor overdraw a balance; the user is not enrolled when the deduction fails.
- Security: a negative credit cost is refused (it would have added credits on enrolment).
- Fixed: non-numeric profile field values count as 0 credits.
- Fixed: `cli/sync.php` synchronised the self enrolment plugin instead of this one.
- Fixed: the `enrol_credit_enrol_user` web service.
- PHP 8.4: nullable parameter types; external functions use `core_external`.
- German translation.
- PHPUnit tests, Behat features and CI for Moodle 5.0 to 5.3.

## 1.2 (2025042600)

- Moodle 4.5 compatibility.

## 1.1 (2021043000)

- See the tag v1.1 on GitHub.
