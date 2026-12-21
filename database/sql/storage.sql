-- ============================================================================
-- storage.sql  -  Supabase Storage bucket + storage policies for profile pictures.
-- Run in the Supabase SQL editor (storage schema only exists on Supabase).
-- Local PostgreSQL has no storage buckets: locally the app stores files on disk,
-- in storage/app/public/avatars, served through `php artisan storage:link`.
--
-- Policy design: Laravel has its own login (not Supabase Auth), so the anon and
-- authenticated roles must NEVER write. Uploads are done server-side with the
-- Supabase S3 access keys (service role), which bypass RLS. Everyone may READ avatars.
-- ============================================================================
INSERT INTO storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
VALUES ('avatars', 'avatars', true, 10485760, ARRAY['image/jpeg', 'image/png', 'image/webp'])   -- 10 MB, same as ProfileRequest
ON CONFLICT (id) DO UPDATE
  SET public = EXCLUDED.public, file_size_limit = EXCLUDED.file_size_limit, allowed_mime_types = EXCLUDED.allowed_mime_types;

DROP POLICY IF EXISTS "avatars are publicly readable" ON storage.objects;
CREATE POLICY "avatars are publicly readable"
  ON storage.objects FOR SELECT TO public
  USING (bucket_id = 'avatars');

-- No INSERT / UPDATE / DELETE policy is created on purpose:
-- with RLS on, "no policy" means "denied" for anon and authenticated.

-- Proof:  SELECT policyname, cmd, roles FROM pg_policies WHERE schemaname = 'storage' AND tablename = 'objects';
