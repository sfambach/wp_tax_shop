# Settings

There is no settings page yet. One option:

| Option | Value | Effect |
|---|---|---|
| `taxmod_shop_donations` | `[['kind' => 'GitHub Sponsors', 'url' => 'https://…'], …]` | Own support links in the box «Blog unterstützen» on every product page. Only `https://` addresses; none → no box. |

Set it with WP-CLI, e.g.:

```sh
wp option update taxmod_shop_donations '[{"kind":"Ko-fi","url":"https://ko-fi.com/…"}]' --format=json
```
