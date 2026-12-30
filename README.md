# Meros Shop

Commerce portals for Meros-Powered themes.

Use the `currency` form field for decimal amounts. It uses a text input with a
decimal keyboard and displays two decimal places (for example, `1.50`).
The configured shop currency symbol appears before the amount without becoming
part of the submitted value.
It accepts only digits, a decimal separator (`.` or `,`), and an optional
leading minus. Valid edits are formatted when the field loses focus; blank
amounts stay blank.
Amounts with fractional cents are rejected rather than rounded. The default
increment is `0.01`; pass a `step` such as `0.05` for a different increment.

The Stripe integration has separate publishable key, secret key, and webhook
signing secret settings for Test and Production. New installations default to
Test. The secret key and webhook signing secret are stored encrypted.
