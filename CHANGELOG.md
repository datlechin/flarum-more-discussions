# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed

- **Breaking:** Requires Flarum 2.0.
- FoF Gamification is no longer required. Trending and Most votes are listed in the settings when it is enabled.
- The list is shown once the last post is loaded, below the reply box.
- Settings are relabeled: Heading, Number of discussions, Sort by and Related discussions.

### Fixed

- The discussion being read was listed.
- The list stayed on its loading indicator when the request failed.
- An empty list still showed its heading.
- Trending and Most votes fall back to Latest when FoF Gamification is disabled, instead of showing an error.
- The top border used a fixed color that did not suit dark mode.

[Unreleased]: https://github.com/datlechin/flarum-more-discussions/compare/v0.3.0...HEAD
