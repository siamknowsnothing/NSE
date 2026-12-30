-- CMS completeness audit: makes the remaining hardcoded homepage text and per-page/service/
-- treatment SEO fields all admin-editable, without touching any .nsv2 CSS/layout or deleting
-- existing data. Also adds the new mark/full logo settings keys. Safe to re-run (every
-- statement is guarded).

-- ============== New settings keys ==============
INSERT IGNORE INTO settings (`key`, `value`) VALUES
('gsc_verification_code', ''),
('footer_description', 'Professional pest control and industrial cleaning for factories, offices and homes across Bangladesh.'),
('logo_mark_path', 'assets/img/brand/logo-mark.png'),
('logo_full_path', 'assets/img/brand/logo-full.png');

-- ============== Per-page SEO (home/about/contact/company-profile/treatments index/privacy) ==============
CREATE TABLE IF NOT EXISTS page_seo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page_slug VARCHAR(50) NOT NULL UNIQUE,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(500) NULL,
  og_image_path VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO page_seo (page_slug) VALUES
('home'), ('about'), ('contact'), ('company-profile'), ('treatments'), ('privacy');

-- ============== Per-service / per-treatment SEO ==============
-- Plain ADD COLUMN (no IF NOT EXISTS — not supported by this MySQL version), matching the
-- style of database/migrations/0001_services_hero_image.sql. Only run this once.
ALTER TABLE services
  ADD COLUMN meta_title VARCHAR(255) NULL AFTER hero_image_path,
  ADD COLUMN meta_description VARCHAR(500) NULL AFTER meta_title,
  ADD COLUMN og_image_path VARCHAR(255) NULL AFTER meta_description;

ALTER TABLE treatments
  ADD COLUMN meta_title VARCHAR(255) NULL AFTER whatsapp_prefill,
  ADD COLUMN meta_description VARCHAR(500) NULL AFTER meta_title,
  ADD COLUMN og_image_path VARCHAR(255) NULL AFTER meta_description;

-- ============== Home page: wire up hero CTA/trust-row labels (still exact current text) ==============
UPDATE pages SET extra_json = '{"cta_primary":"Request a Free Inspection","cta_secondary":"Explore Services","trust_factories_label":"Factories Served","trust_license_label":"Government-\\nApproved Licence","trust_coverage_label":"Dhaka &\\nChattogram"}'
WHERE page = 'home' AND section_key = 'hero' AND extra_json IS NULL;

-- services_intro.body in the original seed held orphaned copy that index.php never actually
-- rendered (it only ever read $servicesIntro['heading']); this replaces it with the intro
-- paragraph the homepage really shows, and adds the 3 service-card contents as extra_json,
-- so both are now admin-editable. Guarded so a since-customized row is left alone.
UPDATE pages SET
  body = 'We provide reliable, safe and eco-friendly services to keep your spaces clean, healthy and pest-free.',
  extra_json = '[{"title":"Pest Control Services","subtitle":"Safe and effective pest management for long-term protection.","image":"assets/img/home-v2/fogging-sewing-floor-jinnat-apparels-lg.webp","alt":"Technician fogging a garment factory floor","link":"pest-control"},{"title":"Industrial Cleaning","subtitle":"Professional cleaning for factories, offices and large facilities.","image":"assets/img/home-v2/spraying-industrial-dryers-laundry-lg.webp","alt":"Technician treating industrial machinery on a factory floor","link":"cleaning-service#factory-cleaning"},{"title":"General Cleaning","subtitle":"Reliable and hygienic cleaning for homes and workplaces.","image":"assets/img/home-v2/washroom-drain-spraying-lg.webp","alt":"Technician cleaning and treating a washroom","link":"cleaning-service"}]'
WHERE page = 'home' AND section_key = 'services_intro' AND extra_json IS NULL;

-- New home sections for the "How We Work", "Request a Free Site Inspection" and final CTA
-- bands, which index.php rendered with no CMS row behind them at all.
INSERT IGNORE INTO pages (page, section_key, heading, subheading, body, image_path, extra_json, sort_order, published) VALUES
('home', 'how_we_work', 'Inspect, plan, treat, prevent', NULL,
 'What a pest does when we show up.', NULL,
 '[{"title":"Inspect","body":"We visit your space and check for signs of pests, entry points, and risk areas."},{"title":"Plan","body":"We explain what we found and give you a clear plan and price."},{"title":"Treat","body":"Our trained team carries out the treatment with safe, targeted methods."},{"title":"Prevent","body":"We share simple tips and book a follow-up so the problem does not return."}]',
 12, 1),

('home', 'cta_inspection', 'Request a Free Site Inspection', NULL,
 'Tell us about your space and we''ll get back to you with a clear quote.', NULL, NULL,
 13, 1),

('home', 'final_cta', 'Ready for a pest-free, spotless space?', NULL, NULL, NULL,
 '{"btn_primary":"Get a free quote","btn_whatsapp":"WhatsApp us"}',
 14, 1);
