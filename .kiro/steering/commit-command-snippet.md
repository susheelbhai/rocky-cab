---
inclusion: always
---
# Commit Command Snippet
When the user's prompt says "commit", the agent runs nothing. It reads `git status` and `git diff` (read-only) to write a specific commit message, then prints the block below in one fenced `bash` code block for the user to copy and run. Replace `<relevant message>` with that message.
```bash
git add .
git commit -m "<relevant message>"
git push
```
- Never execute any line of this block.
- Print the whole block every time, even if only part of it applies. The user removes lines they do not need.
- The commit message is one line, imperative, and describes the actual diff.
- This rule does not narrow or relax `version-control.md`.
