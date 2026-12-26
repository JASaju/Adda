# Adda Bangladesh
https://securityheaders.com/?q=https%3A%2F%2Faddabd.wasmer.app%2F&followRedirects=on 
<img width="1366" height="768" alt="image" src="https://github.com/user-attachments/assets/81b422a7-60df-45c9-8454-3291904fc6d4" />

https://www.ssllabs.com/ssltest/analyze.html?d=addabd.wasmer.app
<img width="1366" height="768" alt="image" src="https://github.com/user-attachments/assets/ad616581-bd2d-4c84-ace6-55c64d5a75d3" />


A Laravel social discussion app with a public Bangladesh-inspired landing page, account sign-in, community feed, and account security activity. The public site uses locally bundled, attributed photography and self-hosted map-library assets.

## Requirements

- PHP 8.3 or newer with the extensions required by Laravel
- Composer
- MySQL-compatible database containing this application's existing schema

## Local setup

1. Install PHP dependencies: `composer install`.
2. Copy `.env.example` to `.env` and configure `APP_URL` and the database settings for your own Discussion database.
3. Generate an application key: `php artisan key:generate`.
4. Start the app: `php artisan serve`.
5. Open the printed local URL.

The supplied production SQL dump is intentionally not included in this project archive. Restore only a SQL dump you trust into a database you explicitly selected before connecting the app. Never point this local copy at a production database by default.

After restoring the existing app schema, the optional login-history migration can be applied with `php artisan migrate`. It creates the additive `security_events` table. Review and back up the selected database first. See [security monitoring deployment](docs/security-monitoring.md) for the Wazuh, IP geolocation, HTTPS, and XDR deployment notes.

The migrations create and populate `site_titles`, remove the obsolete AI conversation tables, and add a disabled-by-default `is_admin` flag to existing users for the title editor. **The AI-table migration permanently deletes the contents of `agent_conversations` and `agent_conversation_messages`**; back up the database before running migrations if you need to retain that data. No migration has been run against the supplied SQL dump or a live database here.

After reviewing your existing users, grant the site-title editor to a trusted account by its verified user ID:

```sql
UPDATE users SET is_admin = 1 WHERE id = <verified_user_id>;
```

The authorized account can then edit all stored page and navigation titles at `/admin/site-titles`. Changes are stored in `site_titles` and rendered dynamically. Each title has a stable `slug` and `locale`; additional translations can be added as separate rows. User names, post text, and group names remain in their existing application tables.

## Tests

Run `php artisan test`. The tests use an in-memory SQLite database and do not import or change the application's MySQL data.

## Security and privacy

Security events contain sign-in IP addresses and may include approximate location data. Public IP geolocation can be disabled with `GEOIP_ENABLED=false`. Configure only real proxy addresses in `TRUSTED_PROXIES`. TLS certificates, Wazuh agent enrollment, and XDR credentials are deployment responsibilities; no vendor connection or certificate is represented as preconfigured.

## Photo credits

See [`public/images/bangladesh/ATTRIBUTION.txt`](public/images/bangladesh/ATTRIBUTION.txt) for photo creators, source pages, and Creative Commons licenses.
