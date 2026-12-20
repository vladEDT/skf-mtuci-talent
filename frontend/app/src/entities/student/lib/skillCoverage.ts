export function skillCoverage(tags: string[], skills: string[]) {
  const normalized = (tag: string) => tag.trim().toLowerCase();
  const requested = new Set(tags.map(normalized));
  const matched = [
    ...new Map(
      skills.filter(item => requested.has(normalized(item))).map(item => [normalized(item), item])
    ).values(),
  ];
  return {
    matched,
    percent: requested.size ? Math.round((100 * matched.length) / requested.size) : null,
  };
}
