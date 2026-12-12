from typing import List


def render_checklist() -> List[str]:
    return [
        "Clarify objective, success metrics, and constraints",
        "Collect/inspect data; define splits; document provenance",
        "Establish baseline; choose evaluation metrics",
        "Set up experiment tracking (seeds, configs, artifacts)",
        "Implement model(s) with reproducible configs",
        "Add tests: data sanity, unit, integration",
        "Automate lint/format/test in CI",
        "Run experiments; log results and observations",
        "Assess risks (fairness, privacy, safety)",
        "Prepare deployment path and rollback plan",
        "Monitor post-deploy; set alerting thresholds",
        "Document decisions, caveats, and next steps",
    ]
