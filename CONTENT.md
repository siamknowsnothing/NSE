# NS Ecological Services: rebuild content kit

Extracted from the live WordPress site's backup (nsecologicalservices.com, backup dated 2026-11-18).
Old stack: WordPress 7.1 + Elementor + Hello child theme + ElementsKit + MetForm, built from the "Ultraclean" Envato template kit.

- `images/`: every image the current pages use (mostly template stock photos; see the notes below)
- `brand/`: the client's own assets uploaded Nov 2026 (logo, favicons, real pest-control photos). **Prefer these.**

---

## ★ CLIENT REQUIREMENTS (must-haves, from the client, 2026-12-13)

These are the client's basic needs. Build all four; extra upgrades are welcome on top.

### R1. Client list on the Company Profile page
The Company Profile page must have a **Client list** section (as well as the PDF download). Names are from the company profile PDF, in its order:

1. Agami Apparel Limited
2. MNR Sweaters Ltd
3. Bravo Apparel Manufacturer Limited
4. Welldone Apparel Ltd
5. Garments Export Village Limited
6. Pandora Sweaters Ltd
7. Best Wool Sweaters Ltd
8. Raidha Collections Ltd
9. Essential Clothing Ltd (Unit 1)
10. Urmi Garments Ltd
11. Essential Clothing Ltd (Unit 2)
12. Vintage Denim Ltd
13. Meditex Industries Ltd
14. Flamingo Fashion Ltd
15. Odessa Fashions Ltd
16. Yunusco (BD) Limited
17. MNR Design Ltd
18. Jinnat Knitwear Ltd
19. Rizvi Fashions Ltd
20. Tosrifa Industries Ltd
21. Jinnat Fashion Ltd
22. Mawna Fashion Ltd
23. Thanbee Print and Parkway Packaging Ltd
24. Jinnat Knitwear Ltd (Unit 2)
25. Mawna Fashion Ltd (Unit 2)
26. Dynamic Sweaters Industries Ltd
27. Vintage Denim Apparels Ltd
28. Vintage Denim Studio Limited

Design: a clean grid of name cards (logos later, if the client supplies them) with a "28+ garment & textile factories trust us" heading. Keep the list in one data file (e.g. `data/clients.js` or JSON) so it's easy to add to. A short "Trusted by" strip on the Home page can reuse the same data.

### R2. Client reviews near the bottom of the Home page
Keep a testimonials section in the lower part of the Home page, like the current site (above the final CTA/footer). Use the reviews in section 4 "Testimonials" with the live-site names: Faruk (Managing Director, Agrabad), Rehan (Office Manager, Agrabad), Karim (Homeowner, Khulshi), plus the Factory Manager (Kalurghat) and Operations Manager (Agrabad) quotes (leave unnamed, role only; client can add names in the admin panel). Slider or card row, readable on mobile. Store reviews in a data file too.

### R3. Treatments under Services
Add a **Treatments** section to the Services menu, with an index page listing every treatment and its own page (or anchored section) for each. Start with:

| Treatment | Bangla name (show alongside) |
|---|---|
| Cockroach treatment (German, American, Oriental, Brown-banded) | তেলাপোকা |
| Rat & mouse (rodent) treatment | ইঁদুর |
| Termite (Ui poka) treatment: anti-termite, inspection, damage repair | উইপোকা |
| Mosquito control | মশা |
| Bed bug treatment | ছারপোকা |
| Ant control | পিঁপড়া |
| Fly control | মাছি |
| Lizard control | টিকটিকি |
| Spider & scorpion control | মাকড়সা / বিচ্ছু |
| Ticks & fleas | এঁটেল / মাছি-পোকা ★ check wording |
| Stored-product pests (warehouses, food & raw materials) | গুদামের পোকা |
| Bird control / exclusion | পাখি |
| Fumigation | ফিউমিগেশন |

All of these are named in the company profile PDF. Each treatment page should have: what the pest is and the signs to look for, the damage or health risk, how NS treats it (use the Inspect → Plan → Treat → Prevent steps from the Pest control page), whether it's safe for kids, pets and food areas, an FAQ (2–3 questions), and a CTA with Call + WhatsApp buttons + quote form. Write it in the same plain, friendly tone as the existing copy. The client can correct Bangla names and details later in the admin panel.

Suggested menu: Services ▾ → Pest control · Treatments ▸ (list) · Cleaning service (Factory, Office, Home, Water tank, Carpet & sofa, Blinds).

### R4. WhatsApp + Phone call buttons
- **Floating buttons on every page** (bottom-right, stacked, always visible, big enough to tap on mobile): WhatsApp (green) and Call (brand green or blue).
- Also put Call and WhatsApp buttons in the header (or mobile header) and in every CTA block.
- Links:
  - WhatsApp: `https://wa.me/8801895669311?text=Hello%20NS%20Ecological%20Services%2C%20I%20need%20a%20quote%20for%20` (the live site labels 01895669311 "Chat Us") (default; client may change later)
  - Call: `tel:+8801895669310` (Call center) (default; client may change later)
  - On treatment pages, pre-fill the WhatsApp text with the treatment name (e.g. "…I need cockroach treatment").
- Defaults: the numbers above are **approved to build with**. The client may change them later from the admin panel (R5 › Settings), so don't hard-code them in pages; read them from the `settings` table.

### R5. The whole site must be CMS-editable (admin panel), hosted on WebX
The client doesn't code, so **everything must be editable from a browser admin panel.** **No Firebase, no WordPress, no framework.** Everything runs on the client's existing **WebX shared hosting (DirectAdmin, Apache, PHP + MySQL)**.

**Stack:** HTML/CSS/vanilla JS for the front end + **plain PHP 8 (PDO) + MySQL** for content, admin login, uploads and forms. No Composer/Node build step is needed on the server: the files are uploaded as-is. Check the PHP version in DirectAdmin (target PHP 8.1+).

**Pages are rendered by PHP on the server** (not JS-fetched), so Google indexes every treatment page and the site works without JavaScript.

**File structure (suggested):**
```
public_html/
  index.php  about.php  services.php  cleaning.php  profile.php  contact.php  404.php
  treatments.php            # index of all treatments
  treatment.php             # one treatment, pretty URL /treatments/cockroach via .htaccess
  .htaccess                 # pretty URLs, HTTPS + www redirect, old WordPress URL 301s, deny access to /app and /storage
  assets/css/style.css  assets/js/main.js  assets/img/…
  uploads/                  # admin-uploaded images + PDF (PHP execution disabled here via .htaccess)
  admin/                    # login.php, index.php (dashboard), one PHP file per tab, admin.css, admin.js
  app/                      # NOT web-accessible: db.php, auth.php, helpers.php, partials (header, footer, floating buttons)
  app/config.php            # DB name/user/password: NEVER committed (config.sample.php is committed instead)
  database/schema.sql       # CREATE TABLE statements
  database/seed.sql         # starter content from this CONTENT.md
```

**MySQL tables:** `settings` (key/value), `pages` (page sections: hero, about, why-us, pricing…), `treatments`, `services`, `clients`, `reviews`, `faqs` (linked to a treatment/service), `leads` (form submissions), `admins` (users), `login_attempts`.

**Roles:** `admin` (full control). Optionally 1 `staff` account that can only see and handle the Inbox.

**What the admin can edit (one tab each):**
| Tab | Editable |
|---|---|
| Settings | Phone (call), WhatsApp number + default message, emails, both office addresses, Facebook link, logo, Company Profile PDF upload |
| Home | Hero heading/text/image, intro sections, counters (hidden if empty), "Why choose us" items, pricing cards |
| Treatments | Add/edit/delete/reorder treatments: English name, Bangla name, icon/photo, short summary, full description, signs, how we treat it, safety note, FAQs, WhatsApp pre-fill text, published on/off |
| Services | Cleaning services and pest control page text + images (same fields as treatments) |
| Clients | Add/edit/delete/reorder client names (+ optional logo); shows on the Profile page grid and the Home "Trusted by" strip |
| Reviews | Add/edit/delete/reorder reviews: name, role/location, text, photo (optional), star rating, show on Home on/off |
| About | About page sections, vision/mission, team photos |
| Inbox | Quote/booking and contact form submissions: view, mark handled, reply via WhatsApp/phone/email link, delete; unread badge |

**Forms:** the quote/booking and contact forms POST to PHP, get validated server-side, and are saved into `leads`. They're also emailed to the client using PHP `mail()` or SMTP through a WebX mailbox. Spam protection: honeypot field + time check + simple rate limit per IP. After a successful submit, show a "Thanks" message with a WhatsApp button.

**Security (must-have, this is a public PHP app):**
- Passwords stored with `password_hash()` / `password_verify()`. Session cookies `HttpOnly`, `Secure`, `SameSite=Lax`. Regenerate the session ID on login. Lock out after 5 failed logins (`login_attempts`).
- **CSRF token** on every admin form and every POST.
- **PDO prepared statements only**, never string-built SQL.
- Escape all output with `htmlspecialchars()` (an `e()` helper). The admin rich text uses a small allow-list (bold, italic, lists, links) and is sanitised on save.
- Uploads: allow jpg/png/webp/pdf only, check the real MIME type, cap the size (e.g. 5 MB), rename to random names, and store them in `/uploads` with PHP execution disabled.
- `app/` and `database/` are blocked from the web (.htaccess `Require all denied`), or sit above `public_html`.
- Admin lives at `/admin/`, has `noindex`, and isn't linked in the main nav (footer link only, as on other client sites).
- First admin account created through a one-time `install.php` that deletes or locks itself after use.

**Seed data:** `database/seed.sql` (or the install step) fills the database with everything in this CONTENT.md: treatments, the 28 clients, reviews, contacts and page text. The client starts with a full site, not an empty one.

**Local development (developer's Mac):** `brew install php mysql`, import schema + seed, run `php -S localhost:8000` (with a small router for pretty URLs), or use MAMP. `app/config.php` differs between local and WebX.

**Deploying to WebX:**
1. In DirectAdmin: create a MySQL database + user, import `schema.sql` + `seed.sql` via phpMyAdmin, then create `app/config.php` on the server with those credentials.
2. Upload files to `public_html` by FTP. Better: a **GitHub Action** (FTP deploy) that uploads on every push to `main`, excluding `app/config.php`, `uploads/`, `.git`, `nsfiles/` and the kit, so pushing deploys like Vercel did. FTP credentials go in GitHub Secrets only.
3. Back up the old WordPress first (rename its files into a `_old-wordpress/` folder outside public view; keep its database until the client says delete). The client's email on the WebX plan is unaffected because the domain and DNS don't change.

---

## 0. READ FIRST: updates from the live site + company profile (checked 2026-12-13)

The live site has changed since the Nov 18 backup, and the client's own **company profile PDF** (https://nsecologicalservices.com/wp-content/uploads/2026/12/NS-Ecological-Services-Profile.pdf) has newer facts. **Where these conflict with sections 1–8 below, this section wins.** Confirm the starred (★) items with the client.

**Already fixed on the live site (don't flag these as leftovers):** "Ultra Clean" is gone, the copyright now reads "© 2026 NS Ecological Services. All Rights Reserved.", footer service links now point to Pest control and Cleaning service, and testimonials have first names.

**New nav item:** Home · Services ▾ (Pest control, Cleaning service) · About · **Company Profile** (page with the logo + PDF download link) · Contact. Keep this page, and link to the PDF.

**Contact details on the live site:**
- Email: **nses4545@gmail.com** (live site) · PDF says **nses777@gmail.com** · domain email contact@nsecologicalservices.com ★ ask which one forms and the footer should use
- Chattogram: 01895-669311 (Chat / WhatsApp), 01895-669310 (Call center)
- Dhaka: **+880 1322-640326** (the live site and PDF both say …326; the backup said …346, which is likely a typo), +880 1977-234334
- Facebook: https://www.facebook.com/nsecologicalservices/

**Dhaka office address ★:** the PDF says **Plot 21, Akash Plaza (1st Floor), Room 220, Sector 9, Uttara, Dhaka 1230** (registered office). The old Contact page said House 15, Road 12, Sector 10, Uttara. Use the PDF one unless the client says otherwise. Chattogram office stays: Trans Mowlana Tower (5th Floor), Boropul, PC Road, Halishahar, Chattogram 4100.

**Service area:** the live site now lists Dhaka, Uttara, Chattogram, Agrabad and Khulshi, so it's **Bangladesh-wide (Dhaka + Chattogram)**, not only Chattogram. Soften "Chattogram-only" lines in the copy below.

**Testimonial names (live):** Faruk, Managing Director, Agrabad · Rehan, Office Manager, Agrabad · Karim, Homeowner, Khulshi.

**From the company profile:**
- Proprietor: **Mohammad Solaiman Hossain**
- "Bangladesh government-approved pest control company", holding a Licence for Pest Control Operation on Commercial Basis and Trade Licence TRAD/DNCC/001732/2026 (a good trust badge for the footer or About page)
- Vision: "To be a company of caring professional people, delivering only the best class of service."
- Mission: provide "the highest quality service of unmatched value" through a dedicated, trained workforce
- **Full service list** (bigger than the old site's):
  - Pest control (mosquitoes, cockroaches, spiders, ants, rodents, tree pests; food-safety compliance)
  - Industrial pest control (factories, warehouses, ports)
  - Termite inspection, treatment and damage repair
  - Professional cleaning (floors, glass, general)
  - Water tank cleaning (6-stage, eco-friendly process)
  - Carpet cleaning
  - Sofa, chair and divan cleaning
  - Vertical and venetian blind cleaning and supply
- Clients: around 30 apparel/textile firms, e.g. Agami Apparel Ltd, Bravo Apparel Manufacturer Ltd, Meditex Industries Ltd, Vintage Denim Ltd. Use these as a real "Trusted by" strip in place of the logoipsum carousel ★ (get logos/permission).
- So "Carpet Cleaning" in the old booking form is actually a real service. Form options should be: Pest control, Termite treatment, Factory/industrial cleaning, Office cleaning, Home cleaning, Water tank cleaning, Carpet & sofa cleaning, Other.

**Counters:** all show 0 on the live site (the animation never got numbers). Leave them out until the client gives real figures ★.

---

## 1. Business facts

| | |
|---|---|
| Name | NS Ecological Services |
| What | Pest control + professional cleaning for factories, offices and homes |
| Area | Chattogram (all areas). Neighbourhoods mentioned: Agrabad, Kalurghat, Khulshi. Second office in Dhaka (Uttara) |
| Email | contact@nsecologicalservices.com (admin: admin@nsecologicalservices.com) |
| Domain | nsecologicalservices.com |

**Offices (from the Contact page, these look real):**
- **Chattogram:** Trans Mowlana Tower (5th Floor), Boropul, PC Road, Halishahar, Chattogram 4100. Phone +880 1895-669311, +880 1895-669310
- **Dhaka:** House 15, Road 12, Sector 10, Uttara, Dhaka 1230. Phone +880 1322-640346, +880 1977-234334

Map embed search term used: "Trans Mowlana Tower" (the old site misspelled it "TRANS MAOLANA TOWER").

---

## 2. Brand

**Logo:** `brand/NS-Ecological-Services-Logo.png` (1296×1213, transparent). It shows a dark-green house with an "NS" monogram, a tree with brown trunk and green leaves, and a sky-blue swoosh. Wordmark: "NS ECOLOGICAL SERVICES" in dark green.
Favicons: `brand/favicon-16x16-1.png`, `brand/favicon-32x32-1.png`.

**Colours from the Elementor kit:**
| Token | Hex | Note |
|---|---|---|
| Main | `#033F15` | dark green, matches logo |
| Dark | `#0A3F87` | navy (template leftover; logo has no navy) |
| Accent | `#FF5E15` | orange (template leftover) |
| Sky | `#C3E5EF` | light blue, close to the logo swoosh |
| Background | `#F0EDFA` | lavender tint (template) |
| Text | `#7A7A7A` | |
| Muted on dark | `#BEBEBE` | |

From the logo itself: leaf green ≈ `#2DB52A`, sky blue ≈ `#3FC3F0`, trunk brown ≈ `#8B4513`. A green / sky-blue palette fits the brand better than the old navy and orange.

**Font:** DM Sans (all headings and body).

---

## 3. Sitemap (current)

```
Home            /
Services ▾
  Pest control       /pest-control        (menu also links /services/pest-control/)
  Cleaning service   /cleaning-service
About           /about
Contact         /contact
```
Footer links to `/services/after-builders-cleaning/`, `/end-of-tenancy-cleaning/`, `/office-cleaning/`, `/school-cleaning/` and `/commercial-cleaning/`. **None of these pages exist** (template leftovers, all 404). The service pages' sidebar also lists Factory cleaning, Office cleaning and Home cleaning, which have no pages either.

Suggested services for the rebuild, based on what the copy describes: Pest control, Factory & industrial cleaning, Office cleaning, Home cleaning & pest treatment, Deep cleaning.

---

## 4. Page copy

### HOME

**Hero**
- Eyebrow: Welcome to NS Ecological Services
- H1: Your trusted partner for a clean, *pest-free* space
- Body: Pests in your factory? Dust and dirt in your office? Too busy to deal with it? We handle it for you. At NS Ecological Services, we help businesses and factories in Chattogram stay clean, safe, and pest-free. Our trained team uses safe products and careful methods. We check every corner, because a clean space should also be a healthy one. Our pest control and cleaning services in Chattogram are local, reliable, and ready to help.
- Buttons: **Get a free quote** · **Contact us**
- Social proof: avatar stack + "250k+ Satisfied clients" (unrealistic, confirm with client)
- Quick links: Pest control · Factory cleaning · Office cleaning · Home cleaning
- Hero testimonial slider: see Testimonials below

**Feature strip**
- **Trained professionals**: Skilled, uniformed staff who know the job well.
- **Safe and effective**: Safe products that work, and that protect your people, your goods, and your home.
- **Fair and clear pricing**: No hidden costs. Just honest quotes.

**About us**
- H2: About *us*
- We started with a simple goal: to give Chattogram a pest control and cleaning service people can truly trust. Over time, we built our name on reliability, careful work, and happy customers. Our team members are not just staff. They are trained professionals who take pride in their work. They treat every factory, office, and home with care and respect.
- **Local and reliable**: We proudly serve businesses and families across Chattogram.
- **We work with you in mind**: Your comfort and safety come first, from the first visit to the final check.
- Button: About us · Counter: Years of Experience (35+ here, 25+ further down; **conflict, confirm**)

**Our services** (4 cards)
- **Pest control**: Cockroaches, rats, termites, ants, mosquitoes, and more. We find the cause, treat it, and help stop it from coming back.
- **Factory cleaning**: Deep, safe cleaning for production floors, warehouses, and storage areas. We plan around your shifts so work does not stop.
- **Office cleaning**: A clean office helps your team work better. Our regular cleaning plans keep your workplace fresh, tidy, and professional.
- **Home cleaning and pest treatment**: Full home cleaning and pest treatment for flats and houses. Get a cleaner, safer home without the stress.
- Intro: Pests and dirt can slow down a business. They can hurt your products, your staff, and your name. That is why we offer pest control and cleaning built for factories, offices, and homes. Every space is different, so every plan is made to fit your needs.

**Free quote section**
- H2: Professional pest control and cleaning by *experts*
- When you choose NS Ecological Services, you get more than a quick spray or a wipe-down. You get trained people who care about the result. We know your time is valuable and your standards are high. Our team uses proven methods and safe products. We can do a one-time deep clean or set up a regular plan. Either way, the work is done properly, on time, and made to fit your space.
- Button: Book your free quote today · "Call us anytime" + phone · "Rated 5 by our clients"
- Contains the **Book Appointment form** (below)

**Our projects**
- We help businesses across Chattogram stay clean, safe, and pest-free. Here is a look at our work.
- **Factory and industrial sites**: We keep production areas, warehouses, and stores clean and free of pests. This helps protect your goods and meet hygiene standards.
- **Offices and commercial buildings**: From small offices to big corporate floors, we keep workplaces neat, fresh, and safe.
- **Homes and apartments**: We bring the same careful service to family homes, with safe treatment for children and pets.
- Client-logo carousel (all placeholder "logoipsum" logos, so drop it or get real logos)

**Why choose us**
- At NS Ecological Services, we don't just clean and spray. We solve the problem. We combine local knowledge with professional standards, so you see real results. Trust starts with a skilled team. Our staff are trained, background-checked, and use safe, modern methods. We back our work with clear pricing, flexible timing, and a promise to return if the problem comes back.
- **Locally loved, professionally run**: We are based in Chattogram and understand what our community needs.
- **Safe and effective**: Products that work well and are safe for people, pets, and the environment.
- **No-nonsense service**: Clear communication, on-time visits, and steady quality every time.
- **Pricing plans**: Fair rates and no hidden fees. Custom quotes based on your space and schedule.

**Pricing** (all "Custom quote", no prices)
- H2: Fair rates and no hidden *fees*
- **Pest control**: Full inspection to find the source · Safe products for people, pets, and food areas · Follow-up visits so pests stay gone · A clear quote before we start
- **Cleaning plans**: Plans for factories, offices, and homes · Floors, washrooms, kitchens, and surfaces · Evenings, weekends, and after-shift visits · Trained, uniformed team members
- **Home care**: Home cleaning and pest treatment · Safe for children and pets · One-time visits or a regular plan · A plan made to fit your space
- Each: button "Get a free quote"

**Our team**
- Friendly, uniformed professionals who take pride in their work. They keep your space clean, safe, and pest-free.
- 4 cards: "Team member / Trained and uniformed" (stock photos, no names)

**Video + counters**
- Video popup: https://www.youtube.com/watch?v=VhBl3dHT5SY (template demo video; confirm or remove)
- Counters: 25+ Years of experience · 3.5K Projects complete · 10K+ Satisfied clients · 2K+ Awards won (unrealistic) · 20+ Winning awards · 800+ / 1000+ Total customers · 500+ Team members. **All numbers inconsistent, so get real figures from the client.**

**What clients say**
- Real feedback from clients who trust NS Ecological Services for their pest control and cleaning needs.

### Testimonials (no names on the old site, only roles)
1. *Managing Director, Agrabad*: "NS Ecological Services has looked after our office for over a year. Always clean, always on time. We highly recommend them."
2. *Office Manager, Agrabad*: "They cleared the cockroach problem in our office in just one visit. No more complaints from our staff."
3. *Factory Manager, Kalurghat*: "We needed a team that could clean our factory floor without stopping production. NS Ecological Services did it perfectly."
4. *Homeowner, Khulshi*: "Honest team and fair price. They treated our home for termites and the problem has not come back."
5. *Operations Manager, Agrabad*: "NS Ecological Services has looked after our office for over a year. They are always on time, careful, and polite. Our staff finally feel comfortable at work again."

---

### ABOUT

- Eyebrow: About us
- H1: About NS Ecological Services: pest control and cleaning in *Chattogram*
- Chattogram is a port city. It is warm, wet, and always moving. That is good for business. It is also perfect for cockroaches, rats, termites, and mosquitoes. We started NS Ecological Services because we saw the same story again and again. A business sprays once, the pests come back, and the cycle repeats. We wanted to break that cycle. So we look at the whole space, find why the problem started, and fix it at the root. Then we keep the space clean so it stays fixed. Our trained teams work in factories, offices, and homes across Chattogram. We use safe products and careful methods, and we explain every step in plain words.

**Our vision**
- H2: The first name Chattogram *calls*
- We want to be the first name Chattogram calls for pest control and professional cleaning. Not just because we clean well, but because we help you prevent the next problem too. A clean, pest-free space protects your goods, your staff, and your good name. We believe healthy spaces help people and businesses do better work. We aim to bring clear pricing, safe methods, and real follow-up to a trade where those things are rare.
- **Prevention before cure**: We don't just remove pests. We find what attracts them and close the door for good.
- **Local knowledge, professional standards**: We know Chattogram's weather, buildings, and industries. We bring that knowledge to every job, with honesty and safety first.
- Button: Get a free quote

**Call back** (with Book Appointment form)
- H2: A clear quote before we *start*
- We give you a clear quote before we start. We show up on time. And if the problem comes back, so do we.

**Our team**
- H2: Trained people who *care*
- Behind every clean floor and pest-free store room is a trained, uniformed team member. They are not random hired hands. They are part of the NS Ecological Services family. They learn the job properly, respect your space, and care about the result. Whether it is a factory floor, a busy office, or a family home, they treat it the way they would treat their own.

**Our promise**
- H2: Our *promise*
- You should not have to chase us, or wonder if the job was done right. We give you a clear quote before we start. We use products that are safe for people, pets, and the environment. We show up on time. And if the problem comes back, so do we. Don't just take our word for it. Here is what Chattogram says about NS Ecological Services.
- Testimonial #5 above, plus the same video and counters as Home

---

### CONTACT

- H1: Contact *Us* (old eyebrow "Time has changed" is template filler, so drop it)
- Have questions or need more information? We're always happy to hear from you. Reach out to our team, and we'll be glad to assist you with your inquiries.
- **Get in touch**: We're here to help! Get in touch with our team for inquiries, business opportunities, or support. Visit one of our offices or contact us by phone. We look forward to hearing from you.
- Two office cards (see section 1) + Google Map
- **Send Message**: Have a question or need assistance? Send us a message using the form below. Our team will get back to you as soon as possible. (Contact form)

---

### PEST CONTROL (/pest-control)

- Eyebrow: Pest control
- H1: Pest control in Chattogram: protect your space for *good*
- Intro: Spotted a cockroach in the store room? Or heard something in the ceiling at night? Here is the hard truth: if you see one pest, there are usually many more hiding. In Chattogram's warm, wet weather, they multiply fast. Our pest control service finds the nest, treats the cause, and helps keep them away. So you can get back to work and sleep easy.

**Professional pest control for factories, offices, and homes**
At NS Ecological Services, we offer careful, targeted pest control in Chattogram. Whether it is a garment factory in Kalurghat, an office in Agrabad, or a flat in Khulshi, our team inspects the whole space first. We look at drains, storage areas, gaps, and entry points. Then we build a plan that fits your building and your pest problem. We do not guess. We find the source, and we fix it.

**Complete pest control that covers every detail**
We use safe, proven methods and modern equipment to deal with the pests that cause the most trouble. From kitchens and storage rooms to drains and rooftops, we check every spot where pests like to hide. We also work around your schedule. Factories can book after shifts. Offices can book after hours. Homes can pick a time that suits the family. Every treatment is done by trained team members, and we follow up to make sure it worked.

**Pests we treat:** Cockroaches · Rats and mice · Termites · Ants · Mosquitoes · Bed bugs · Flies · Other common pests on request

**How our pest control works**
1. **Inspect.** We visit your space and check for signs of pests, entry points, and risk areas.
2. **Plan.** We explain what we found and give you a clear plan and price.
3. **Treat.** Our trained team carries out the treatment with safe, targeted methods.
4. **Prevent.** We share simple tips and book a follow-up so the problem does not return.

**Key benefits of our pest control service**
- Full inspection to find the real source of the problem
- Treatment plans made for factories, offices, and homes
- Safe products and methods for people, pets, and food areas
- Help to protect stock, goods, and raw materials from damage
- Support for hygiene and food safety standards
- Termite protection for buildings and wooden items
- Flexible timing, including evenings, weekends, and after-shift visits
- Follow-up visits to make sure pests stay gone
- Clear quotes with no hidden costs

**Trusted pest control in Chattogram for long-term protection**
With NS Ecological Services, you are not just paying for a one-time spray. You are getting a team that cares about the result. We treat pests at the root, check our work, and come back if you need us. Pests can damage your goods, your health, and your name. We help you protect all three.

**CTA:** Need pest control near you? We cover all of Chattogram. Fast, careful, and made for your space. Call us today for a free quote. [Get your free quote]

Sidebar: All services list + "Get your free quote" box (old sidebar had placeholder "+58 585 857 5084 / example@gmail.com", so use the real contacts).

---

### CLEANING SERVICE (/cleaning-service)

- Eyebrow: Cleaning service
- H1: Professional cleaning services in *Chattogram*
- Intro: Dust on the machines. Stains on the carpet. A washroom nobody wants to use. A dirty space sends a message, and it is rarely a good one. Our cleaning service takes this job off your list. We clean deep, we clean safely, and we work around your day. You get a space that looks good, feels fresh, and keeps people healthy.

**Spotless factories, offices, and homes**
At NS Ecological Services, we offer careful, professional cleaning for factories, offices, and homes. Whether it is a production floor in Kalurghat, an office in Agrabad, or a flat in Khulshi, our team cleans from top to bottom. We follow a clear checklist for every job, so nothing gets missed. Every space is different, so every plan is made to fit.

**Thorough cleaning that covers every detail**
We use professional tools and safe cleaning products to remove dust, grease, stains, and germs that normal cleaning leaves behind. From floors and walls to washrooms, kitchens, and storage areas, we clean it all. We also plan around you. Factories can book between shifts so work does not stop. Offices can book after hours. Homes can pick a time that suits the family. Our team is trained, uniformed, and ready to deliver steady results every visit.

**Our cleaning services**
- **Factory and industrial cleaning**: Deep cleaning for production floors, warehouses, loading areas, and storage rooms. A clean site is safer for workers and better for your products.
- **Office cleaning**: Daily, weekly, or monthly plans to keep desks, floors, meeting rooms, and washrooms fresh and tidy.
- **Home cleaning**: Regular or one-time cleaning for flats and houses, including kitchens, bathrooms, bedrooms, and living areas.
- **Deep cleaning**: A full top-to-bottom clean for spaces that need extra care, such as after renovation, before a move, or after a long time without cleaning.

**How our cleaning service works**
1. **Visit.** We check your space and learn what you need.
2. **Quote.** You get a clear plan and a fair price.
3. **Clean.** Our trained team does the job on time, using a full checklist.
4. **Check.** We review the work with you and fix anything you want done again.

**Key benefits of our cleaning service**
- Full cleaning plans made for factories, offices, and homes
- Floors scrubbed, mopped, and vacuumed, including corners and edges
- Washrooms cleaned and sanitised, including taps, tiles, and toilets
- Kitchens and pantries cleaned, including surfaces and sinks
- Desks, switches, handles, and door frames wiped down
- Windows, glass, and frames cleaned inside
- Safe products that are gentle on people, pets, and surfaces
- Flexible timing, including evenings, weekends, and after-shift visits
- Trained, uniformed team members
- Clear quotes with no hidden costs

**Trusted cleaning in Chattogram you can count on**
With NS Ecological Services, you are not just getting a quick wipe-down. You are getting a team that cares about the result. We show up on time, work with care, and check our work. A clean space helps your people feel better and work better. We make that easy.

**CTA:** Need cleaning near you? We cover all of Chattogram. Fast, careful, and made for your space. Call us today for a free quote. [Get your free quote]

---

## 5. Forms

**Contact form** (Contact page): Name · Phone · Email · Service (House Cleaning / Office Cleaning / Industry Cleaning) · Message · [Submit]

**Book appointment / free quote form** (Home + About): Name* · Phone* · Service* (old options: Residential Cleaning / Commercial cleaning / Carpet Cleaning / Office Cleaning, template options that **don't include pest control**) · Date* · Time · [Book now]
→ Suggested options: Pest control, Factory cleaning, Office cleaning, Home cleaning, Deep cleaning.

Old site sent mail via WP Mail SMTP. Only 1 form entry exists in the DB.

---

## 6. Footer
- Logo + "NS Ecological Services"
- Our services (use the real ones; old links were dead)
- Contact: contact@nsecologicalservices.com + real phones
- Old footer said "Copyright © 2025 AnikaDigital", which is the previous developer's credit. Replace with "© 2026 NS Ecological Services".
- Privacy Policy, Terms & Conditions (both linked to `#`, so no pages exist)

---

## 7. Template leftovers: don't carry these over
- Header site title **"Ultra Clean"** and "Book Your Cleaner" box
- Fake phones: +1 (234) 567-8910 / 8912, +880 123 456 789, +58 585 857 5084, example@gmail.com
- Contact eyebrow "Time has changed"
- Footer service links to 5 non-existent pages (After Builders, End of Tenancy, School, Commercial…)
- Image file names containing "London" (UK template stock), placeholder.png icons, logoipsum client logos
- Inflated or contradictory counters (250k+ clients, 2K+ awards, 25 vs 35 years)
- Book form service options (Carpet Cleaning etc.)
- Demo YouTube video
- No SEO plugin was installed (no meta descriptions), so write fresh titles and descriptions

## 8. Images
**`brand/` (client's own, Nov 2026, use these first):**
- `NS-Ecological-Services-Logo.png`: main logo
- `NS-Ecological-Services.png`: logo variant
- `Bangladesh-Pext-Control.webp`, `Pest-Control-Bangladesh.webp`, `Pest-Control-Services.webp`, `Pest-control-Service.webp`, `Professional-Pest-Control-Service.webp`, `Confident-Pest-Control-Technician.webp`: pest-control photos (good for the hero / pest page)

**`images/` (used on current pages, mostly template stock):**
- Avatars `team-18…21.jpg`, team cards `Team-14.jpg`, `team-15…17.jpg`
- Service and project cards: `Office-Cleaning.webp`, `School-Cleaning.webp`, `Commercial-Cleaning-Contracts.webp`, `Commercial-Kitchen-Cleaners.webp`, `Retail-Cleaning.webp`, `Hospitality-Cleaning.jpeg`, `Our-projects-1/2.jpg`, `services-6.jpg`, `Why-Choose-Cleaner-Required.webp`, `Cleaning-Services-London.webp`, `After-Builders-Cleaning/Cleaner-London.webp`, `Services-1-1-1.png`
- Client-logo carousel: `1.png`, `1-1.png`, `2.png`, `4.png`, `logoipsum-218-3.png` (placeholders)
