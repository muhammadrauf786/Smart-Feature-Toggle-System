# Security Policy

Supported version: v0.1.0, the initial public release.

The monitor sends the raw log tail to an external model without redaction, and log text is attacker influenced prompt input. Model output is unvalidated and can disable real flags with no threshold, alert, or audit record. Mock mode hides missing configuration and failures exit zero. Do not run this against production logs or launches until redaction, thresholds, validation, and audit are built.

Report vulnerabilities through the repository issue tracker, or contact the maintainer through https://muhammadrauf.com/ai-solutions/ for sensitive reports. Never post real production logs or keys in an issue.
