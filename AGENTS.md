# linker-wordpress: agent guide

The Kitlet WordPress plugin. Read [README.md](README.md) for layout, the test site and checks.
Cross-repo rules (branches, commits, privacy) are in the hub: `../linker-root/AGENTS.md`.

- `kitlet/` ships to wordpress.org as is. Keep dev-only files out of it.
- The plugin only prints the install snippet. Never add rendering, tracking, cookies or calls
  from the WordPress admin to Kitlet; the embed and API own those.
- If the snippet in `../linker-root/docs/contracts/widget-definition.md` changes, change
  `Kitlet_Embed` in the same release, and the "External services" section of `readme.txt` if what
  the embed sends changes.
- Every user-facing string goes through `__()` / `esc_html_e()` with the `kitlet` text domain;
  escape all output.
- Plugin Check must report no errors and no warnings before a release.
- Check the settings page and a front-end page in the test site before calling a change done.
