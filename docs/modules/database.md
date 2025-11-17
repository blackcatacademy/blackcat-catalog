# blackcat-database

Základní SQL orchestrátor (PostgreSQL) se schema registry, migracemi, event sourcingem a CDC. Publikuje outbox eventy pro `blackcat-messaging`, ukládá tajemství přes `blackcat-crypto` a synchronizuje snapshoty pomocí `blackcat-database-sync`.

**Capabilities**
- CLI pro migrace + seeding (`php bin/database` – Stage 1 scope).
- Outbox + audit tables, které čte `blackcat-governance`.
- SQL envelope validace (kontroluje integrity checks).

**Installer hints**
- Vyžaduje connection profile (viz `blackcat-config`).
- Pro CDC doporučujeme mít `blackcat-orchestrator` nebo messaging pipeline.
