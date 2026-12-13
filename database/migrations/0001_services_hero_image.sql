-- Adds a second, optional image slot to services: a split-layout page-hero
-- photo (hero_image_path), separate from the existing image_path (used in
-- the rich-text body and in Home's "Our services" cards). Lets a pest
-- control / cleaning page show two different real photos instead of one
-- repeated or an empty hero column.
-- Safe to run on an existing install; already applied to a fresh install
-- via schema.sql.
ALTER TABLE services ADD COLUMN hero_image_path VARCHAR(255) NULL AFTER image_path;
