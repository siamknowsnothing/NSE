-- v2 (Blue & Green) redesign: new settings keys + a new Home FAQ page section.
-- No schema change (settings is key/value; pages.extra_json already holds free-form arrays),
-- so this is a data-only migration. Safe to re-run: INSERT IGNORE on both tables.

INSERT IGNORE INTO settings (`key`, `value`) VALUES
('ga4_measurement_id', ''),
('office_hours_text', ''),
('hero_media_type', 'video'),
('hero_video_mp4_path', 'assets/video/warehouse-fogging-hero.mp4'),
('hero_video_webm_path', 'assets/video/warehouse-fogging-hero.webm'),
('hero_video_poster_path', 'assets/video/warehouse-fogging-hero-poster.webp');

-- If this migration already ran with the old defaults (hero_media_type='photo' and empty
-- video paths), bring it up to the brief's instruction: seed the hero as the client's video.
UPDATE settings SET `value` = 'video' WHERE `key` = 'hero_media_type' AND `value` = 'photo';
UPDATE settings SET `value` = 'assets/video/warehouse-fogging-hero.mp4' WHERE `key` = 'hero_video_mp4_path' AND `value` = '';
UPDATE settings SET `value` = 'assets/video/warehouse-fogging-hero.webm' WHERE `key` = 'hero_video_webm_path' AND `value` = '';
UPDATE settings SET `value` = 'assets/video/warehouse-fogging-hero-poster.webp' WHERE `key` = 'hero_video_poster_path' AND `value` = '';

-- New hero copy, matching the client-approved mock exactly (HOMEPAGE-REDESIGN.md §2.B).
UPDATE pages SET
  heading = 'Cleaner Spaces, Healthier People',
  subheading = 'Pest Control & Cleaning Services',
  body = 'Professional pest control and industrial cleaning solutions for factories, offices, and homes across Bangladesh.'
WHERE page = 'home' AND section_key = 'hero';

INSERT IGNORE INTO pages (page, section_key, heading, subheading, body, image_path, extra_json, sort_order, published) VALUES
('home','faq','Frequently asked questions', NULL, NULL, NULL,
 '[{"question":"Is your treatment safe for workers, children and pets?","answer":"Yes. We use products that are safe for people, pets and food areas, and our team tells you what to clear or prepare before each visit."},{"question":"Do you work after factory shifts?","answer":"Yes. We offer flexible timing, including evenings, weekends and after-shift visits, so treatment does not interrupt your production."},{"question":"Which areas do you cover?","answer":"We serve factories, offices and homes across Bangladesh, with our own offices in Dhaka and Chattogram."},{"question":"Do you give a quote before starting?","answer":"Yes. Every job starts with a free inspection and you get a clear quote before any work begins."},{"question":"Do you come back if pests return?","answer":"Yes. If the problem comes back, so do we — follow-up visits are part of how we work."}]',
 11, 1);
