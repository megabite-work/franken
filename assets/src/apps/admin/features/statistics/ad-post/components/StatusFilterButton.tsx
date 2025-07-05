import React, { useState } from "react";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import { STATUS_TYPES } from "@/apps/admin/constants/options";

const StatusFilterButton = () => {
  const [values, setValues] = useState<string[]>(() => {
    const urlParams = new URLSearchParams(window.location.search);
    const statusParam = urlParams.get("status");
    return statusParam ? statusParam.split(",").filter(Boolean) : [];
  });

  const onSelect = (value: string[]) => {
    setValues(value);
    const url = new URL(window.location.href);
    if (value.length > 0) {
      url.searchParams.set("status", value.join(","));
    } else {
      url.searchParams.delete("status");
    }
    window.location.href = url.toString();
  };

  return (
    <MultiSelectField
      values={values}
      onChange={onSelect}
      placeholder="Status"
      options={STATUS_TYPES}
      classes={{
        trigger:
          "bg-primary-foreground hover:bg-primary-foreground hover:cursor-pointer !text-primary font-semibold",
        icon: "text-primary",
      }}
      dropdownMenuProps={{
        align: "end",
      }}
    />
  );
};

export default StatusFilterButton;
