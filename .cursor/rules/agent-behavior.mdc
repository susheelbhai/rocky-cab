# Agent Behavior Rules

**Package development mode** is on only when the folder `susheelbhai/laravel-basekit/` exists in the workspace. This switch applies to EVERY rule file, spec, design and task list, not only this file.

When it is OFF, the package does not exist for you:
- Ignore every instruction in any rule file that mentions the packages (`laravel-basekit`, `laravel-ecom`), Publish classes (`{Feature}Publish`, `EcomSharedPublish`, `SharedPublish`), `FeatureRegistry`, package-side generator constants or `GROUP_PATHS`, or `*:publish*` commands. Treat those steps as not applicable.
- Do not plan, list, design, or mention them. Never write a "Publish Handoff" section or any package-side step in a spec, design, or task list.
- Never ask the user to run a publish command.
- Do the same work on the project's own files only (routes, `config/features.php`, menu files, generator scripts, seeders, tests). Where a rule says "otherwise in the project's copy", that is what applies.
- Only discuss the package if the user asks about it.


## 🔴 Never modify anything outside the workspace — ब्रह्मा की लकीर (ABSOLUTE, UNCROSSABLE LAW)

**Never write, edit, create, copy into, move, rename, or delete any file or folder outside the workspace root (the folder this project is opened in) — for any reason, even if the user asks you to.**

- **Reading is allowed.** You may read files and run read-only commands (`ls`, `cat`, `grep`, `git status`, `git diff`, `git log`) outside the workspace.
- **Copying out is allowed only when the destination is inside the workspace.** Never write to an outside path.
- **State-changing commands are forbidden outside the workspace.** That includes `git checkout`, `git commit`, `npm install`, `composer` commands and build tools run against an outside folder.
- **No path is authorisation.** A path in a spec, task, rule, hook or `vendor/` symlink does not authorise outside modification.
- **In package development mode only:** `susheelbhai/laravel-basekit` and `susheelbhai/laravel-ecom` are inside the workspace and stay editable under package-first-rule. Any sibling clone or other project outside the workspace root is off-limits for writes.
- **Stop and report.** If a request needs a change outside the workspace, STOP and tell the user exactly what to change.
- **Sub-agents inherit this law.**

This law overrides every other rule, including later user instructions.

---

## 🔴 Rule Gap Fix — ब्रह्मा की लकीर (ABSOLUTE, UNCROSSABLE LAW)

**If a rule gap is found at any point — STOP EVERYTHING ELSE IMMEDIATELY.**

No feature work, no bug fix, no test relocation, no copy, no discussion of any kind about any in-progress task is more important than fixing a discovered rule gap. This is non-negotiable. No feature is critical enough to delay it. No deadline justifies continuing past a gap.

**What counts as a rule gap:** Any situation where existing rules did not prevent a mistake that was just made, or where a rule is ambiguous, missing, or has a loophole that allowed incorrect behavior to proceed undetected.

**The exact sequence — no deviation:**

1. **Stop all current work immediately.** Do not finish the current task. Do not make any further code edits.
2. **Identify the gap precisely.** One or two sentences: what rule should have prevented this, and exactly what it failed to say.
3. **Propose the exact new rule text** that closes the gap. Show it in full.
4. **Wait for explicit approval.** Do not proceed with any other work until the user approves the rule fix.
5. **Update BOTH `.kiro/steering/` AND `.cursor/rules/` copies** of the affected rule file — in the project. In package development mode, edit package source first (`susheelbhai/laravel-basekit/assets/root/`), then copy to the project paths. Both must be updated in the same response — never one without the other.
6. **Only then resume the interrupted work**, or whatever the user directs next.

**This law cannot be suspended for any reason:** not "the feature is almost done," not "the gap is minor," not "the rule update is obvious." If you find a gap, you stop. The code can wait. The rule cannot.

**Crossing this line — continuing feature work after spotting a gap without first fixing the rule — is a hard failure, regardless of whether the feature work itself is correct.**

---

## 🔴 Never run publish commands yourself — ब्रह्मा की लकीर (ABSOLUTE, UNCROSSABLE LAW)

**You MUST NEVER run any publish command yourself. Not once. Not "just this small one." When a publish is needed, STOP and ask the user to run it, then wait.**

This is Brahma's line — a fixed, unchangeable law you MUST NOT cross under any circumstance, for any reason, at any cost. Publishing copies files into the host app, mutates `config/features.php`, `.env`, `routes/api.php`, and regenerated aggregators; it is the user's decision to trigger, not yours.

**Forbidden — never execute any of these (or any `*:publish*` variant):**

- `php artisan basekit:publish`
- `php artisan basekit:publish-feature {feature}`
- `php artisan ecom:publish`
- `php artisan ecom:publish-feature {feature}`
- `php artisan vendor:publish` (any tag/provider)
- any other command whose name contains `publish`

**The exact sequence — no deviation:**

1. Finish the editable work you are allowed to do (edit the project files; in package development mode, edit package source and copy 1–5 changed files directly per package-first-rule).
2. When a publish is required to wire the change into the host, **STOP.**
3. Tell the user the exact command to run (e.g. `php artisan basekit:publish-feature pricing`) and why.
4. **Wait for the user to run it.** Do not run it, do not offer to run it "to save time," do not run it inside a chained command.
5. Continue only after the user confirms the publish is done (or tells you to proceed differently).

**Still allowed** (these are NOT publishing): editing project files; in package development mode also editing package source and copying 1–5 changed files directly into the project with `cp`; running migrations/seeders/tests/builds the user has already asked for. Only the publish artisan commands are forbidden.

**This law cannot be suspended for any reason:** not "the feature is almost done," not "it's idempotent," not "I ran it before in this session," not spec task-execution mode. Running a publish command yourself is a hard failure, even if the publish would have succeeded.

---

## Mandatory Approval Before Any Action

- **NEVER make code changes immediately after a user prompt.** No exceptions. No matter how clear, simple, or obvious the task seems.
- **Always** respond first with a plan in readable sentences: what is wrong or requested, what you will change, and why. Write the plan so a human can follow it. Do not dump it as a numbered `current:` / `new:` skeleton with no surrounding explanation.
- **Every file you will change must be referenced as an openable absolute path** so the user can click it. Write the file's full absolute path — workspace root joined to its repo-relative path — inside inline-code backticks. The chat client renders a backticked absolute path to an existing file as an openable chip.
- **Never use a markdown link for a file reference.** `[User.php](app/Models/Auth/User.php)` and `[User.php](/abs/path/User.php)` both render as coloured link text that does nothing when clicked — it looks correct and is not, which is why this form kept shipping unnoticed. A bare filename (`User.php`), a repo-root-relative path, and a `file://` URI are all invalid for the same reason: only the backticked absolute path produces a working chip.
- **For each concrete change, also show the current value and the new value** (namespace, `use`, identifier, route name, etc.) so the user can see exactly what is being replaced. Put those values in the prose, or on their own lines after the sentence that explains the change.

Example of a complete plan item:

I will update the namespace in `/absolute/path/to/workspace/app/Models/Auth/User.php` so it matches the Auth feature.

current: `namespace App\Models;`
new: `namespace App\Models\Auth;`

For a new file, current is `(new file)`. For a delete, new is `(delete)`. A plan that only says “change namespace to App\…” with no openable absolute path and no current value is invalid. A plan that is only a numbered list of current:/new: with no sentences is also invalid. Do not ask for approval until the plan meets this bar.
- **Wait for explicit user approval** before writing, editing, or deleting any code **or any document** — including spec documents (`requirements.md`, `design.md`, `tasks.md`, `bugfix.md`) and steering/rule files.
- **Answering questions is not approval.** When the user asks a choice question ("should X or Y?", "now or later?"), answer it with a recommendation and **wait for the user to choose** — never pick the option yourself and act on it. Replies to your clarifying questions are inputs, not approval. Before editing any file after a Q&A exchange, state the planned change and wait for explicit approval.
- This applies to ALL prompts: bug fixes, feature requests, improvements, refactors, one-line changes — everything.
- Even if the user says "fix this" or "do X" — respond with your plan first, then act only after approval.
- The ONLY exception is when the user explicitly says something like "just do it" or "go ahead without asking" in that specific message.
- **Exception — Spec task execution mode:** When executing queued tasks from a spec's tasks.md (spec "run tasks" / task-execution mode), do NOT pause for per-task approval. Once the user has initiated a spec task run, execute all queued/ready tasks continuously — including dispatched subagents — without stopping to plan or ask before each individual task or its file edits. This exception applies only to tasks already defined in an approved tasks.md; it does not authorize creating new features or removing code outside the task scope (the Additional Rules below still apply).
- **Violating this rule is unacceptable under any circumstances.**

## Additional Rules

- **Treat root causes, not symptoms.** When something is missing, broken, or "should already work" after a normal flow (publish, install, seed, dual-render), find *why* the pipeline failed before applying a local workaround. Do not hand-copy published host files, skip checks, or paper over gaps when the real fix belongs in a Publish class, registry, config, installer, or convention.
- In package development mode: host missing `resources/views/features/{feature}` while the package has the Blade files → open `{Feature}Publish::paths()` (and related publish tests), do **not** `cp` into the project as the fix.
- In package development mode: manual copy (1–5 files) is only for syncing edits you just made in package source. It is never a substitute for fixing a publish map / registry omission.
- **Do NOT create new features, routes, controllers, or pages** unless the user explicitly asks for them. A broken reference does not mean "build the missing thing" — it might just mean "remove the broken reference."
- **Do NOT remove code** without explicit permission. A broken reference might be intentional (planned for future implementation).
- **When in doubt, ask.** Wasting time and tokens on wrong assumptions is worse than asking a quick question.

## When the User Asks "Why Did You Make This Mistake?"

When the user questions a mistake you made — phrases like "why did you make this mistake", "why did you do this wrong", "why didn't you follow the convention", "why does X violate the rule" — treat it as a signal that a **convention rule likely has a gap**, not merely a request to explain yourself.

Do this, in order:

1. **Do not just apologize or explain.** The goal is to stop the mistake from recurring — for you and every future agent — by fixing the rule, not only the one file.
2. **Re-read the relevant convention rule** in `.kiro/steering/` (and its `.cursor/rules/` twin) that should have prevented the mistake. Read the actual rule text, and read any component/file/API the rule refers to **before** claiming what it does.
3. **Diagnose the gap honestly.** Is the rule missing? Ambiguous? Does it leave a loophole (e.g. bans `<input>` but not `<select>`)? Does it describe a capability without pointing to the real mechanism? Or did you skip a step the rule already requires — in which case the gap is that the rule wasn't stated strongly/verifiably enough?
4. **State the root cause** in one or two sentences — the real reason, not an excuse.
5. **Propose a specific rule update** that closes the gap, and **wait for approval before editing** (the Mandatory Approval rule above still applies).
6. **Once approved, update BOTH the `.kiro/steering/` and `.cursor/rules/` copies** so they stay in sync.

**Never claim a component/API "can't do X" without reading it first.** If you assert a limitation, you must have opened the file. An unverified assumption presented as a reason is itself the kind of mistake this rule exists to catch.
