# Rocky Cab

## Deploy (production)

Host: CloudPanel VPS (`{VPS_ID}`). Site user: `{SITE_USER}`. PHP: **{PHP_VERSION}**. App root: `/home/{SITE_USER}/htdocs/rockycab.in`.

No Horizon by default. Queue runs synchronously (`QUEUE_CONNECTION=sync`) unless you enable the database/Redis queue.

Inertia SSR is optional and **per site**. Do not share one SSR Node process across two apps on the same VPS (they compile different page bundles). If another site already uses `127.0.0.1:13714`, give this app its own port (for example `13715`).

From your Mac, log in as root with:

```bash
ssh {SSH_ALIAS}
```

That uses `~/.ssh/config` (`HostName {VPS_ID}.hstgr.cloud`, `User root`, key `~/.ssh/id_ed25519`). One-time, to skip the password:

```bash
ssh-copy-id -i ~/.ssh/id_ed25519.pub {SSH_ALIAS}
```

Enter the root password once. After that, `ssh {SSH_ALIAS}` should log in with no password.

`git push` on your Mac only updates **GitHub**. The VPS must `git pull`. Stay **root** on the VPS — do not `su - {SITE_USER}`. `{SITE_USER}` cannot run `supervisorctl`.

**1. Mac** (after the changes are committed):

```bash
git push
```

Same as `git push origin main` while `main` tracks `origin/main`.

**2. VPS as root** — pull and build:

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && git pull origin main && source ~/.nvm/nvm.sh && npm install && npm run build'
```

Wait until `npm run build` finishes (`vite build && vite build --ssr`) before expecting a new frontend. The SSR bundle lands in `bootstrap/ssr`.

**3. VPS as root** — clear cached config, routes, views, and compiled classes:

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && /usr/bin/php{PHP_VERSION} artisan optimize:clear'
```

**Force pull** — use this when `git pull` fails because files were edited on the server. It discards local changes to **tracked** files and matches GitHub exactly. Untracked files (`.cache/`, `storage/media-library/`, `public/.htaccess`) are left alone.

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && git fetch origin && git reset --hard origin/main && source ~/.nvm/nvm.sh && npm install && npm run build'
```

Do not `git add` untracked files on the server (`.cache/`, `storage/media-library/`, `public/.htaccess`). Those stay on the VPS only. Do not run `git clean` — that would delete them.

## First-Time Server Setup (Git Access)

From your Mac, connect to the VPS:

```bash
ssh {SSH_ALIAS}
```

The VPS pulls from GitHub via an SSH deploy key. Run these once as root:

**1. Generate a deploy key for the `{SITE_USER}` user:**

```bash
sudo -u {SITE_USER} ssh-keygen -t ed25519 -f /home/{SITE_USER}/.ssh/github-rocky-cab -N ""
```

**2. Configure SSH** so `git` uses that key. Create `/home/{SITE_USER}/.ssh/config`:

```bash
sudo -u {SITE_USER} tee /home/{SITE_USER}/.ssh/config <<'EOF'
Host github.com
    HostName github.com
    User git
    IdentityFile ~/.ssh/github-rocky-cab
    IdentitiesOnly yes
EOF
chmod 600 /home/{SITE_USER}/.ssh/config
```

**3. Add the public key to GitHub:**

```bash
cat /home/{SITE_USER}/.ssh/github-rocky-cab.pub
```

Copy the output and add it as a **read-only deploy key** in your repo's **Settings → Deploy keys**. **⚠️ Never add the private key (without `.pub`).**

Example output (copy the entire line):

```
ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIExampleKeyHere... {SITE_USER}@hostname
```

**4. Install nvm and Node.js** for the `{SITE_USER}` user:

```bash
sudo -u {SITE_USER} -H bash -lc 'curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.1/install.sh | bash'
sudo -u {SITE_USER} -H bash -lc 'source ~/.nvm/nvm.sh && nvm install 20'
```

Verify:

```bash
sudo -u {SITE_USER} -H bash -lc 'source ~/.nvm/nvm.sh && node -v'
```

Should print `v20.x.x`.

**5. Initialize git in the existing site directory** (CloudPanel creates the folder, so clone won't work):

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && git init && git remote add origin git@github.com:{GITHUB_REPO}.git && git fetch origin && git checkout -f main'
```

The `-f` flag overwrites any default CloudPanel files. Back up `.htaccess` first if needed:

```bash
sudo -u {SITE_USER} cp /home/{SITE_USER}/htdocs/rockycab.in/.htaccess /home/{SITE_USER}/.htaccess.bak
```

**6. Install dependencies and build:**

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && composer install --no-dev --optimize-autoloader'
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && source ~/.nvm/nvm.sh && npm install && npm run build'
```

**7. Create the storage symlink:**

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && /usr/bin/php{PHP_VERSION} artisan storage:link'
```

**8. Run migrations and seed:**

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && /usr/bin/php{PHP_VERSION} artisan migrate --seed'
```

After this, `git pull origin main` in the deploy command authenticates automatically via the deploy key.

## Serving Uploaded Media (CloudPanel Vhost)

Media under `/storage/library/...` (logos, images, etc.) can return an **nginx-styled 404** even when the files exist on disk and `public/storage` is correctly symlinked. A useful signal: a missing non-media path (e.g. a `.pdf`) shows a **Laravel-styled 404** instead.

**Cause:** The default CloudPanel vhost includes a static-asset `location` block that matches common media extensions (`svg`, `png`, `jpg`, …) but has no `try_files`. Nginx captures those requests and dead-ends with its own 404 instead of following the symlink or falling through to Laravel. Extensions not in that block skip it and hit the general `try_files`, which is why they show Laravel’s 404.

**Fix:**

1. CloudPanel → Sites → `rockycab.in` → Vhost.
2. In the `:8080` backend server block (and preferably the `:443` block for parity), find the static-asset `location` block and add `try_files`. Do not change any `{{...}}` CloudPanel tokens.

```nginx
location ~* ^.+\.(css|js|jpg|jpeg|gif|png|ico|gz|svg|svgz|ttf|otf|woff|woff2|eot|mp4|ogg|ogv|webm|webp|zip|swf|map)$ {
    add_header Access-Control-Allow-Origin "*";
    expires max;
    access_log off;
    try_files $uri $uri/ /index.php?$args;
}
```

3. Save the Vhost (CloudPanel reloads Nginx) and re-test the media URL.

If media still 404s, check whether symlink following is disabled globally:

```bash
grep -r disable_symlinks /etc/nginx/
```

If it shows `on`, either set `disable_symlinks off;` for this site, or replace the `public/storage` symlink with a real bind mount / physical copy of `storage/app/public`.

## Inertia SSR (optional)

SSR is a **separate Node process per app**. It is not the same as another site’s `inertia:start-ssr` on this VPS.

**1. `.env`** (use a free port if `13714` is already taken):

```env
INERTIA_SSR_ENABLED=true
INERTIA_SSR_URL=http://127.0.0.1:{SSR_PORT}
```

Then:

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && /usr/bin/php{PHP_VERSION} artisan optimize:clear'
```

**2. Confirm the SSR bundle** exists after `npm run build` (`bootstrap/ssr`).

**3. Supervisor** — new program, new port, this app’s paths only:

```ini
[program:{SITE_USER}-ssr]
process_name=%(program_name)s
command=/usr/bin/php{PHP_VERSION} /home/{SITE_USER}/htdocs/rockycab.in/artisan inertia:start-ssr
directory=/home/{SITE_USER}/htdocs/rockycab.in
autostart=true
autorestart=true
user={SITE_USER}
numprocs=1
redirect_stderr=true
stdout_logfile=/home/{SITE_USER}/htdocs/rockycab.in/storage/logs/ssr.log
environment=HOME="/home/{SITE_USER}",PATH="/home/{SITE_USER}/.nvm/versions/node/v20.20.2/bin:/usr/bin:/usr/local/bin",INERTIA_SSR_URL="http://127.0.0.1:{SSR_PORT}",INERTIA_SSR_PORT="{SSR_PORT}"
```

```bash
supervisorctl reread && supervisorctl update && supervisorctl start {SITE_USER}-ssr
```

**4. Prove it**

```bash
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && /usr/bin/php{PHP_VERSION} artisan config:show inertia.ssr'
sudo -u {SITE_USER} -H bash -lc 'cd /home/{SITE_USER}/htdocs/rockycab.in && /usr/bin/php{PHP_VERSION} artisan inertia:check-ssr'
```

View Source of `/` must contain real markup **inside** `#app`, not an empty `<div id="app"></div>`. `inertia:check-ssr` only means *something* answered on the URL — confirm the port is this app’s, not another site’s.

---

## Placeholders Reference

Replace these before committing (or run `php artisan basekit:final_settings`):

| Placeholder | Example | Description |
|-------------|---------|-------------|
| `{APP_NAME}` | My App | Application name |
| `{DOMAIN}` | app.example.com | Production domain |
| `{SITE_USER}` | example-app | CloudPanel site user |
| `{VPS_ID}` | srv0000000 | Hostinger VPS identifier |
| `{SSH_ALIAS}` | myserver | SSH config alias |
| `{PHP_VERSION}` | 8.5 | PHP CLI version |
| `{GITHUB_REPO}` | org/repo | GitHub org/repo |
| `{PROJECT_SHORT_NAME}` | myapp | Short name for deploy key file |
| `{SSR_PORT}` | 13715 | Inertia SSR listen port (must be unique per site on the VPS) |
