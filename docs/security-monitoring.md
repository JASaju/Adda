# Security monitoring deployment

## Application events

The application writes sign-in and geolocation lookup events as one JSON object per line to `storage/logs/security.log`. Protect that file as sensitive data: it can contain IP addresses, user IDs, and approximate city-level locations. Limit access and retention according to your privacy policy. The application looks up an address only after confirming it is globally routable; it does not send loopback, private, or reserved addresses to the GeoIP provider.

Set `GEOIP_ENABLED=false` to disable external location lookup. A public request IP is sent to the configured `GEOIP_ENDPOINT` (default `https://ipwho.is`) to obtain an approximate location. Configure `TRUSTED_PROXIES` with only the actual proxy addresses in front of the application. Never use `*` or trust client-supplied forwarding headers.

Apply the additive event-table migration after the existing application schema has been installed:

```powershell
php artisan migrate --force
```

Do not run this against production until its database target and backup have been confirmed. The migration creates only `security_events`.

## Wazuh agent

Install and enroll the official Wazuh agent on the application host. Add this monitored file to the agent configuration, replacing the path with the absolute path on that host:

```xml
<localfile>
  <location>/var/www/discussion/storage/logs/security.log</location>
  <log_format>json</log_format>
</localfile>
```

Ensure the agent service can read the log, but do not make the log world-readable. Restart the agent after changing its configuration and confirm the JSON events appear in the Wazuh manager. Protect the agent-manager transport using the organization's normal enrollment and certificate process.

## Wazuh rules

Install `deploy/wazuh/local_rules.xml` on the Wazuh manager in its local rules directory, check the rule IDs against the manager's existing rules, then validate and reload the manager. Tune alert levels and thresholds to your environment before enabling notifications.

## XDR

No XDR tenant, API endpoint, or credential was provided, so this project does not claim to forward events to a vendor. Configure the Wazuh integration or a vendor-supported collector on your own infrastructure, store credentials in the deployment's secret manager, and test delivery with non-sensitive test events. Do not put API keys in this repository or the downloadable project ZIP.

## HTTPS and headers

Terminate HTTPS with a valid certificate at the web server or load balancer. The application emits HSTS only on requests Laravel recognizes as HTTPS. If TLS terminates at a proxy, configure its exact address in `TRUSTED_PROXIES` and preserve the secure forwarded-protocol header. Confirm the final public response has the expected certificate, redirect, HSTS, and security headers; PHP cannot provision or validate deployment certificates by itself.
