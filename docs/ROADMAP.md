# Catalog – Roadmap

## Stage 1 – Catalog CLI ✅
- Konfigurovatelný loader (`config/example.catalog.php`) + registry `catalog/backend.php`.
- CLI (`bin/catalog modules:list|module:show|security:scan`) napojené na `blackcat-modules` JSON.
- Security skener kontroluje, že každá položka má dokumentaci a dependency reference.
- Telemetrie do `var/catalog.prom`, smoke test pro CI.

## Stage 2 – Frontend catalog
- Jakmile vznikne FE org, přidat UI komponenty, CLI UI kit, identity UI.

## Stage 3 – Playbooks
- Dokumentované stacky: "Secure Sync", "Analytics & Reporting", "Federation + Mesh".

## Stage 4 – AI Guide
- Vytvořit prompt template + guidelines pro AI agent (jak použít catalog + installer).
