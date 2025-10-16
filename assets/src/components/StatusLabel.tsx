import React from "react";
import { STATUS_TYPES } from "@/apps/admin/constants/options";
import { Status } from "@/types/status";
import { cn } from "@/lib/utils";
import { timeDiff } from "@/utils/date";
import { DetailedDate } from "@/types/date";
import { parse } from "date-fns";

type Props = {
  status: Status;
  createdAt?: DetailedDate;
  hasCircle?: boolean;
};

const STATUS_COLORS: Record<Status, string> = {
  [Status.STATUS_CREATED]: "#6E7375",
  [Status.STATUS_SENT_TO_MODERATION]: "#D67507",
  [Status.STATUS_PENDING]: "#D67507",
  [Status.STATUS_ACCEPTED]: "#008557",
  [Status.STATUS_REJECTED]: "#CA244D",
  [Status.STATUS_ACTIVE]: "#008557",
  [Status.STATUS_NOT_ACTIVE]: "#CA244D",
  [Status.STATUS_DELETED]: "#CA244D",
  [Status.STATUS_EXPIRED]: "#CA244D",
};

const TIME_DIFF_STATUSES = [
  Status.STATUS_SENT_TO_MODERATION,
  Status.STATUS_PENDING,
];

const StatusLabel = (props: Props) => {
  const { status, createdAt, hasCircle } = props;
  const foundStatus = STATUS_TYPES.find((option) => option.value === status);

  console.log({ props });

  if (!foundStatus) return null;

  const showTimeDiff = TIME_DIFF_STATUSES.includes(status);

  return (
    <div className="flex items-center gap-2">
      {hasCircle && (
        <div
          className="size-3 rounded-full"
          style={{ backgroundColor: STATUS_COLORS[status] }}
        />
      )}
      <p
        className={cn("label-sm-regular")}
        style={{ color: STATUS_COLORS[status] }}
      >
        {foundStatus.label}{" "}
        {showTimeDiff && createdAt
          ? `(${timeDiff(
              parse(createdAt.date, "yyyy-MM-dd HH:mm:ss.SSSSSS", new Date())
            )})`
          : ""}
      </p>
    </div>
  );
};

export default StatusLabel;
