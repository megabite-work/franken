import React, { useState } from "react";

import { Button } from "@/components/ui/button";
import {
  DropdownMenu,
  DropdownMenuCheckboxItem,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { SortIcon } from "@/components/Icons";
import { Option } from "@/types";
import { redirectWithQuery } from "@/utils/redirect";

type SortButtonProps = {
  options: Option[];
  defaultValue?: string;
};

export default function SortButton({ options, defaultValue }: SortButtonProps) {
  const [value, setValue] = useState<string | null>(defaultValue ?? null);

  const handleValueChange = (value: string) => {
    setValue(value);
    redirectWithQuery(window.location.pathname, { sort: value });
  };

  return (
    <DropdownMenu>
      <DropdownMenuTrigger asChild>
        <Button
          size="lg"
          variant="secondary"
        >
          Saralash <SortIcon className="size-6 text-primary" />
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent
        align="end"
        className="w-[var(--radix-dropdown-menu-trigger-width)] p-0 min-w-[240px]"
      >
        {options.map((option) => (
          <DropdownMenuCheckboxItem
            key={option.value}
            checked={value === option.value}
            onCheckedChange={() => handleValueChange(option.value)}
          >
            {option.label}
          </DropdownMenuCheckboxItem>
        ))}
      </DropdownMenuContent>
    </DropdownMenu>
  );
}
