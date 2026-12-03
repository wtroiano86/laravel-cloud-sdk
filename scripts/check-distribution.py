"""Package, inspect and install the exact Composer archive in a clean consumer."""
import argparse
import hashlib
import json
import os
import shutil
import subprocess
import tempfile
from pathlib import Path
from zipfile import ZipFile

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument("--artifact", type=Path, help="Inspect and install an existing ZIP.")
parser.add_argument("--version", default="dev-candidate", help="Composer version for the local artifact.")
args = parser.parse_args()

root = Path(__file__).resolve().parents[1]
scratch = os.getenv("SDK_SCRATCH_DIR")
if scratch is None and Path("/mnt/ai-annex").is_dir():
    scratch = "/mnt/ai-annex/codex-scratch"
with tempfile.TemporaryDirectory(prefix="cloud-sdk-", dir=scratch) as temporary:
    consumer = Path(temporary)
    if args.artifact:
        artifact = args.artifact.resolve(strict=True)
    else:
        subprocess.run(["composer", "archive", "--format=zip", "--file=laravel-cloud-sdk",
                        f"--dir={consumer}", "--no-interaction"], cwd=root, check=True)
        artifact = consumer / "laravel-cloud-sdk.zip"
    with ZipFile(artifact) as archive:
        shipped = {entry.filename for entry in archive.infolist() if not entry.is_dir()}
        expected = {"README.md", "API.md", "composer.json", "LICENSE", "CHANGELOG.md"}
        for folder in ("src", "config", "docs", "openapi"):
            expected.update(p.relative_to(root).as_posix() for p in (root / folder).rglob("*") if p.is_file())
        if shipped != expected:
            raise SystemExit(f"Missing: {sorted(expected - shipped)}; unexpected: {sorted(shipped - expected)}")
        for name in sorted(expected):
            if archive.read(name) != (root / name).read_bytes():
                raise SystemExit(f"Archive file differs from the candidate: {name}")
        package = json.loads(archive.read("composer.json"))
    digest = hashlib.sha1(artifact.read_bytes()).hexdigest()
    package.update(version=args.version, dist={"type": "zip", "url": artifact.as_uri(),
                                                  "reference": digest, "shasum": digest})
    (consumer / "composer.json").write_text(json.dumps({
        "repositories": [{"type": "package", "package": package}],
        "require": {"guzzlehttp/guzzle": "8.6.2"},
    }))
    subprocess.run(["composer", "install", "--no-cache", "--no-interaction", "--no-dev"], cwd=consumer, check=True)
    subprocess.run(["composer", "require", f"{package['name']}:{args.version}", "--no-cache", "--no-interaction"],
                   cwd=consumer, check=True)
    shutil.copy(root / "scripts/consumer.php", consumer)
    subprocess.run(["php", "consumer.php"], cwd=consumer, check=True)
    print(f"Verified {len(expected)} archive files and standalone consumer.")
    subprocess.run(["composer", "require", "laravel/framework:^13.0", "--no-interaction"], cwd=consumer, check=True)
    (consumer / "bootstrap/cache").mkdir(parents=True)
    shutil.copy(root / "scripts/laravel-consumer.php", consumer)
    subprocess.run(["php", "laravel-consumer.php"], cwd=consumer, check=True)
    print("Verified package discovery, token configuration and facade resolution in Laravel 13.")
