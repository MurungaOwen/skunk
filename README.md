# Sageforge: Agent Protocol scaffolds for AI/Software Engineers

Sageforge is a lightweight scaffolding toolkit that keeps your projects tidy and repeatable. It ships with ready-to-use project scaffolds and a concise checklist you can drop into any repo.

## Quick start

```bash
python -m venv .venv && source .venv/bin/activate
pip install -U pip
pip install -e .  # editable install

sageforge --help
```

## Scaffolds

`sageforge scaffold` creates a ready-to-extend project from templates:

- **ml-experiment**: notebook/data folders, simple `src/main.py`, pinned `requirements.txt`, and a starter README.
- **service**: minimal service app (`src/app.py`), Dockerfile, requirements, and README.
- **agent-protocol**: a protocol-driven multi-agent research/critic workflow demo with a Rich transcript viewer, structured brief generator, and protocol spec.

Examples:

```bash
# ML experiment sandbox
sageforge scaffold my-experiment --target ./sandbox --template ml-experiment

# Minimal service
sageforge scaffold my-service --template service

# Agent protocol demo
sageforge scaffold discovery-protocol --template agent-protocol
```

Each scaffold writes a `sageforge.yaml` with the project name and template used.

## Agent protocol demo

The `agent-protocol` template demonstrates a protocol-driven research/critic loop:
- `src/protocol.py`: protocol/agent primitives and a default research ↔ critic loop.
- `src/run_demo.py`: runs the protocol, prints a Rich transcript, and emits a structured brief.
- `specs/protocol.md`: actors, turns, exit conditions, and output guarantees.
- `requirements.txt`: pins `rich` for the terminal UI.

Run it after scaffolding:

```bash
cd discovery-protocol
python -m venv .venv && source .venv/bin/activate
pip install -r requirements.txt
python src/run_demo.py --topic "LLM evaluation harnesses"
```

Stop words like "ready", "handoff", or "done" end the dialogue; the run finishes with a synthesized brief.

## Checklist helper

```bash
sageforge checklist --format markdown  # or --format table
```

Outputs a concise AI/ML project checklist you can paste into issues or READMEs.

## Repo layout

- `sageforge/` — scaffolding implementation and Jinja templates
- `requirements.txt` — runtime dependencies for editable installs
- `pyproject.toml` — package metadata and entry points

The templates are intentionally minimal—extend them to match your team’s standards.
