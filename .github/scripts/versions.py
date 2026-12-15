"""Synchronise le README ou compare les bibliothèques aux registres publics."""

import argparse
import json
import os
import re
from pathlib import Path
from urllib.request import urlopen


def extract(pattern, content, source):
    match = re.search(pattern, content, re.MULTILINE)
    if match is None:
        raise SystemExit(f"Impossible de lire la version dans {source}.")
    return match[1]


def library_versions():
    mobile_detect = Path("Mobile_Detect.php").read_text(encoding="utf-8")
    detect = extract(r"""^\s*const VERSION\s*=\s*['"]([0-9.]+)['"]""", mobile_detect, "Mobile_Detect.php")
    head = Path("vues/head.php").read_text(encoding="utf-8")
    jquery = extract(r"code\.jquery\.com/jquery-([0-9.]+)\.min\.js", head, "vues/head.php")
    migrate = extract(r"code\.jquery\.com/jquery-migrate-([0-9.]+)\.min\.js", head, "vues/head.php")
    jquery_mobile = extract(
        r"code\.jquery\.com/mobile/[\d.]+/jquery\.mobile-([0-9.]+)\.min\.js", head, "vues/head.php"
    )
    return jquery, migrate, jquery_mobile, detect


def sync_readme():
    workflow = Path(".github/workflows/migrations.yml").read_text(encoding="utf-8")
    # La liste de la matrice est écrite sur une ligne au format JSON, valide en YAML.
    php = json.loads(extract(r"^[ \t]+php:[ \t]*(\[.*\])[ \t]*$", workflow, "migrations.yml"))
    jquery, migrate, jquery_mobile, detect = library_versions()
    versions = (
        ("PHP (CI)", ", ".join(php)),
        ("jQuery", jquery),
        ("jQuery Migrate", migrate),
        ("jQuery Mobile", jquery_mobile),
        ("Mobile Detect", detect),
    )
    start = "<!-- readme-sync:start -->"
    end = "<!-- readme-sync:end -->"
    path = Path("README.md")
    with path.open(encoding="utf-8", newline="") as file:
        readme = file.read()
    if readme.count(start) != 1 or readme.count(end) != 1 or readme.index(start) > readme.index(end):
        raise SystemExit("Vérifiez les deux marqueurs readme-sync dans README.md.")

    before, _, remaining = readme.partition(start)
    _, _, after = remaining.partition(end)
    newline = "\r\n" if remaining.startswith("\r\n") else "\n"
    table = ["| Tool | Version |", "| --- | --- |"]
    table.extend(f"| {name} | `{version}` |" for name, version in versions)
    updated = before + newline.join([start, "", *table, "", end]) + after
    if updated != readme:
        with path.open("w", encoding="utf-8", newline="") as file:
            file.write(updated)


def fetch_json(url):
    with urlopen(url, timeout=20) as response:
        return json.load(response)


def report_latest():
    jquery_used, migrate_used, jquery_mobile_used, detect_used = library_versions()
    jquery = fetch_json("https://registry.npmjs.org/jquery/latest")["version"]
    package = "mobiledetect/mobiledetectlib"
    releases = fetch_json(f"https://repo.packagist.org/p2/{package}.json")["packages"][package]
    stable = [item["version"].lstrip("v") for item in releases
              if re.fullmatch(r"v?\d+\.\d+\.\d+", item["version"])]
    detect = max(stable, key=lambda version: tuple(map(int, version.split("."))))

    with Path(os.environ["GITHUB_STEP_SUMMARY"]).open("a", encoding="utf-8") as summary:
        summary.write(f"""## Bibliothèques à examiner

| Bibliothèque | Version utilisée | Dernière version stable |
| --- | --- | --- |
| jQuery | {jquery_used} | {jquery} |
| jQuery Migrate | {migrate_used} | Branche 3.x pour la compatibilité avec jQuery 3 |
| jQuery Mobile | {jquery_mobile_used} | [Projet arrêté](https://blog.jquery.com/2021/10/07/jquery-maintainers-continue-modernization-initiative-with-deprecation-of-jquery-mobile/) |
| Mobile Detect | {detect_used} | {detect} |

jQuery Mobile utilise jQuery Migrate pour fonctionner avec jQuery 3. Une migration de Mobile Detect nécessite de vérifier le chargement de la classe et la détection dans le contrôleur de connexion.
""")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("commande", choices=("readme", "veille"))
    if parser.parse_args().commande == "readme":
        sync_readme()
    else:
        report_latest()
