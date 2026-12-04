# WP Health Checker Starter

A small, open-source WordPress plugin providing a read-only configuration review for site administrators. Version 0.1.0 is an initial prototype, not a complete security scanner.

## Features
- Checks whether the configured home URL uses HTTPS.
- Reviews WP_DEBUG and WP_DEBUG_DISPLAY settings.
- Checks whether the dashboard file editor is disabled.
- Displays the PHP version to authorized administrators.
- No external requests, telemetry, or automatic configuration changes.

## Installation
1. Place the plugin directory in `wp-content/plugins/` or upload its ZIP through Plugins > Add New > Upload Plugin.
2. Activate the plugin on a staging WordPress installation first.
3. Open Tools > WP Health Checker as an administrator.

## Limitations
The HTTPS check examines the configured URL, not the TLS certificate or proxy configuration. The checks do not detect vulnerabilities, malware, or all insecure settings. This prototype has not been integration-tested against WordPress. Never change production settings without understanding the impact and making a backup.

## Contributing
Useful contributions include reproducing bugs, adding tests, improving accessibility and documenting configuration edge cases. Please avoid posting credentials, private site URLs or other sensitive information in public issues.

## License
GPL-2.0-or-later. See LICENSE.
