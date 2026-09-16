# Dark Neon demo importer

Populates a WordPress install with everything the theme is built to display

```
wp eval-file wp-content/themes/dark-neon/tools/demo-import.php
wp eval-file .../demo-import.php posts=12 images=2 videos=0
```

## What it creates

| Object | Detail |
| --- | --- |
| Categories | 12, each with an archive description, a Font Awesome icon in `_dark_neon_term_icon`, and tile artwork in `_dark_neon_term_image` |
| Tags | 40, each with an archive description. Counts vary from 1 to 11 so the tag cloud has a real distribution |
| Posts | 35 published across the last four months, with categories, tags, a featured image, a gallery, a video, view and like counters, and a written duration |
| Comments | Threaded discussions on roughly three quarters of the posts |
| Pages | About, Contact, Submit a Film, Privacy Policy, and a Categories page using the `Categories Directory` template |
| Menus | All seven theme locations, with icons, pill colours, internal links, category links and external friend links |
| Customizer | Site mode, both sponsor blocks, sponsor interval, footer line and a generated logo |
| Options | Site title and tagline, twelve posts per page, pretty permalinks, threaded comments |

Media comes from `picsum.photos` using fixed seeds, so re-running produces the
same pictures. The sample video is downloaded once and copied onto each post.

## Options

```
--wp=PATH          Directory holding wp-load.php, when auto-detection fails.
--posts=N          Number of posts to create. Default 35, maximum 35.
--images=N         Gallery images attached to each post. Default 6, 0 disables.
--mode=MODE        video (default) or gallery. Sets the Customizer mode and
                   decides whether the player or the gallery leads each post.
--videos=0         Skip the video downloads. Posts keep a written duration so
                   the card badges still render.
--video-url=URL    Source clip copied onto every post. By default a short list
                   of public sample files is tried in turn.
--video-file=PATH  Use a local clip instead of downloading one.
--comments=0       Skip the generated comment threads.
--logo=0           Skip the generated site logo.
--skip-options     Leave blog name, permalinks and reading options alone.
--clean-defaults   Delete the stock Hello World post and Sample Page.
--activate-theme   Switch to Dark Neon before importing.
--reset            Delete previously imported demo content first.
--reset-only       Delete previously imported demo content and stop.
--yes              Do not ask for confirmation before deleting.
--delay=MS         Pause between media downloads. Default 0.
--help             Show the option list.
```

A full run downloads roughly 250 images and one video clip, then generates every
registered thumbnail size for each of them. Expect it to take several minutes.
For a quick look, `--posts=12 --images=2 --videos=0` finishes in well under a
minute.

## Re-running

Every post, page, attachment, term and menu the importer creates is stamped with
a `_dark_neon_demo` marker. `--reset` deletes exactly those objects and nothing else
