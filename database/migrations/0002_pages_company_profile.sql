-- Company Profile page gets CMS-editable repeatable sections (gallery, etc.)
-- the same way Home and About already do, via the pages table's existing
-- page/section_key pattern. Just widens the page ENUM; no new columns.
ALTER TABLE pages MODIFY page ENUM('home','about','company-profile') NOT NULL;
