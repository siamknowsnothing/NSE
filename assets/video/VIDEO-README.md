# Work videos (put this folder's files in assets/video/)

Source: client WhatsApp clip (technician fogging a warehouse aisle), 2026-12-13.
Processed: best 0.3–5.5 s (cut before a finger enters the frame), slowed to 0.8x, seamless crossfade loop (5.2 s), audio removed, faststart.

| File | Size | Use |
|---|---|---|
| warehouse-fogging-hero.mp4 / .webm | 478×598 (4:5 portrait) | Home hero media (inside the curved frame) |
| warehouse-fogging-hero-poster.webp | 478×598 | Hero poster (LCP image, shown first) |
| warehouse-fogging-tile.mp4 / .webm | 478×478 (square) | One "Our work" grid tile |
| warehouse-fogging-tile-poster.webp | 478×478 | Tile poster |

Notes for implementation (see HOMEPAGE-REDESIGN.md §4):
- The source is portrait and low resolution (WhatsApp compression). Do NOT upscale it. Display it at no more than ~600px wide, object-fit: cover.
- Because it's portrait, the hero media frame should be portrait (about 4:5) on desktop when the video is selected. Keep the curved green/blue wave mask around it. On mobile, show the poster in a 4:5 or 1:1 frame with tap-to-play.
- Source order: WebM first, then MP4. Add muted, loop, playsinline, poster, preload="none" until the hero is in view, and the pause/play button.
- Seed it as the hero media in seed.sql (hero media = video) with the poster as the fallback image, and register both in the admin media library so the client can switch back to a photo.
- Alt/aria-label: "NS Ecological Services technician fogging a warehouse aisle".
- Replace these with higher-quality originals when the client sends them (same filenames).
