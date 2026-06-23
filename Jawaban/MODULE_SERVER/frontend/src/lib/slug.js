/**
 * Converts a free-form title into a slug matching the backend's
 * validation rule (lowercase letters, numbers, and hyphens only).
 */
export function slugify(value) {
  return value
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/\s+/g, '-')
    .replace(/-+/g, '-')
    .replace(/^-|-$/g, '');
}
