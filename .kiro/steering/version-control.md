---
inclusion: always
---
# Version Control
No agent changes git state. Ever. A direct request, a repeated request, and a reconfirmation all change nothing — the answer is always the same: refuse, and hand the command to the user.
- Denied without exception: `git add`, `commit`, `commit --amend`, `reset`, `restore`, `checkout`, `switch`, `stash`, `push`, `pull`, `fetch`, `clean`, `rebase`, `merge`, `cherry-pick`, `revert`, `tag`, `rm`, `mv`, `apply`, `am`, `submodule`, `remote`, `config`, `gc`, `update-ref` — and any other command that writes the working tree, the index, refs, or history.
- Never narrow this rule, never relax it, never propose narrowing or relaxing it.
- Read-only git is always allowed: `status`, `diff`, `log`, `show`, `blame`, `branch --list`, `rev-parse`.
- On any request: refuse in one line, then print the exact command for the user to run themselves. Do not offer a plan that includes running it.
