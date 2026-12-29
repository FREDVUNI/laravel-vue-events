let pendingSectionId = null;

export function setPendingScroll(id) {
  pendingSectionId = id;
}

export function consumePendingScroll() {
  const id = pendingSectionId;
  pendingSectionId = null;
  return id;
}
