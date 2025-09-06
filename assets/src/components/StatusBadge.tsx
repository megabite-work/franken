import React from "react";
import { STATUS_TYPES } from "../apps/admin/constants/options";

type Props = {
  status: (typeof STATUS_TYPES)[number]["value"];
};

const StatusBadge = ({ status }: Props) => {
  const foundStatus = STATUS_TYPES.find((s) => s.value === status);

  if (!foundStatus) return null;

  return (
    <div className="flex items-center gap-2">
      {foundStatus.icon}
      <p className="label-sm-regular">{foundStatus.label}</p>
    </div>
  );
};

export default StatusBadge;
