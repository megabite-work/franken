export function timeDiff(dateInput: string | Date): string {
  const date = new Date(dateInput);
  const now = new Date();

  const diffMs = now.getTime() - date.getTime();
  const diffHours = diffMs / (1000 * 60 * 60); // milliseconds → hours
  const absHours = Math.abs(diffHours);

  // Determine if it's past or future
  const isPast = diffMs > 0;

  if (absHours < 24) {
    const hours = Math.floor(absHours);
    const label = hours === 1 ? "hour" : "hours";
    return isPast ? `${hours} ${label} ago` : `in ${hours} ${label}`;
  }

  const days = Math.floor(absHours / 24);
  const label = days === 1 ? "day" : "days";
  return isPast ? `${days} ${label} ago` : `in ${days} ${label}`;
}
