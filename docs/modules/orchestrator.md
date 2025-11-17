# blackcat-orchestrator

Workflow a scheduler engine, který provádí provisioning, sync, governance audity a bezpečnostní runbooky. Napájí se z `blackcat-config` profilů, volá CLI z `blackcat-installer`, orchestruje `blackcat-database-sync` a forwarduje telemetrii do `blackcat-observability`.

**Runbooks**
- Database snapshots + CDC cross-region sync.
- Crypto rotation (`blackcat-crypto-kms`, HSM connectors).
- Compliance evidence export (`blackcat-compliance`, `blackcat-governance`).

**Installer hints**
- Potřebuje message bus + secret storage.
- CLI (`php bin/orchestrator plan`) zpracovává YAML playbooky.
