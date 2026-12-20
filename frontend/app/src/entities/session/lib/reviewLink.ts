export function reviewId(path: string) {
  return /^\/moderation\/([1-9]\d*)\/?$/.exec(path)?.[1];
}

export function loginDestination(staff: boolean, home: string, review: unknown) {
  return staff && typeof review === 'string' && /^[1-9]\d*$/.test(review)
    ? '/moderation/' + review
    : home;
}
