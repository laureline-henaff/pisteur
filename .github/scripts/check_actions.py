"""Prépare une mise à jour des actions épinglées à un commit."""

import argparse
import re
import subprocess
from pathlib import Path

WORKFLOW = Path(".github/workflows/migrations.yml")
ACTION = re.compile(
    r"(?m)^([ \t]*(?:-[ \t]*)?uses:[ \t]+)([\w.-]+/[\w.-]+)"
    r"@([a-f0-9]{40})[ \t]+#[ \t]+v(\d+(?:\.\d+){0,2})$"
)


def github_api(path, *options):
    return subprocess.check_output(
        ["gh", "api", path, *options], encoding="utf-8", timeout=30
    ).strip()


def version(value):
    return tuple(map(int, value.split(".")))


def prepare(directory):
    workflow = WORKFLOW.read_text(encoding="utf-8")
    releases = {}
    updates = {}

    def replace(match):
        prefix, repo, current_sha, current = match.groups()
        if repo not in releases:
            tag = github_api(f"repos/{repo}/releases/latest", "--jq", ".tag_name")
            if not re.fullmatch(r"v?\d+\.\d+\.\d+", tag):
                raise RuntimeError(f"Version stable inattendue pour {repo} : {tag}")
            sha = github_api(f"repos/{repo}/commits/{tag}", "--jq", ".sha")
            if not re.fullmatch(r"[a-f0-9]{40}", sha):
                raise RuntimeError(f"SHA invalide pour {repo}@{tag}")
            releases[repo] = tag.removeprefix("v"), sha

        latest, sha = releases[repo]
        if sha == current_sha or version(latest) < version(current):
            return match[0]
        updates[(repo, current)] = f"- {repo} : v{current} → v{latest}"
        return f"{prefix}{repo}@{sha} # v{latest}"

    candidate = ACTION.sub(replace, workflow)
    if updates:
        (directory / "migrations.yml").write_text(candidate, encoding="utf-8")
        (directory / "actions.md").write_text(
            "\n".join(updates.values()) + "\n", encoding="utf-8"
        )
    else:
        print("Les actions GitHub épinglées sont à jour.")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("directory", type=Path)
    prepare(parser.parse_args().directory)
