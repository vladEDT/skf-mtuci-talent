export function projects(experience?: string | null) {
  return (
    experience
      ?.trim()
      .split(/\r?\n\s*\r?\n/)
      .filter(Boolean)
      .map(block => {
        const [title = '', ...lines] = block.split(/\r?\n/);
        return { title, description: lines.join('\n') };
      }) ?? []
  );
}
