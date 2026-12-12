import pathlib
import shutil
import textwrap
from typing import Dict

import yaml

TEMPLATES = {
    "ml-experiment": {
        "README.md": "ml_experiment_readme.md.j2",
        "notebooks/.gitkeep": None,
        "data/.gitkeep": None,
        "src/__init__.py": None,
        "src/main.py": "ml_experiment_main.py.j2",
        "requirements.txt": "ml_experiment_requirements.txt.j2",
    },
    "service": {
        "README.md": "service_readme.md.j2",
        "src/__init__.py": None,
        "src/app.py": "service_app.py.j2",
        "Dockerfile": "service_dockerfile.j2",
        "requirements.txt": "service_requirements.txt.j2",
    },
    "agent-protocol": {
        "README.md": "agent_protocol_readme.md.j2",
        "src/__init__.py": None,
        "src/protocol.py": "agent_protocol_protocol.py.j2",
        "src/run_demo.py": "agent_protocol_run_demo.py.j2",
        "specs/protocol.md": "agent_protocol_spec.md.j2",
        "requirements.txt": "agent_protocol_requirements.txt.j2",
    },
}


def ensure_empty_dir(target: pathlib.Path, force: bool = False):
    if target.exists():
        if force:
            shutil.rmtree(target)
        else:
            if any(target.iterdir()):
                raise ValueError(f"Target directory {target} is not empty. Use --force to overwrite.")
    target.mkdir(parents=True, exist_ok=True)


def render_template(src_path: pathlib.Path, context: Dict[str, str]) -> str:
    from jinja2 import Environment, FileSystemLoader

    env = Environment(loader=FileSystemLoader(str(src_path.parent)))
    template = env.get_template(src_path.name)
    return template.render(**context)


def write_file(path: pathlib.Path, content: str):
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(content)


def scaffold_project(name: str, target: pathlib.Path, template: str, force: bool = False):
    if template not in TEMPLATES:
        raise ValueError(f"Unknown template '{template}'. Options: {', '.join(TEMPLATES)}")

    ensure_empty_dir(target, force=force)

    entries = TEMPLATES[template]
    templates_dir = pathlib.Path(__file__).parent / "templates"
    context = {"project_name": name}

    for rel_path, template_file in entries.items():
        destination = target / rel_path
        if template_file is None:
            write_file(destination, "")
            continue
        source = templates_dir / template_file
        rendered = render_template(source, context)
        write_file(destination, rendered)

    # Write a simple project metadata file
    meta = {"name": name, "template": template}
    meta_path = target / "sageforge.yaml"
    write_file(meta_path, yaml.safe_dump(meta, sort_keys=False))
