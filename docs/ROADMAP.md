# BlackCat Mesh – Roadmap

## Stage 1 – Design & Config
- Define mesh identity (SPIFFE IDs), config loader (`MeshConfig`), CLI skeleton `meshctl`.

## Stage 2 – Sidecar/Proxy
- Envoy base config, token validation filter (using `blackcat-auth`), mTLS bootstrap with `blackcat-crypto` KMS.

## Stage 3 – Policy Enforcement
- Integration with `blackcat-governance` (policies -> authorization), dynamic updates.

## Stage 4 – Observability & Telemetry
- OTLP exporter, metrics, logs ingestion to `blackcat-observability`.

## Stage 5 – Edge / Zero Trust
- Integration with `blackcat-orchestrator` for automated rollout, failover.
