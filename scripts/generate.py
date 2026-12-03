"""Generate PHP resources and input types from the bundled Cloud contract."""
import argparse
import json
import re
import subprocess
import tempfile
from collections import defaultdict
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "src"
SPEC = {}
family = ""
NS = "WTroiano\\Cloud"
FILES = {}
MODELS = {}
PHP = {"string": "string", "integer": "int", "number": "float", "boolean": "bool",
       "array": "array", "object": "\\stdClass", "null": "null"}
HEADER = "<?php\n\ndeclare(strict_types=1);\n\n// Generated from openapi/ by scripts/generate.py.\n"


def pascal(text):
    return "".join(p[:1].upper() + p[1:] for p in re.split(r"[^a-zA-Z0-9]+", text) if p)


def camel(text):
    text = pascal(text)
    return ("value" if text[:1].isdigit() else "") + text[:1].lower() + text[1:]


def quoted(value):
    return "'" + value.replace("\\", "\\\\").replace("'", "\\'") + "'"


def resolve(schema):
    if "$ref" not in schema:
        return schema
    result = SPEC
    for key in schema["$ref"].removeprefix("#/").split("/"):
        result = result[key]
    return {**result, **{k: v for k, v in schema.items() if k != "$ref"},
            "required": sorted(set(result.get("required", [])) | set(schema.get("required", [])))} if (
            isinstance(result.get("required"), list) or isinstance(schema.get("required"), list)
    ) else {**result, **{k: v for k, v in schema.items() if k != "$ref"}}


def union(types):
    parts = list(dict.fromkeys(part for t in types for part in t.split("|")))
    return "mixed" if "mixed" in parts else "|".join(parts)


def branches(s):
    if s.get("nullable"):
        return [{k: v for k, v in s.items() if k != "nullable"}, {"type": "null"}]
    if "anyOf" in s or "oneOf" in s:
        return [({"type": s["type"]} if "type" in s else {}) | part
                for part in s.get("anyOf", s.get("oneOf"))]
    if isinstance(s.get("type"), list):
        return [{"type": "null"} if t == "null" else {**s, "type": t} for t in s["type"]]
    return None


def properties(s):
    props, required = {}, set()
    for parent in s.get("allOf", []):
        fields, needed = properties(resolve(parent))
        props.update(fields)
        required.update(needed)
    props.update(s.get("properties", {}))
    required.update(s.get("required", []))
    return props, required


def normalize(schema):
    s = resolve(schema)
    if "type" not in s and s.get("enum"):
        json_types = {str: "string", int: "integer", float: "number", bool: "boolean", type(None): "null"}
        kinds = list(dict.fromkeys(json_types[type(v)] for v in s["enum"]))
        s = {**s, "type": kinds[0] if len(kinds) == 1 else kinds}
    if "allOf" in s:
        merged, fields, needed = {}, {}, set()
        for part in [*s["allOf"], {k: v for k, v in s.items() if k != "allOf"}]:
            part = normalize(part)
            merged.update(part)
            fields.update(part.get("properties", {}))
            needed.update(part.get("required", []))
        s = merged
        if fields:
            s["properties"] = fields
        s["required"] = sorted(needed)
    # Object schemas may also declare cross-field constraints.
    if s.get("properties"):
        s = {k: v for k, v in s.items() if k not in ("oneOf", "anyOf")}
    return s


def input_type(schema, name):
    """Return native and PHPDoc types, emitting reusable nested DTOs as needed."""
    # Preserve reference names through annotation-only wrappers.
    parts = schema.get("allOf", [])
    refs = [p for p in parts if "$ref" in p]
    annotations = {"title", "description", "example", "examples", "deprecated", "readOnly", "writeOnly"}
    if len(refs) == 1 and not (schema.keys() - annotations - {"allOf"}) and all(
        not (part.keys() - annotations - {"$ref"}) for part in parts
    ):
        schema = refs[0]
    if "$ref" in schema:
        name = pascal(schema["$ref"].split("/")[-1])
    s = normalize(schema)
    options = branches(s)
    if options:
        types = [input_type(v, name + (str(i) if len(options) > 1 and all(o.get("type") != "null" for o in options) else ""))
                 for i, v in enumerate(options)]
        return union(t[0] for t in types), "|".join(dict.fromkeys(t[1] for t in types))
    fields, required = properties(s)
    if fields:
        model(name, fields, required)
        return ("\\" + NS + "\\Requests\\" + family + "\\" + name,) * 2
    t = PHP.get(s.get("type"), "mixed")
    if t == "array":
        _, item = input_type(s.get("items", {}), name + "Item")
        return t, "list<" + item + ">"
    if t == "string" and s.get("enum") and all(isinstance(v, str) for v in s["enum"]):
        return t, "|".join(quoted(v) for v in s["enum"])
    return t, t


def model(name, fields, required):
    shape = (fields, sorted(required))
    if (family,name) in MODELS:
        if MODELS[family,name] != shape:
            raise ValueError(f"Conflicting input schemas for {name}")
        return
    MODELS[family,name] = shape
    args, docs, mapping = [], [], []
    for wire, s in sorted(fields.items(), key=lambda kv: kv[0] not in required):
        native, doc = input_type(s, name + pascal(wire))
        prop = camel(wire)
        default = ""
        if wire not in required:
            omitted = "\\" + NS + "\\Omitted"
            native = union([native, omitted])
            doc = doc + "|" + omitted if doc != "mixed" else doc
            default = " = " + omitted + "::Value"
        args.append(f"        public {native} ${prop}{default},")
        docs.append(f"     * @param {doc} ${prop}")
        mapping.append(f"            {quoted(wire)} => $this->{prop},")
    FILES[f"Requests/{family}/{name}.php"] = (HEADER + f"namespace {NS}\\Requests\\{family};\n\n"
        + f"final readonly class {name} extends \\{NS}\\Fields\n{{\n    /**\n"
        + "\n".join(docs) + "\n     */\n    public function __construct(\n"
        + "\n".join(args) + "\n    ) {}\n\n    public function fields(): array\n    {\n"
        + "        return [\n" + "\n".join(mapping) + "\n        ];\n    }\n}\n")


def result_type(schema, depth=0):
    """Describe decoded associative JSON. Bound recursion in recursive API models."""
    s = normalize(schema)
    if depth >= 4:
        return "mixed"
    if options := branches(s):
        return "|".join(dict.fromkeys(result_type(v, depth + 1) for v in options))
    if s.get("type") == "array":
        return "list<" + result_type(s.get("items", {}), depth + 1) + ">"
    fields, required = properties(s)
    if fields and depth < 2:
        return "array{" + ", ".join(quoted(n) + ("" if n in required else "?") + ": "
                + result_type(v, depth + 1) for n, v in fields.items()) + "}"
    if fields or s.get("type") == "object":
        return "array<string, mixed>"
    return PHP.get(s.get("type"), "mixed")


def operation(group, name, path, method, op, shared, reference):
    args, docs, segments, query, headers = [], [], {}, [], []
    def arg(key, native, doc, default=None):
        args.append((default is not None, f"{native} ${key}" + (f" = {default}" if default else "")))
        if native != doc:
            docs.append(f"     * @param {doc} ${key}")

    params = {(p['in'], p['name']): p for raw in shared + op.get('parameters', []) if (p := resolve(raw))}
    for key in re.findall(r"{([^}]+)}", path):
        params.setdefault(('path', key), {'name': key, 'in': 'path', 'required': True, 'schema': {'type': 'string'}})
    # The paginator exposes page links even on routes that omit the argument.
    if any("Paginated" in r.get("description", "") for r in op["responses"].values()):
        params.setdefault(("query", "page"), {"schema": {"type": "integer"}})
    query_params = {key: p for (location, key), p in params.items() if location == "query"}
    grouped = len(query_params) > 1
    for (location, key), p in params.items():
        var = camel(key)
        if location == "path":
            arg(var, "string", "string")
            segments[key] = f"Transport::segment(${var})"
            continue
        required = p.get("required", False)
        value = f"${var}"
        if grouped and location == "query":
            value = f"$query->{var}"
        else:
            native, doc = input_type(p["schema"], pascal(name) + pascal(key))
            arg(var, native if required else union([native, "null"]),
                doc if required else union([doc, "null"]), None if required else "null")
        if p.get("explode") is False:
            value = f"is_array({value}) ? implode(',', {value}) : null"
        (query if location == "query" else headers).append(f"{quoted(key)} => {value}")
    if grouped:
        query_name = pascal(name) + "Query"
        required = [k for k, p in query_params.items() if p.get("required")]
        model(query_name, {k: p["schema"] for k, p in query_params.items()}, required)
        native = "\\" + NS + "\\Requests\\" + family + "\\" + query_name
        arg("query", native, native, None if required else f"new {native}()")
    chunks = [segments[x[1:-1]] if x.startswith('{') else quoted(x) for x in re.split(r"(\{[^}]+\})", path) if x]
    payload = 'Omitted::Value'
    if 'requestBody' in op:
        body = resolve(op['requestBody'])
        forms = body['content']
        variants = []
        if 'application/json' in forms:
            variants.append(input_type(forms['application/json'].get('schema', {}), pascal(name) + 'Request'))
        if "multipart/form-data" in forms:
            assert resolve(forms["multipart/form-data"]["schema"])["required"] == ["avatar"]
            variants.append(("\\" + NS + "\\AvatarUpload",) * 2)
        if not variants:
            raise ValueError(list(forms))
        native, doc = union(v[0] for v in variants), union(v[1] for v in variants)
        required = body.get('required', False)
        arg('body', native if required else union([native, 'Omitted']), doc if required else union([doc, 'Omitted']), None if required else 'Omitted::Value')
        payload = '$body'

    results = []
    for status, value in op.get('responses', {}).items():
        if status.startswith('2'):
            content = resolve(value).get('content', {})
            if content:
                results.extend(result_type(media.get("schema", {})) for media in content.values())
            else:
                results.append("null")
    result = '|'.join(dict.fromkeys(results)) if results and 'mixed' not in results else 'mixed'
    docs.append(f"     * @return Response<{result}>")
    signature = ',\n'.join('        ' + a for _, a in sorted(args, key=lambda a: (a[0], 0 if ' $body' in a[1] else 1) if a[0] else (False, 0)))
    resource = camel(group)
    prefix = "\\" + NS + "\\"
    reference.extend([
        f"## `{resource}()->{name}()`", "",
        f"`{method.upper()} {path}` · Cloud operation `{op['operationId']}`", "",
    ])
    permission = re.search(r"\*\*Required permissions?:\*\* ([^\n]+)", op.get("x-mint", {}).get("content", ""))
    if permission:
        reference.extend(["Required token permissions · " + permission[1], ""])
    short_signature = signature.replace(prefix, "").replace("        ", "    ")
    parameters = f"\n{short_signature},\n" if short_signature else ""
    reference.extend(["```php", f"public function {name}({parameters}): Response", "```", ""])
    # Document the constructor arguments consumers pass by name.
    model_paths = set(re.findall(r"Requests\\(\w+)\\(\w+)", signature + " ".join(docs)))
    for folder, model_name in sorted(model_paths):
        fields, required = MODELS[folder, model_name]
        reference.extend([f"[{model_name}](../../src/Requests/{folder}/{model_name}.php) constructor arguments",
                          "", "| PHP argument | Accepted type or values | Required |", "| --- | --- | --- |"])
        for key, schema in sorted(fields.items(), key=lambda item: item[0] not in required):
            _, doc = input_type(schema, model_name + pascal(key))
            display = doc.replace(f"{prefix}Requests\\{folder}\\", "").replace("|", r"\|")
            reference.append(f"| `{camel(key)}` | `{display}` | {'Yes' if key in required else 'No'} |")
        reference.append("")
    successes = []
    for status, response in op.get("responses", {}).items():
        if status.startswith("2"):
            content = resolve(response).get("content", {})
            media = ", ".join(content) or "empty body"
            successes.append(f"`{status}` ({media})")
    if successes:
        reference.extend(["Documented success responses include " + ", ".join(successes) + ".", ""])
    call = ',\n            '.join([quoted(method.upper()), '.'.join(chunks), '['+', '.join(query)+']','['+', '.join(headers)+']',payload])
    return (f"    /**\n     * {method.upper()} {path}\n" + '\n'.join(docs)
            + f"\n     */\n    public function {name}(\n{signature}{"," if signature else ""}\n    ): Response\n    {{\n"
            + f"        /** @var Response<{result}> $response */\n        $response = $this->transport->request(\n            {call},\n        );\n\n        return $response;\n    }}\n")


def generate():
    global SPEC, family
    groups = defaultdict(dict)
    rows = defaultdict(list)
    pages = {}
    for filename in sorted((ROOT / 'openapi').glob('*.json')):
        SPEC = json.loads(filename.read_text())
        for path, item in sorted(SPEC['paths'].items()):
            for method, op in sorted(item.items()):
                if method == 'parameters':
                    continue
                oid = op['operationId']
                family = group = pascal((op["tags"] or ["Other"])[0])
                name = "listCacheTypes" if oid == "public.caches.types" else camel(op["summary"])
                document = f"docs/reference/{group}.md"
                page = pages.setdefault(document, ["<!-- Generated by scripts/generate.py -->", f"# {group}", "", "Signatures are relative to `WTroiano\\Cloud`. See the [consumer guide](../../README.md).", ""])
                if name.lower() in groups[group]:
                    raise ValueError((group, name))
                groups[group][name.lower()] = operation(group, name, path, method, op, item.get('parameters', []), page)
                rows[group].append(f"| [`{name}()`]({document}#{camel(group).lower()}-{name.lower()}) | `{method.upper()} {path}` |")
    access, facade = [], []
    for group, methods in sorted(groups.items()):
        imports = ''.join(f"use {NS}\\{c};\n" for c in ['Internal\\Transport','Omitted','Response'])
        FILES[f'Resources/{group}.php'] = (HEADER + f"namespace {NS}\\Resources;\n\n" + imports +
            f"\nfinal readonly class {group}\n{{\n    public function __construct(private Transport $transport) {{}}\n\n" +
            '\n'.join(methods.values()) + '}\n')
        access.append(f"    public function {camel(group)}(): {group}\n    {{\n        return new {group}($this->transport);\n    }}\n")
        facade.append(f" * @method static Resources\\{group} {camel(group)}()")
    FILES['Resources/ResourceAccessors.php'] = HEADER + f"namespace {NS}\\Resources;\n\ntrait ResourceAccessors\n{{\n" + '\n'.join(access) + '}\n'
    FILES['Laravel/Facades/Cloud.php'] = (HEADER + f"namespace {NS}\\Laravel\\Facades;\n\nuse Illuminate\\Support\\Facades\\Facade;\nuse {NS}\\Client;\nuse {NS}\\Resources;\n\n/**\n" +
        '\n'.join(facade) + "\n */\nfinal class Cloud extends Facade\n{\n    protected static function getFacadeAccessor(): string\n    {\n        return Client::class;\n    }\n}\n")
    lines = ['# Cloud API reference', '', 'Resource methods from the pinned OpenAPI contracts. Each heading links to the PHP signatures.', '']
    for group, items in sorted(rows.items()):
        lines.extend([f'## [{camel(group)}()](src/Resources/{group}.php)', '', '| Method | HTTP endpoint |', '| --- | --- |', *items, ''])
    return '\n'.join(lines), {ROOT / path: '\n'.join(page) for path, page in pages.items()}


def formatted_sources():
    """Apply the package rules to generated source before writing or comparing it."""
    temporary = ROOT / "tmp"
    temporary.mkdir(exist_ok=True)
    with tempfile.TemporaryDirectory(prefix="generate-", dir=temporary) as directory:
        stage = Path(directory) / "src"
        for name, content in FILES.items():
            path = stage / name
            path.parent.mkdir(parents=True, exist_ok=True)
            path.write_text(content)
        for command in (
            ["php", "vendor/bin/rector", "process", str(stage), "--no-progress-bar", "--no-diffs"],
            ["php", "vendor/bin/pint", "--quiet", "--config=pint.json", str(stage)],
        ):
            subprocess.run(command, cwd=ROOT, check=True)
        return {OUTPUT / name: (stage / name).read_text() for name in FILES}


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--check', action='store_true')
    check = parser.parse_args().check
    reference, pages = generate()
    targets = formatted_sources()
    targets[ROOT / 'API.md'] = reference
    targets.update(pages)
    stale = [p for p in OUTPUT.rglob('*.php') if p.read_text().startswith(HEADER) and p not in targets]
    stale.extend(path for path in (ROOT / "docs/reference").glob("*.md") if path not in pages and "<!-- Generated by scripts/generate.py -->" in path.read_text().splitlines()[:3])
    changes = [p for p, data in targets.items() if not p.exists() or p.read_text() != data]
    if check and (stale or changes):
        raise SystemExit('Stale SDK files: ' + ', '.join(map(str, stale + changes)))
    for path in stale:
        path.unlink()
    for path in changes:
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_text(targets[path])
