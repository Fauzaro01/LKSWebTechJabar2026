/**
 * Reads a block field's value by its slug (e.g. "destination",
 * "cover_image"). Returns an empty string when not filled in yet.
 */
export function fieldValue(block, slug) {
  const field = block.fields.find((f) => f.slug === slug);
  return field?.value ?? '';
}
