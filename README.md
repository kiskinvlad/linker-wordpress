# linker-wordpress

The **Kitlet** WordPress plugin. It puts Kitlet widgets on a WordPress site: the owner pastes a
widget's install code into **Settings → Kitlet**, and the plugin prints the same
`<script … kitlet.js data-widget data-api async>` tag the install dialog gives, once per widget,
on every public page.

It adds nothing to the widget itself: the embed (`kitlet.js`, in linker-editor) renders it and
the API serves it. Cross-repo facts live in the hub, [linker-root](https://github.com/kiskinvlad/linker-root):
the snippet is in `docs/contracts/widget-definition.md` ("The embed snippet"), and why this repo
exists is ADR 0013.

## Layout

```
kitlet/                  the plugin, exactly as it ships to wordpress.org
  kitlet.php             header and bootstrap
  includes/              Kitlet_Keys (parsing, addresses), Kitlet_Embed (front end), Kitlet_Settings (admin)
  readme.txt             the wordpress.org listing, including the required "External services" section
  uninstall.php          deletes the saved keys
dev/mu-plugins/          test site only: points the plugin at the local Kitlet stack
docker-compose.yml       a throwaway WordPress on http://localhost:8088
scripts/setup-wp.sh      installs it and activates the plugin
```

## Try it

Start the Kitlet stack from linker-root (`scripts/dev.sh`), then:

```bash
docker compose up -d
scripts/setup-wp.sh                       # admin / admin, local only
```

Publish a widget in the local editor, paste its install code into Settings → Kitlet on
http://localhost:8088, and open the site. The test site uses the local portal (:4000), API (:3000)
and embed dev server (:4300). To use production instead: `KITLET_ORIGIN= docker compose up -d`.
`docker compose down -v` wipes the test site.

## Checks

Run before every release. Plugin Check is the tool the wordpress.org review uses:

```bash
docker compose run --rm cli wp plugin install plugin-check --activate
docker compose run --rm cli wp plugin check kitlet
docker run --rm -v "$PWD/kitlet:/p" php:7.4-cli sh -c 'for f in $(find /p -name "*.php"); do php -l $f; done'
```

On Git Bash for Windows, prefix the commands with `MSYS_NO_PATHCONV=1`.

## Filters

| Filter | Default | For |
|---|---|---|
| `kitlet_origin` | `https://getkitlet.com` | editor, analytics and sign-up links; base of the two below |
| `kitlet_api_url` | `<origin>/api/v1` | the tag's `data-api` |
| `kitlet_embed_src` | `<origin>/embed/v1/kitlet.js` | the tag's `src` |

## Releasing

1. Bump `Version` in `kitlet/kitlet.php`, `KITLET_VERSION`, and `Stable tag` plus the changelog in
   `kitlet/readme.txt`. Keep `Tested up to` at the current WordPress release, or the plugin drops
   out of search.
2. Run the checks above.
3. Zip the `kitlet/` folder (the zip's top folder must be `kitlet`) for the first submission at
   https://wordpress.org/plugins/developers/add/. After approval, releases go through the SVN
   repository wordpress.org assigns: `trunk/` gets the plugin, `tags/<version>/` a copy, and
   `assets/` the banner, icon and screenshots for the listing.

Branches follow the hub: `develop` for integration, `main` for release.
