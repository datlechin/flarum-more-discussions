# More Discussions

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-more-discussions.svg)](https://packagist.org/packages/datlechin/flarum-more-discussions) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-more-discussions.svg)](https://packagist.org/packages/datlechin/flarum-more-discussions) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Shows a list of other discussions at the bottom of the discussion page.

![A discussion page with the list below the reply box](screenshots/forum.png)

## Features

- Lists other discussions below the last post. The discussion being read is not listed.
- Sort by latest, top, newest or oldest, or by trending and most votes with [FoF Gamification](https://github.com/FriendsOfFlarum/gamification).
- Can list only related discussions: discussions that match the title of the one being read.
- Custom heading and number of discussions.

## Installation

Requires Flarum 2.0.

```sh
composer require datlechin/flarum-more-discussions:"*"
```

## Updating

```sh
composer update datlechin/flarum-more-discussions:"*"
php flarum cache:clear
```

## Settings

![The settings page](screenshots/admin.png)

| Setting | Default | Description |
| --- | --- | --- |
| Heading | Latest Discussions | The heading above the list. HTML is allowed. |
| Number of discussions | 5 | How many discussions to show, up to 50. |
| Sort by | Latest | Trending and Most votes require FoF Gamification. |
| Related discussions | Off | Only show discussions that match this discussion's title in a search. This can be slow on large forums. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-more-discussions)
- [GitHub](https://github.com/datlechin/flarum-more-discussions)
- [Discuss](https://discuss.flarum.org/d/31167)
