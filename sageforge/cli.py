import pathlib
import sys
import textwrap
from typing import Optional

import rich
import typer
from rich.console import Console
from rich.panel import Panel
from rich.syntax import Syntax
from rich.table import Table

from . import __version__
from .scaffold import scaffold_project
from .checklist import render_checklist

app = typer.Typer(help="Sageforge: handy CLI helpers for AI/ML and software engineers")
console = Console()


def version_callback(value: bool):
    if value:
        console.print(f"Sageforge version: {__version__}")
        raise typer.Exit()


@app.callback()
def main(
    ctx: typer.Context,
    version: Optional[bool] = typer.Option(
        None, "--version", callback=version_callback, is_eager=True, help="Show version"
    ),
):
    ctx.ensure_object(dict)


@app.command()
def scaffold(
    name: str = typer.Argument(..., help="Name for the new project/package"),
    target: pathlib.Path = typer.Option(
        pathlib.Path("."), "--target", "-t", help="Directory to create the project in"
    ),
    template: str = typer.Option(
        "ml-experiment",
        "--template",
        "-T",
        help="Template to use (ml-experiment, service, agent-protocol)",
    ),
    force: bool = typer.Option(
        False, "--force", "-f", help="Overwrite target if it exists"
    ),
):
    """Scaffold a new project from templates."""
    try:
        scaffold_project(name=name, target=target, template=template, force=force)
        console.print(Panel.fit(f"Created project [bold]{name}[/bold] in {target.resolve()}"))
    except Exception as exc:  # pragma: no cover - surface to user
        console.print(f"[red]Error:[/red] {exc}")
        raise typer.Exit(code=1)


@app.command()
def checklist(
    format: str = typer.Option(
        "markdown", "--format", "-f", help="Output format: markdown or table"
    )
):
    """Print a concise AI/ML project checklist."""
    items = render_checklist()

    if format == "markdown":
        md = "\n".join(["- [ ] " + item for item in items])
        console.print(md)
    elif format == "table":
        table = Table(title="AI/ML Project Checklist")
        table.add_column("Item")
        for item in items:
            table.add_row(item)
        console.print(table)
    else:
        console.print("Format must be markdown or table")
        raise typer.Exit(code=1)


@app.command()
def template(name: str = typer.Argument(..., help="Template name")):
    """Preview a template file."""
    templates_dir = pathlib.Path(__file__).parent / "templates"
    path = templates_dir / f"{name}.md.j2"
    if not path.exists():
        console.print(f"Template not found: {name}")
        raise typer.Exit(code=1)
    content = path.read_text()
    syntax = Syntax(content, "jinja", theme="monokai", line_numbers=True)
    console.print(syntax)


if __name__ == "__main__":
    app()
