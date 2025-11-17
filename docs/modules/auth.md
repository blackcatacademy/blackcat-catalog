# blackcat-auth

Back-end služba pro autentizaci, OAuth/OIDC a device trust. Konsoliduje RBAC politiky, přistupuje do `blackcat-database` kvůli profilům a spoléhá na `blackcat-crypto` pro šifrované secret store. Agentům i lidem nabízí CLI (`php bin/auth-http`) a JSON API. Klíčové scénáře:

- Passwordless linky + totp (telemetry živí `blackcat-analytics`).
- Device trust + session policies (integrace s `blackcat-mesh`).
- Audit eventy posílá přes `blackcat-messaging` a governance hooks.

**Installer hints**
- Vyžaduje `blackcat-database` instance a crypto envelope keys.
- Doporučujeme nasadit spolu s `blackcat-identity` kvůli claims a profilům.
