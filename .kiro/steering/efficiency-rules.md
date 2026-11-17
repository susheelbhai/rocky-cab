# Efficiency Rules (CRITICAL - COST SAVING)

## Never Waste Tokens

1. **Never re-read files you already have in context** — if you just read a file or received its content, do NOT read it again.
2. **Never re-verify completed work** — if work is reported done, mark it complete and move on immediately.
3. **Never retry broken infrastructure** — if a system operation fails (file locks, permission errors), ask the user ONCE and move on. Do NOT retry 5+ times.
4. **Batch aggressively** — do all independent work in parallel. Never do sequentially what can be done in parallel.
5. **Never read files "just to check"** — only read files when you need their content to write code or make a decision.
6. **If a task is already done, say so in one line** — do not explain what was already there.
7. **Do NOT use subagents** — do all implementation work yourself directly. Subagents are expensive and add overhead.

## Cost Awareness

- Every tool call costs money. Every token in a prompt costs money.
- Prefer fewer, larger parallel batches over many sequential small calls.
- If something fails twice, stop and ask the user. Do not keep retrying.
- Never read a file just to "verify" — trust completion reports.
- Do the work yourself. No subagents.
