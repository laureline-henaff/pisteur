"""Vérifie les dépendances directes dans la base publique des avis GitHub."""

import json
import os
import re
import subprocess
from pathlib import Path

from check_actions import ACTION, WORKFLOW, github_api
from versions import library_versions


def installed_dependencies():
    jquery, migrate, jquery_mobile, detect = library_versions()
    yield "npm", "jquery", jquery
    yield "npm", "jquery-migrate", migrate
    yield "npm", "jquery-mobile", jquery_mobile
    yield "composer", "mobiledetect/mobiledetectlib", detect

    workflow = WORKFLOW.read_text(encoding="utf-8")
    actions = dict.fromkeys(match.groups()[1:] for match in ACTION.finditer(workflow))
    for package, sha, version in actions:
        if not re.fullmatch(r"\d+\.\d+\.\d+", version):
            raise ValueError(f"{package} doit indiquer une version complète à côté du SHA.")
        if github_api(f"repos/{package}/commits/v{version}", "--jq", ".sha") != sha:
            raise ValueError(f"Le SHA épinglé de {package} ne correspond pas à v{version}.")
        yield "actions", package, version


def advisories(ecosystem, package, version):
    results = github_api(
        "advisories",
        "--method", "GET",
        "--paginate", "--slurp",
        "-f", "type=reviewed",
        "-f", f"ecosystem={ecosystem}",
        "-f", f"affects={package}@{version}",
    )
    return [advisory for page in json.loads(results) for advisory in page
            if advisory["withdrawn_at"] is None]


def security_report(include_details):
    rows = []
    checked = 0
    for ecosystem, package, version in installed_dependencies():
        for advisory in advisories(ecosystem, package, version):
            identifier = advisory["ghsa_id"]
            rows.append(f"| {package} | {version} | {advisory['severity']} | "
                        f"[{identifier}](https://github.com/advisories/{identifier}) |")
        checked += 1

    lines = [f"Dépendances directes vérifiées dans la base GitHub Advisory Database ({checked}).", ""]
    if rows:
        lines.append(f"Avis correspondant aux versions vérifiées ({len(rows)}).")
        if include_details:
            lines.extend(["", "| Dépendance | Version | Sévérité | Avis |", "| --- | --- | --- | --- |", *rows])
    else:
        lines.append("Aucun avis publié correspondant aux versions vérifiées.")
    return lines


if __name__ == "__main__":
    with Path(os.environ["GITHUB_STEP_SUMMARY"]).open("a", encoding="utf-8") as summary:
        summary.write("\n## Avis de sécurité\n\n")
        try:
            include_details = os.environ.get("PISTEUR_SECURITY_SUMMARY_ONLY") != "true"
            summary.write("\n".join(security_report(include_details)) + "\n")
        except (OSError, ValueError, subprocess.SubprocessError) as error:
            summary.write("Vérification indisponible. Consultez le journal de l’étape.\n")
            raise SystemExit(f"Échec de la vérification des avis de sécurité. {error}") from error
