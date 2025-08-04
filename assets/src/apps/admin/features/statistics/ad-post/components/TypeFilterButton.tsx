import React, { useState } from "react";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import { ANNOUNCEMENT_TYPES } from "@/apps/admin/constants/options";

const TypeFilterButton = () => {
  const [values, setValues] = useState<string[]>(() => {
    const urlParams = new URLSearchParams(window.location.search);
    const typeParam = urlParams.get("type");
    return typeParam ? typeParam.split(",").filter(Boolean) : [];
  });

  const onSelect = (value: string[]) => {
    setValues(value);
    const url = new URL(window.location.href);
    if (value.length > 0) {
      url.searchParams.set("type", value.join(","));
    } else {
      url.searchParams.delete("type");
    }
    window.location.href = url.toString();
  };

  return (
    <MultiSelectField
      values={values}
      onChange={onSelect}
      placeholder="E’lon turlari"
      options={ANNOUNCEMENT_TYPES}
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

export default TypeFilterButton;
