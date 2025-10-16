import { formatDistance } from "date-fns";

export function timeDiff(dateInput: string | Date): string {
  return formatDistance(new Date(dateInput), new Date(), { addSuffix: true });
}
