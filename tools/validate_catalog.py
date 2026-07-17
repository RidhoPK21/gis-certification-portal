#!/usr/bin/env python3
"""Static validation for database/seeders/data/schemes.json."""
from __future__ import annotations
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CATALOG = ROOT / "database/seeders/data/schemes.json"
CODE_RE = re.compile(r"^[a-z][a-z0-9_]*$")


def fail(errors: list[str], message: str) -> None:
    errors.append(message)


def main() -> int:
    data = json.loads(CATALOG.read_text(encoding="utf-8"))
    errors: list[str] = []
    scheme_codes: set[str] = set()
    scheme_slugs: set[str] = set()
    totals = {"schemes": len(data), "sections": 0, "fields": 0, "documents": 0}

    for scheme in data:
        code = scheme.get("code", "")
        slug = scheme.get("slug", "")
        if not code or code in scheme_codes:
            fail(errors, f"Duplicate/missing scheme code: {code!r}")
        scheme_codes.add(code)
        if not slug or slug in scheme_slugs:
            fail(errors, f"Duplicate/missing scheme slug: {slug!r}")
        scheme_slugs.add(slug)

        field_codes: set[str] = set()
        option_values: dict[str, set[str]] = {}
        section_codes: set[str] = set()
        for section in scheme.get("sections", []):
            totals["sections"] += 1
            section_code = section.get("code", "")
            if not CODE_RE.match(section_code) or section_code in section_codes:
                fail(errors, f"{code}: invalid/duplicate section code {section_code!r}")
            section_codes.add(section_code)
            for field in section.get("fields", []):
                totals["fields"] += 1
                field_code = field.get("code", "")
                if not CODE_RE.match(field_code):
                    fail(errors, f"{code}: invalid field code {field_code!r}")
                if field_code in field_codes:
                    fail(errors, f"{code}: duplicate field code {field_code!r}")
                field_codes.add(field_code)
                values: set[str] = set()
                for option in field.get("options", []):
                    value = str(option.get("value", ""))
                    if not value or value in values:
                        fail(errors, f"{code}.{field_code}: duplicate/missing option {value!r}")
                    values.add(value)
                option_values[field_code] = values

        document_codes: set[str] = set()
        for document in scheme.get("documents", []):
            totals["documents"] += 1
            document_code = document.get("code", "")
            if not CODE_RE.match(document_code):
                fail(errors, f"{code}: invalid document code {document_code!r}")
            if document_code in document_codes:
                fail(errors, f"{code}: duplicate document code {document_code!r}")
            document_codes.add(document_code)

        for container_name, items in (
            ("field", [f for s in scheme.get("sections", []) for f in s.get("fields", [])]),
            ("document", scheme.get("documents", [])),
        ):
            for item in items:
                rule = item.get("condition") or item.get("condition_rule")
                if not rule:
                    continue
                ref = rule.get("field")
                if ref not in field_codes:
                    fail(errors, f"{code}.{item.get('code')}: {container_name} condition references missing field {ref!r}")
                expected = rule.get("value")
                if ref in option_values and option_values[ref] and expected is not None:
                    expected_values = expected if isinstance(expected, list) else [expected]
                    for value in expected_values:
                        if str(value) not in option_values[ref]:
                            fail(errors, f"{code}.{item.get('code')}: condition value {value!r} is not an option of {ref}")

    print(json.dumps(totals, indent=2))
    if errors:
        print("CATALOG INVALID", file=sys.stderr)
        for error in errors:
            print(f"- {error}", file=sys.stderr)
        return 1
    print("CATALOG VALID")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
