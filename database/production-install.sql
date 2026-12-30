-- NS Ecological Services — production install
-- Single-file schema + real seed content for a fresh database (preview or production).
-- No test leads, no dev admin account, no localhost URLs.
--
-- After running this file, create the first admin account via /admin/install.php
-- (run it once, then delete admin/install.php from the server — see PREVIEW-SETUP.md).
--
-- Generated from database/schema.sql + database/seed.sql.

-- NS Ecological Services — database schema
-- MySQL 8+, InnoDB, utf8mb4 (needed for Bangla text)

CREATE TABLE IF NOT EXISTS settings (
  `key` VARCHAR(64) PRIMARY KEY,
  `value` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  success TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page ENUM('home','about','company-profile') NOT NULL,
  section_key VARCHAR(50) NOT NULL,
  heading VARCHAR(255) NULL,
  subheading VARCHAR(255) NULL,
  body TEXT NULL,
  image_path VARCHAR(255) NULL,
  extra_json JSON NULL,
  sort_order INT NOT NULL DEFAULT 0,
  published TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY page_section (page, section_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS treatments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name_en VARCHAR(100) NOT NULL,
  name_bn VARCHAR(100) NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  summary TEXT NULL,
  description TEXT NULL,
  signs TEXT NULL,
  how_we_treat TEXT NULL,
  safety_note TEXT NULL,
  icon_path VARCHAR(255) NULL,
  whatsapp_prefill VARCHAR(255) NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(500) NULL,
  og_image_path VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  published TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category ENUM('pest_control','cleaning') NOT NULL,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  summary TEXT NULL,
  description TEXT NULL,
  image_path VARCHAR(255) NULL,
  hero_image_path VARCHAR(255) NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(500) NULL,
  og_image_path VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  published TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Per-page SEO for pages with no row of their own (home, about, contact, company-profile,
-- the treatments index, privacy). Pest control / cleaning service and individual treatments
-- carry their own meta_title/meta_description/og_image_path columns instead, since they
-- already have a row per page.
CREATE TABLE IF NOT EXISTS page_seo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page_slug VARCHAR(50) NOT NULL UNIQUE,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(500) NULL,
  og_image_path VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  treatment_id INT NULL,
  service_id INT NULL,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_faq_treatment FOREIGN KEY (treatment_id) REFERENCES treatments(id) ON DELETE CASCADE,
  CONSTRAINT fk_faq_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
  CONSTRAINT chk_faq_parent CHECK ( (treatment_id IS NOT NULL AND service_id IS NULL) OR (treatment_id IS NULL AND service_id IS NOT NULL) )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  logo_path VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  published TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NULL,
  role_location VARCHAR(150) NULL,
  review_text TEXT NOT NULL,
  rating TINYINT NOT NULL DEFAULT 5,
  photo_path VARCHAR(255) NULL,
  show_on_home TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('quote','contact') NOT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(150) NULL,
  service VARCHAR(100) NULL,
  message TEXT NULL,
  preferred_date DATE NULL,
  preferred_time VARCHAR(20) NULL,
  status ENUM('new','handled') NOT NULL DEFAULT 'new',
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- NS Ecological Services — starter content (from CONTENT.md)
-- Run after schema.sql. No admin account is seeded here — create it via /admin/install.php.

-- ============== SETTINGS ==============
INSERT INTO settings (`key`, `value`) VALUES
('site_title', 'NS Ecological Services'),
('proprietor_name', 'Mohammad Solaiman Hossain'),
('email_contact', 'contact@nsecologicalservices.com'),
('email_admin', 'contact@nsecologicalservices.com'),
('phone_call', '+8801895669310'),
('whatsapp_number', '8801895669311'),
('whatsapp_default_text', 'Hello NS Ecological Services, I need a quote'),
('phone_chattogram_1', '+880 1895-669311 (Chat / WhatsApp)'),
('phone_chattogram_2', '+880 1895-669310 (Call center)'),
('address_chattogram', 'Trans Mowlana Tower (5th Floor), Boropul, PC Road, Halishahar, Chattogram 4100'),
('phone_dhaka_1', '+880 1322-640326'),
('phone_dhaka_2', '+880 1977-234334'),
('address_dhaka', 'Plot 21, Akash Plaza (1st Floor), Room 220, Sector 9, Uttara, Dhaka 1230'),
('facebook_url', 'https://www.facebook.com/nsecologicalservices/'),
('logo_path', 'assets/img/logo-og.webp'),
('logo_mark_path', 'assets/img/brand/logo-mark.png'),
('logo_full_path', 'assets/img/brand/logo-full.png'),
('footer_description', 'Professional pest control and industrial cleaning for factories, offices and homes across Bangladesh.'),
('gsc_verification_code', ''),
('favicon_16_path', 'assets/img/favicon-16.png'),
('favicon_32_path', 'assets/img/favicon-32.png'),
('profile_pdf_path', 'uploads/company-profile.pdf'),
('profile_photo_path', 'assets/img/work/storage-fogging-lg.webp'),
('trade_license_text', 'Bangladesh government-approved pest control company — Licence for Pest Control Operation on Commercial Basis, Trade Licence TRAD/DNCC/001732/2026'),
('vision_text', 'To be a company of caring professional people, delivering only the best class of service.'),
('mission_text', 'We provide the highest quality service of unmatched value through a dedicated, trained workforce.'),
('map_embed_query', 'Trans Mowlana Tower, Boropul, Halishahar, Chattogram'),
('years_experience', ''),
('projects_complete', ''),
('team_members', ''),
('google_rating_value', ''),
('google_rating_count', ''),
('badge_approved_text', 'Govt-approved pest control company'),
('badge_license_text', 'Trade Licence TRAD/DNCC/001732/2026'),
('badge_coverage_text', 'Dhaka & Chattogram'),
('proprietor_message', 'We started NS Ecological Services to give Bangladesh''s factories, offices, and homes a pest control and cleaning partner they can trust: honest pricing, safe methods, and real follow-up after every job. Thank you for considering us.'),
('proprietor_photo_path', ''),
('profile_pdf_cover_path', ''),
('license_doc_1_path', ''),
('license_doc_2_path', ''),
('ga4_measurement_id', ''),
('office_hours_text', ''),
('hero_media_type', 'photo'),
('hero_video_mp4_path', 'assets/video/warehouse-fogging-hero.mp4'),
('hero_video_webm_path', 'assets/video/warehouse-fogging-hero.webm'),
('hero_video_poster_path', 'assets/video/warehouse-fogging-hero-poster.webp');

-- ============== HOME PAGE SECTIONS ==============
INSERT INTO pages (page, section_key, heading, subheading, body, image_path, extra_json, sort_order, published) VALUES
('home','hero','Cleaner Spaces, Healthier People','Pest Control & Cleaning Services',
 'Professional pest control and industrial cleaning solutions for factories, offices, and homes across Bangladesh.',
 'assets/img/home-v2/factory-sewing-floor-spraying-lg.webp',
 '{"cta_primary":"Request a Free Inspection","cta_secondary":"Explore Services","trust_factories_label":"Factories Served","trust_license_label":"Government-\\nApproved Licence","trust_coverage_label":"Dhaka &\\nChattogram"}',
 1, 1),

('home','feature_strip', NULL, NULL, NULL, NULL,
 '[{"heading":"Trained professionals","body":"Skilled, uniformed staff who know the job well."},{"heading":"Safe and effective","body":"Safe products that work, and that protect your people, your goods, and your home."},{"heading":"Fair and clear pricing","body":"No hidden costs. Just honest quotes."}]',
 2, 1),

('home','about_teaser','About us', NULL,
 'We started with a simple goal: to give Bangladesh a pest control and cleaning service people can truly trust. Over time, we built our name on reliability, careful work, and happy customers. Our team members are not just staff. They are trained professionals who take pride in their work. They treat every factory, office, and home with care and respect.',
 NULL,
 '[{"heading":"Local and reliable","body":"We proudly serve businesses and families across Dhaka and Chattogram."},{"heading":"We work with you in mind","body":"Your comfort and safety come first, from the first visit to the final check."}]',
 3, 1),

('home','services_intro','Our services', NULL,
 'We provide reliable, safe and eco-friendly services to keep your spaces clean, healthy and pest-free.',
 NULL,
 '[{"title":"Pest Control Services","subtitle":"Safe and effective pest management for long-term protection.","image":"assets/img/home-v2/fogging-sewing-floor-jinnat-apparels-lg.webp","alt":"Technician fogging a garment factory floor","link":"pest-control"},{"title":"Industrial Cleaning","subtitle":"Professional cleaning for factories, offices and large facilities.","image":"assets/img/home-v2/spraying-industrial-dryers-laundry-lg.webp","alt":"Technician treating industrial machinery on a factory floor","link":"cleaning-service#factory-cleaning"},{"title":"General Cleaning","subtitle":"Reliable and hygienic cleaning for homes and workplaces.","image":"assets/img/home-v2/washroom-drain-spraying-lg.webp","alt":"Technician cleaning and treating a washroom","link":"cleaning-service"}]',
 4, 1),

('home','free_quote','Professional pest control and cleaning by experts', NULL,
 'When you choose NS Ecological Services, you get more than a quick spray or a wipe-down. You get trained people who care about the result. We know your time is valuable and your standards are high. Our team uses proven methods and safe products. We can do a one-time deep clean or set up a regular plan. Either way, the work is done properly, on time, and made to fit your space.',
 NULL, NULL, 5, 1),

('home','projects','Our projects', NULL,
 'We help businesses across Bangladesh stay clean, safe, and pest-free. Here is a look at our work.',
 NULL,
 '[{"heading":"Factory and industrial sites","body":"We keep production areas, warehouses, and stores clean and free of pests. This helps protect your goods and meet hygiene standards.","image":"assets/img/work/sewing-floor-fogging-md.webp","alt":"NS Ecological Services technician fogging a garment factory sewing floor"},{"heading":"Offices and commercial buildings","body":"From small offices to big corporate floors, we keep workplaces neat, fresh, and safe.","image":"assets/img/work/cafeteria-fan-spray-md.webp","alt":"NS Ecological Services technician spraying an exhaust fan in a staff canteen"},{"heading":"Homes and apartments","body":"We bring the same careful service to family homes, with safe treatment for children and pets.","image":"assets/img/work/washroom-spray-md.webp","alt":"NS Ecological Services technician spraying a washroom drain"}]',
 6, 1),

('home','why_choose_us','We solve the problem, not just the symptom', NULL,
 'At NS Ecological Services, we don''t just clean and spray. We solve the problem. We combine local knowledge with professional standards, so you see real results. Trust starts with a skilled team. Our staff are trained, background-checked, and use safe, modern methods. We back our work with clear pricing, flexible timing, and a promise to return if the problem comes back.',
 NULL,
 '[{"heading":"Locally loved, professionally run","body":"We are based in Bangladesh and understand what our communities need."},{"heading":"Safe and effective","body":"Products that work well and are safe for people, pets, and the environment."},{"heading":"No-nonsense service","body":"Clear communication, on-time visits, and steady quality every time."}]',
 7, 1),

('home','pricing','Fair rates and no hidden fees', NULL, NULL, NULL,
 '[{"heading":"Pest control","bullets":["Full inspection to find the source","Safe products for people, pets, and food areas","Follow-up visits so pests stay gone","A clear quote before we start"]},{"heading":"Cleaning plans","bullets":["Plans for factories, offices, and homes","Floors, washrooms, kitchens, and surfaces","Evenings, weekends, and after-shift visits","Trained, uniformed team members"]},{"heading":"Home care","bullets":["Home cleaning and pest treatment","Safe for children and pets","One-time visits or a regular plan","A plan made to fit your space"]}]',
 8, 1),

('home','counters', NULL, NULL, NULL, NULL,
 '[{"label":"Years of experience","value":""},{"label":"Projects complete","value":""},{"label":"Team members","value":""}]',
 9, 0),

('home','gallery','Our work', NULL,
 'A look at NS Ecological Services technicians at work in real factories, offices, and homes across Bangladesh.',
 NULL,
 '[{"image":"assets/img/work/corridor-daylight-md.webp","alt":"NS Ecological Services technicians treating a factory walkway","caption":"Treating a factory walkway"},{"image":"assets/img/work/equipment-team-md.webp","alt":"Two NS Ecological Services technicians with their full pest control equipment kit","caption":"Equipment ready for the job"},{"image":"assets/img/work/team-group-md.webp","alt":"The NS Ecological Services team on site at a garment factory client","caption":"Our team on site"},{"image":"assets/img/work/storage-fogging-md.webp","alt":"NS Ecological Services technician fogging a factory storage area","caption":"Fogging a fabric store room"},{"image":"assets/img/work/substation-fogging-md.webp","alt":"NS Ecological Services technician fogging outside a factory utility building","caption":"Outdoor fogging near a utility building"},{"image":"assets/img/work/bait-station-md.webp","alt":"NS Ecological Services technician placing a rodent bait station near fabric roll storage","caption":"Placing a rodent bait station"},{"image":"assets/img/work/outdoor-fogging-md.webp","alt":"NS Ecological Services technician fogging an outdoor area at a factory","caption":"Outdoor fogging"},{"image":"assets/img/work/sewing-floor-fogging-md.webp","alt":"NS Ecological Services technician fogging a garment factory sewing floor","caption":"Fogging a sewing floor"}]',
 10, 1),

('home','faq','Frequently asked questions', NULL, NULL, NULL,
 '[{"question":"Is your treatment safe for workers, children and pets?","answer":"Yes. We use products that are safe for people, pets and food areas, and our team tells you what to clear or prepare before each visit."},{"question":"Do you work after factory shifts?","answer":"Yes. We offer flexible timing, including evenings, weekends and after-shift visits, so treatment does not interrupt your production."},{"question":"Which areas do you cover?","answer":"We serve factories, offices and homes across Bangladesh, with our own offices in Dhaka and Chattogram."},{"question":"Do you give a quote before starting?","answer":"Yes. Every job starts with a free inspection and you get a clear quote before any work begins."},{"question":"Do you come back if pests return?","answer":"Yes. If the problem comes back, so do we — follow-up visits are part of how we work."}]',
 11, 1),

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

-- ============== PAGE SEO (home/about/contact/company-profile/treatments index/privacy) ==============
INSERT INTO page_seo (page_slug) VALUES
('home'), ('about'), ('contact'), ('company-profile'), ('treatments'), ('privacy');

-- ============== ABOUT PAGE SECTIONS ==============
INSERT INTO pages (page, section_key, heading, subheading, body, image_path, extra_json, sort_order, published) VALUES
('about','intro','About NS Ecological Services: pest control and cleaning across Bangladesh','About us',
 'Dhaka and Chattogram are busy, warm, and always moving. That is good for business. It is also perfect for cockroaches, rats, termites, and mosquitoes. We started NS Ecological Services because we saw the same story again and again. A business sprays once, the pests come back, and the cycle repeats. We wanted to break that cycle. So we look at the whole space, find why the problem started, and fix it at the root. Then we keep the space clean so it stays fixed. Our trained teams work in factories, offices, and homes across Dhaka, Uttara, Chattogram, Agrabad and Khulshi. We use safe products and careful methods, and we explain every step in plain words.',
 'assets/img/work/equipment-team-lg.webp', NULL, 1, 1),

('about','vision','The first name Bangladesh calls','Our vision',
 'We want to be the first name businesses call for pest control and professional cleaning. Not just because we clean well, but because we help you prevent the next problem too. A clean, pest-free space protects your goods, your staff, and your good name. We believe healthy spaces help people and businesses do better work. We aim to bring clear pricing, safe methods, and real follow-up to a trade where those things are rare.',
 NULL,
 '[{"heading":"Prevention before cure","body":"We don''t just remove pests. We find what attracts them and close the door for good."},{"heading":"Local knowledge, professional standards","body":"We know our communities'' weather, buildings, and industries. We bring that knowledge to every job, with honesty and safety first."}]',
 2, 1),

('about','callback','A clear quote before we start', NULL,
 'We give you a clear quote before we start. We show up on time. And if the problem comes back, so do we.',
 NULL, NULL, 3, 1),

('about','team','Trained people who care', NULL,
 'Behind every clean floor and pest-free store room is a trained, uniformed team member. They are not random hired hands. They are part of the NS Ecological Services family. They learn the job properly, respect your space, and care about the result. Whether it is a factory floor, a busy office, or a family home, they treat it the way they would treat their own.',
 'assets/img/work/team-group-lg.webp', NULL, 4, 1),

('about','promise','Our promise', NULL,
 'You should not have to chase us, or wonder if the job was done right. We use products that are safe for people, pets, and the environment, and we follow up to make sure the problem is actually gone. Don''t just take our word for it — here is what our clients say about NS Ecological Services.',
 NULL, NULL, 5, 1);

-- ============== COMPANY PROFILE PAGE SECTIONS ==============
INSERT INTO pages (page, section_key, heading, subheading, body, image_path, extra_json, sort_order, published) VALUES
('company-profile','gallery','On the job', NULL,
 'Real NS Ecological Services technicians at work across our client sites.',
 NULL,
 '[{"image":"assets/img/work/laundry-machines-md.webp","alt":"NS Ecological Services technician treating an area near industrial laundry machines","caption":"Near the industrial laundry machines"},{"image":"assets/img/work/cutting-tables-spray-md.webp","alt":"NS Ecological Services technician spraying along factory cutting and printing tables","caption":"Along the cutting and printing tables"},{"image":"assets/img/work/cafeteria-fan-spray-md.webp","alt":"NS Ecological Services technician spraying an exhaust fan in a staff canteen","caption":"An exhaust fan in the staff canteen"},{"image":"assets/img/work/cutting-area-spray-md.webp","alt":"NS Ecological Services technician treating a fabric cutting area","caption":"A fabric cutting area"},{"image":"assets/img/work/dining-hall-spray-md.webp","alt":"NS Ecological Services technician spraying a factory dining hall","caption":"A factory dining hall"},{"image":"assets/img/work/fabric-rolls-spray-md.webp","alt":"NS Ecological Services technician treating near fabric roll storage","caption":"Near fabric roll storage"}]',
 5, 1);

-- ============== SERVICES (pest-control + cleaning pillar + cleaning sub-services) ==============
-- Cleaning sub-service photos (factory-cleaning.webp, office-cleaning.webp, home-cleaning.webp)
-- replace stock that shipped with the rebuild kit under UK "...-London" filenames. Free-for-
-- commercial-use Pexels photos, recorded in REDESIGN-NOTES.md: factory/industrial floor by
-- Yetkin Ağaç (photo 34718922), office desk by Ron Lach (photo 10567271), home mopping by
-- Vitaly Gariev (photo 36729566).
INSERT INTO services (category, name, slug, summary, description, image_path, hero_image_path, sort_order, published) VALUES
('pest_control','Pest control','pest-control',
 'Spotted a cockroach in the store room? Or heard something in the ceiling at night? If you see one pest, there are usually many more hiding. Our pest control service finds the nest, treats the cause, and helps keep them away.',
 '<h2>Professional pest control for factories, offices, and homes</h2><p>At NS Ecological Services, we offer careful, targeted pest control for factories, offices, and homes across Bangladesh. Our team inspects the whole space first — drains, storage areas, gaps, and entry points — then builds a plan that fits your building and your pest problem. We do not guess. We find the source, and we fix it.</p><h3>How our pest control works</h3><ol><li><strong>Inspect.</strong> We visit your space and check for signs of pests, entry points, and risk areas.</li><li><strong>Plan.</strong> We explain what we found and give you a clear plan and price.</li><li><strong>Treat.</strong> Our trained team carries out the treatment with safe, targeted methods.</li><li><strong>Prevent.</strong> We share simple tips and book a follow-up so the problem does not return.</li></ol><h3>Key benefits</h3><ul><li>Full inspection to find the real source of the problem</li><li>Treatment plans made for factories, offices, and homes</li><li>Safe products and methods for people, pets, and food areas</li><li>Help to protect stock, goods, and raw materials from damage</li><li>Support for hygiene and food safety standards</li><li>Flexible timing, including evenings, weekends, and after-shift visits</li><li>Follow-up visits to make sure pests stay gone</li><li>Clear quotes with no hidden costs</li></ul>',
 'assets/img/work/substation-fogging-lg.webp', 'assets/img/work/sewing-floor-fogging-lg.webp', 1, 1),

('cleaning','Cleaning service','cleaning-service',
 'Dust on the machines. Stains on the carpet. A washroom nobody wants to use. Our cleaning service takes this job off your list — deep, safe, and worked around your day.',
 '<h2>Spotless factories, offices, and homes</h2><p>At NS Ecological Services, we offer careful, professional cleaning for factories, offices, and homes. Our team cleans from top to bottom, following a clear checklist for every job, so nothing gets missed.</p><h3>How our cleaning service works</h3><ol><li><strong>Visit.</strong> We check your space and learn what you need.</li><li><strong>Quote.</strong> You get a clear plan and a fair price.</li><li><strong>Clean.</strong> Our trained team does the job on time, using a full checklist.</li><li><strong>Check.</strong> We review the work with you and fix anything you want done again.</li></ol><h3>Key benefits</h3><ul><li>Full cleaning plans made for factories, offices, and homes</li><li>Floors scrubbed, mopped, and vacuumed, including corners and edges</li><li>Washrooms cleaned and sanitised, including taps, tiles, and toilets</li><li>Safe products that are gentle on people, pets, and surfaces</li><li>Flexible timing, including evenings, weekends, and after-shift visits</li><li>Trained, uniformed team members</li><li>Clear quotes with no hidden costs</li></ul>',
 'assets/img/cleaning/countertop-cleaning.webp', NULL, 2, 1),

('cleaning','Factory & industrial cleaning','factory-cleaning',
 'Deep cleaning for production floors, warehouses, loading areas, and storage rooms. A clean site is safer for workers and better for your products.',
 NULL, 'assets/img/work/corridor-daylight-lg.webp', NULL, 3, 1),

('cleaning','Office cleaning','office-cleaning',
 'Daily, weekly, or monthly plans to keep desks, floors, meeting rooms, and washrooms fresh and tidy.',
 NULL, 'assets/img/cleaning/office-cleaning.webp', NULL, 4, 1),

('cleaning','Home cleaning','home-cleaning',
 'Regular or one-time cleaning for flats and houses, including kitchens, bathrooms, bedrooms, and living areas.',
 NULL, 'assets/img/cleaning/home-cleaning.webp', NULL, 5, 1),

('cleaning','Water tank cleaning','water-tank-cleaning',
 'A 6-stage, eco-friendly cleaning process for household and industrial water tanks, so your water stays safe to use.',
 NULL, 'assets/img/cleaning/water-tank-cleaning.webp', NULL, 6, 1),

('cleaning','Carpet & sofa cleaning','carpet-sofa-cleaning',
 'Deep cleaning for carpets, sofas, chairs, and divans — lifting dust, stains, and odours that regular cleaning leaves behind.',
 NULL, 'assets/img/cleaning/carpet-sofa-cleaning.webp', NULL, 7, 1),

('cleaning','Blind cleaning & supply','blind-cleaning',
 'Cleaning for vertical and venetian blinds, plus supply of new blinds on request.',
 NULL, 'assets/img/cleaning/blind-cleaning.webp', NULL, 8, 1);

-- ============== TREATMENTS (R3) ==============
-- icon_path photos: free-for-commercial-use stock from Pexels. Source + photographer
-- recorded per photo in REDESIGN-NOTES.md. Card renditions (800x600 webp) are referenced
-- here; the matching *-hero.webp (1600x1200) sits alongside each in assets/img/treatments/
-- and is used on the treatment detail page (see hero_image_path() in app/helpers.php).
INSERT INTO treatments (name_en, name_bn, slug, summary, description, signs, how_we_treat, safety_note, icon_path, whatsapp_prefill, sort_order, published) VALUES

('Cockroach treatment','তেলাপোকা','cockroach',
 'German, American, Oriental and brown-banded cockroaches, treated at the source, not just sprayed on sight.',
 'Cockroaches spread fast in kitchens, stores, and warehouses, and can contaminate food and surfaces.',
 'Live or dead roaches in kitchens/stores, droppings that look like coffee grounds, an oily smell, egg cases in cracks and corners.',
 'We inspect kitchens, drains, and storage areas to find nests and entry points, then apply targeted gel baits and safe sprays that reach the hiding spots regular cleaning misses. We follow up to confirm the colony is gone.',
 'Safe for food areas, pets and children when applied by our trained team — we tell you what to clear before each visit.',
 'assets/img/treatments/cockroach-card.webp',
 'cockroach treatment', 1, 1),

('Rat & mouse (rodent) treatment','ইঁদুর','rodent',
 'Rodent control for factories, warehouses, and homes, including entry-point sealing so they don''t come back.',
 'Rats and mice damage stock, wiring, and packaging, and carry health risks through droppings and urine.',
 'Droppings, gnaw marks on packaging or wires, scratching sounds at night, grease marks along walls.',
 'We locate entry points and nesting areas, then use a mix of safe baiting, trapping, and sealing of gaps so new rodents can''t get in. Follow-up visits check the bait stations and confirm the problem is resolved.',
 'Bait stations are placed away from general access and checked on a schedule; we advise on child/pet-safe placement for homes.',
 'assets/img/treatments/rodent-card.webp',
 'rat and mouse treatment', 2, 1),

('Termite (Ui poka) treatment','উইপোকা','termite',
 'Anti-termite treatment, inspection, and damage repair guidance for buildings and wooden items.',
 'Termites damage wooden structures, furniture, and fittings, often before any visible sign appears.',
 'Mud tubes on walls or foundations, hollow-sounding wood, discarded wings near windows and doors, soft or crumbling timber.',
 'We inspect the full structure for active colonies and damage, then apply a targeted anti-termite treatment around the building and affected wood. We can advise on repair of already-damaged timber and schedule a follow-up inspection.',
 'Products used are approved for structural and residential application; we explain any waiting period before re-entry.',
 'assets/img/treatments/termite-card.webp',
 'termite treatment', 3, 1),

('Mosquito control','মশা','mosquito',
 'Mosquito control for homes, offices, and outdoor areas, including breeding-site removal.',
 'Mosquitoes spread disease and make outdoor and indoor spaces uncomfortable, especially in the wet season.',
 'Mosquitoes resting in dark corners, bites increasing indoors, standing water nearby (drains, containers, rooftops).',
 'We identify and treat breeding sites (standing water, drains, plant trays), fog affected areas, and apply residual treatment to resting surfaces. We recommend simple steps to stop new breeding sites forming.',
 'We use products safe for occupied homes and offices once dry; we advise on ventilation timing after fogging.',
 'assets/img/treatments/mosquito-card.webp',
 'mosquito control', 4, 1),

('Bed bug treatment','ছারপোকা','bed-bug',
 'Bed bug treatment for bedrooms, hostels, and guest rooms, treating mattresses, frames, and cracks.',
 'Bed bugs hide in seams and cracks near beds and feed at night, causing itchy bites and disturbed sleep.',
 'Small red or brown bites in a line or cluster, tiny dark spots on mattress seams, a musty smell near the bed.',
 'We inspect the bed frame, mattress seams, and nearby furniture, then treat with a combination of safe sprays and steam/heat where appropriate. A follow-up visit checks for any remaining activity.',
 'We advise on washing and heat-drying bedding alongside treatment, and on safe re-entry timing for the room.',
 'assets/img/treatments/bed-bug-card.webp',
 'bed bug treatment', 5, 1),

('Ant control','পিঁপড়া','ant',
 'Ant control for kitchens, stores, and gardens, tracing trails back to the nest.',
 'Ants contaminate food and packaging and can build large nests inside walls or gardens.',
 'Visible trails to food or water, small nest entrances near foundations or in gardens, ants inside packaged goods.',
 'We trace ant trails back to the nest rather than just treating what''s visible, then apply targeted baiting so the whole colony is affected, not just the ants you see.',
 'Baits are placed out of casual reach and chosen to be safe around food-handling areas when used as directed.',
 'assets/img/treatments/ant-card.webp',
 'ant control', 6, 1),

('Fly control','মাছি','fly',
 'Fly control for kitchens, waste areas, and factories, cutting breeding sites as well as adult flies.',
 'Flies spread bacteria onto food and surfaces and are a common hygiene complaint from staff and customers.',
 'Flies gathering near bins, drains, or food areas; small dark eggs or maggots near waste or drains.',
 'We treat adult flies and locate breeding sites (bins, drains, waste areas) to break the cycle, not just knock down what''s flying. Ongoing plans suit kitchens and factories with regular waste.',
 'Treatments are chosen to be safe for use around food-preparation areas once applied correctly.',
 'assets/img/treatments/fly-card.webp',
 'fly control', 7, 1),

('Lizard control','টিকটিকি','lizard',
 'Lizard control and exclusion for homes and offices, focused on entry points and food sources.',
 'Lizards themselves are low-risk but are often a sign of an insect food source and unwanted in living spaces.',
 'Lizards seen on walls or ceilings at night, droppings on shelves or behind furniture.',
 'We check for the insects lizards feed on and for entry gaps, then treat the underlying insect problem and advise on sealing common entry points.',
 'Approach focuses on exclusion and reducing food source rather than heavy chemical use.',
 'assets/img/treatments/lizard-card.webp',
 'lizard control', 8, 1),

('Spider & scorpion control','মাকড়সা / বিচ্ছু','spider-scorpion',
 'Spider and scorpion control for warehouses, stores, and homes in higher-risk areas.',
 'Some spiders and scorpions can deliver painful or risky bites/stings, especially in storage and warehouse spaces.',
 'Webs in corners, storage areas or ceilings; sightings in dark, undisturbed spaces like stores or garages.',
 'We treat webbing and harbourage areas, focus on storage and low-traffic zones where they shelter, and advise on reducing clutter that gives them places to hide.',
 'We flag higher-risk species to the client directly and advise caution until treatment is confirmed effective.',
 'assets/img/treatments/spider-scorpion-card.webp',
 'spider and scorpion control', 9, 1),

('Ticks & fleas treatment','এঁটেল / মাছি-পোকা','ticks-fleas',
 'Tick and flea treatment for homes with pets, and for affected outdoor or storage areas.',
 'Ticks and fleas affect pets and people, and can multiply quickly indoors once established.',
 'Pets scratching more than usual, small jumping insects in carpets or pet bedding, bites on ankles.',
 'We treat carpets, pet resting areas, and affected outdoor spaces, and advise coordinating with your vet for pet treatment at the same time for best results.',
 'Products are chosen to be safe for homes with pets and children when used as directed; we confirm pet-safe timing with you.',
 'assets/img/treatments/ticks-fleas-card.webp',
 'tick and flea treatment', 10, 1),

('Stored-product pests','গুদামের পোকা','stored-product-pests',
 'Protection for warehouses, food storage, and raw materials from stored-product pests.',
 'Stored-product pests damage grains, fabrics, and packaged goods, which is a serious issue for factories and warehouses.',
 'Small holes in packaging or fabric, insects or larvae in stored goods, unusual dust near stored materials.',
 'We inspect storage areas and incoming goods, treat active infestations, and set up a monitoring plan so new problems are caught early — important for food-safety and export compliance.',
 'Treatment plans are built around your storage and shift schedule, with safe handling of food-grade and raw materials in mind.',
 'assets/img/treatments/stored-product-pests-card.webp',
 'stored product pest control for my warehouse', 11, 1),

('Bird control / exclusion','পাখি','bird-control',
 'Humane bird control and exclusion for factory roofs, ledges, and storage areas.',
 'Birds nesting on roofs and ledges can damage property and create hygiene issues from droppings.',
 'Nesting material on roofs or ledges, droppings on walkways or stored goods, birds roosting inside open warehouse spaces.',
 'We assess nesting and roosting sites and install humane exclusion measures (netting, spikes, or sealing of access points) suited to your building.',
 'All methods used are humane and focused on exclusion, not harm to the birds.',
 'assets/img/treatments/bird-control-card.webp',
 'bird control for my building', 12, 1),

('Fumigation','ফিউমিগেশন','fumigation',
 'Fumigation for warehouses, shipping containers, and stored goods needing full-space treatment.',
 'Some infestations in enclosed storage or shipping spaces need full-space fumigation rather than spot treatment.',
 'Infestation found throughout stored goods or a sealed space, or a requirement from a buyer/shipping standard.',
 'We assess whether fumigation is the right solution versus targeted treatment, then carry it out in a properly sealed space with full safety clearance before re-entry.',
 'Fumigation is carried out with strict access control and a confirmed clearance period before anyone re-enters the space.',
 'assets/img/treatments/fumigation-card.webp',
 'fumigation for my warehouse', 13, 1);

-- ============== FAQS (2 per treatment) ==============
INSERT INTO faqs (treatment_id, question, answer, sort_order) VALUES
(1,'Is cockroach treatment safe for our kitchen?','Yes — we use food-area-safe products and tell you what to clear or cover before each visit.',1),
(1,'How soon will we see fewer roaches?','Most sites see a big drop within days, with a follow-up visit to catch anything the first treatment missed.',2),
(2,'Will the bait stations be visible to customers or staff?','We place them out of general view where possible, and can discuss placement for sensitive areas.',1),
(2,'Do you seal entry points as well as treat?','Yes — sealing gaps is part of the plan so new rodents don''t get back in.',2),
(3,'How do I know if we have active termites, not just old damage?','Our inspection checks for live activity (mud tubes, live insects) versus old, already-treated damage.',1),
(3,'Can you repair damaged wood as well?','We can advise on repair and connect you with the right next step; the treatment itself focuses on stopping the infestation.',2),
(4,'Is fogging safe for people who live or work in the space?','Yes, once applied correctly and given time to settle — we advise on ventilation and re-entry timing.',1),
(4,'How do you stop mosquitoes from coming back?','We remove or treat standing water and breeding sites, which is usually the real long-term fix.',2),
(5,'Do we need to throw away the mattress?','Usually not — most mattresses can be treated and saved; we''ll advise if yours is an exception.',1),
(5,'How many visits does bed bug treatment usually take?','Most cases need an initial treatment plus one follow-up to confirm nothing remains.',2),
(6,'Are the ant baits safe around food?','Yes, when placed and used as directed by our team.',1),
(6,'Why do ants keep coming back after I spray myself?','Store sprays usually kill visible ants but miss the nest — we trace and treat the source instead.',2),
(7,'Can you set up an ongoing plan for our kitchen?','Yes — regular visits work well for kitchens and factories with constant waste and food handling.',1),
(7,'Do you treat drains as well as the flies themselves?','Yes, drains and waste areas are usually where the real breeding problem is.',2),
(8,'Will you also treat the insects lizards are feeding on?','Yes — we look at the underlying insect problem, since that''s usually what draws lizards in.',1),
(8,'Are lizards themselves dangerous?','Generally low-risk, but we understand most clients simply want them gone from living spaces.',2),
(9,'Which spiders or scorpions are actually risky?','We''ll flag any higher-risk species we find directly to you, with clear advice on next steps.',1),
(9,'Do you treat storage areas as well as the house itself?','Yes — storage and low-traffic areas are usually where they shelter, so we focus there too.',2),
(10,'Do you treat pets directly?','No — we treat the home and advise coordinating with your vet for the pets themselves.',1),
(10,'How fast can fleas spread indoors?','Quickly, once established in carpets — early treatment keeps it manageable.',2),
(11,'Can this help with export/food-safety compliance?','Yes — a documented inspection and treatment plan supports hygiene and food-safety standards.',1),
(11,'Do you treat incoming goods, not just the warehouse itself?','We can advise on inspecting incoming stock as part of an ongoing monitoring plan.',2),
(12,'Will the birds be harmed?','No — all methods we use are humane exclusion, not harm to the birds.',1),
(12,'Does this affect how the building looks?','Exclusion measures are chosen to be as unobtrusive as possible for your building.',2),
(13,'Is fumigation dangerous for people nearby?','The space is fully sealed and cleared with a confirmed safe re-entry period before anyone goes back in.',1),
(13,'When is fumigation needed instead of normal treatment?','Mainly for enclosed storage/shipping spaces with infestation throughout, or where a buyer standard requires it — we''ll advise if it''s really needed.',2);

-- ============== CLIENTS (R1 — 28, in PDF order) ==============
INSERT INTO clients (name, sort_order, published) VALUES
('Agami Apparel Limited',1,1),
('MNR Sweaters Ltd',2,1),
('Bravo Apparel Manufacturer Limited',3,1),
('Welldone Apparel Ltd',4,1),
('Garments Export Village Limited',5,1),
('Pandora Sweaters Ltd',6,1),
('Best Wool Sweaters Ltd',7,1),
('Raidha Collections Ltd',8,1),
('Essential Clothing Ltd (Unit 1)',9,1),
('Urmi Garments Ltd',10,1),
('Essential Clothing Ltd (Unit 2)',11,1),
('Vintage Denim Ltd',12,1),
('Meditex Industries Ltd',13,1),
('Flamingo Fashion Ltd',14,1),
('Odessa Fashions Ltd',15,1),
('Yunusco (BD) Limited',16,1),
('MNR Design Ltd',17,1),
('Jinnat Knitwear Ltd',18,1),
('Rizvi Fashions Ltd',19,1),
('Tosrifa Industries Ltd',20,1),
('Jinnat Fashion Ltd',21,1),
('Mawna Fashion Ltd',22,1),
('Thanbee Print and Parkway Packaging Ltd',23,1),
('Jinnat Knitwear Ltd (Unit 2)',24,1),
('Mawna Fashion Ltd (Unit 2)',25,1),
('Dynamic Sweaters Industries Ltd',26,1),
('Vintage Denim Apparels Ltd',27,1),
('Vintage Denim Studio Limited',28,1);

-- ============== REVIEWS (R2) ==============
INSERT INTO reviews (name, role_location, review_text, rating, show_on_home, sort_order) VALUES
('Faruk','Managing Director, Agrabad','NS Ecological Services has looked after our office for over a year. Always clean, always on time. We highly recommend them.',5,1,1),
('Rehan','Office Manager, Agrabad','They cleared the cockroach problem in our office in just one visit. No more complaints from our staff.',5,1,2),
(NULL,'Factory Manager, Kalurghat','We needed a team that could clean our factory floor without stopping production. NS Ecological Services did it perfectly.',5,1,3),
('Karim','Homeowner, Khulshi','Honest team and fair price. They treated our home for termites and the problem has not come back.',5,1,4),
(NULL,'Operations Manager, Agrabad','NS Ecological Services has looked after our office for over a year. They are always on time, careful, and polite. Our staff finally feel comfortable at work again.',5,1,5);
