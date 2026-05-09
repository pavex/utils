# Agent Guide: Pavex Utils Technical Map

This document provides a high-level overview of the `Pavex\Utils` namespace to help AI agents navigate the codebase and select the correct utility for any given task.

## Architectural Context

- **Namespace:** `Pavex\Utils`
- **Location:** `src/Utils/`
- **Coding Standard:** "Pavex Airy Style" (strictly one blank line after `{` and before `}`).
- **Dependencies:** Extends or wraps `Nette\Utils` for core functionality.

## Utility Index

### Data & Structure
- `Arrays`: Deep access in nested arrays using keys or delimited paths (`get()`, `path()`).
- `Map`: An object-oriented wrapper for associative arrays with `push()` and `add()` methods.
- `Struct`: Recursive object-like structure for array data; returns `null` for unknown properties.
- `Cast`: High-performance object/array conversion and property copying.
- `Record`: Base class for DTO-like objects that can be hydrated from arrays/objects.
- `UnstrictClass`: A simple object that returns `null` for any non-existent property access.

### Logic & Validation
- `FilterVar`: Strict validation (throws `InvalidArgumentException`). Use for `date()`, `email()`, `phone()`, and `positiveUnsignedInteger()`.
- `Random`: Secure `createString()` and bounded `createNumber()` (max 18 digits to prevent overflow).
- `Hash`: URL-safe `short()` hashes, `fileCrc32()`, and `deterministicString()`.

### Content & Strings
- `Strings`: SEO-friendly `keyword()` and `truncatedKeyword()` generation with diacritics handling.
- `CaseConvert`: Conversions between `snake_case`, `camelCase`, and `kebab-case`.
- `Html`: DOM builder (`createDom()`) and high-level helpers (e.g., `picture()`).
- `Format`: Human-friendly output for `filesize()`, `seconds()`, and grammatically correct `rows()` pluralization.

### System & Files
- `Lock`: Simple advisory file-based process locking (`lock()`, `unlock()`, `isLocked()`).
- `FileTimestamp`: Retrieves modification times relative to the server script source.
- `ImageExif`: Basic wrapper for reading EXIF data from images.
- `MobileDetect`: Basic regex-based User-Agent classification.

## Implementation Rules

1. **Braces:** Always maintain the "Airy Style" (blank lines inside class/method boundaries).
2. **Naming:** Use `snake_case` for scalars and parameters; `camelCase` for object instances.
3. **Correctness:** When validating dates, always use `FilterVar::date()` which is backed by `DateTime`.
4. **Testing:** Every change must have a corresponding test in `tests/Unit/`. Add edge cases for `null` or empty inputs.
