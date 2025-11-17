# BlackCat Mesh

Service mesh / zero-trust networking komponenta pro BlackCat ekosystém. Cílem je sjednotit mTLS, token binding, policy enforcement a observability pro všechny interní služby (auth, database, messaging, orchestrator).

Klíčové vlastnosti (plán):

- Sidecar/proxy referenční implementace (Envoy konfigurace + Go/PHP clienty).
- Centralizovaná identita (SPIFFE-like) napojená na `blackcat-auth` / `blackcat-crypto`.
- Policy enforcement (RBAC/ABAC) a audit hooking (napojení na `blackcat-governance`).
- Telemetrie do `blackcat-observability` (tracing, metrics, events).

Zatím je repo ve fázi návrhu (docs/ROADMAP), skeleton – bude se rozšiřovat paralelně s Stage 5 auth/observability.
