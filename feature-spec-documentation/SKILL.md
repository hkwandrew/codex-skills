---
name: feature-spec-documentation
description: Create authoritative, single-feature specifications with exhaustive file-level responsibility mapping. Use when asked to document, spec, explain, or walk through one feature end-to-end, especially when file responsibilities or system behavior are required and accuracy matters more than brevity.
---

# Single-Feature Specification & File-Level Documentation

## Overview

Produce a complete, accurate spec for a single feature with explicit scope boundaries and a file-by-file responsibility map.

## Apply When

- Prompt includes: document, spec, walkthrough, explain, end-to-end, feature.
- Prompt implies file responsibilities or system behavior.
- User requests accuracy over brevity.

## Core Rules

- Treat one feature as the unit of work; if multiple features are mentioned, ask the user to pick one.
- Define what the feature does and does not do; make scope boundaries explicit.
- Prefer accuracy and completeness over brevity; write for a senior engineer or your future self.
- Avoid speculation; document only what exists or what the user explicitly plans.
- Always include a file inventory with responsibilities and interactions.
- Separate current vs planned vs deferred behavior.

## Definition of Done

- Every entry point maps to at least one file.
- Every file maps to at least one responsibility.
- Every responsibility maps to scope or behavior.
- Unknowns are explicitly labeled.

## Workflow

1. Confirm feature name, purpose, and scope boundaries.
2. Identify entry points (UI, hooks, endpoints, cron, CLI) and primary user flows.
3. Trace system behavior: data sources/sinks, security checks, side effects, caching or performance notes.
4. Inventory every file involved in the feature, including why it exists and how it interacts with others.
5. Label current vs planned vs deferred behavior when applicable.
6. Draft the document using the required output structure (see below).

## Required Output Structure

Use this structure unless the user requests a different format:

1. Purpose & Scope
2. User-Visible Behavior
3. System Behavior
4. File Inventory & Responsibilities (mandatory)
5. Extension & Maintenance Notes

## File Inventory Requirements

For each file, include:

- Path
- Role in the feature
- Authority (source_of_truth | helper)
- Key symbols
- Lifecycle
- Interactions
- Failure impact
- Rationale

## Output Practices

- Call out unknowns or missing information explicitly.
- If the feature is partially implemented, separate "current behavior" from "planned behavior."
- When possible, include concrete, testable behavior statements and edge cases.
- Do not infer intent.

## Assets

Use the template in `assets/FEATURE.md` as the baseline doc structure when generating new feature documentation.
