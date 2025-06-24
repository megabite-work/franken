import React, { useMemo } from "react";

import { Button } from "@/components/ui/button";
import {
  DropdownMenu,
  DropdownMenuCheckboxItem,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { ChevronDownIcon } from "@/components/Icons";
import { Option } from "@/types";
import { cn } from "@/lib/utils";

type MultiSelectFieldProps = {
  options: Option[];
  placeholder?: string;
  values: string[];
  onChange: (values: string[]) => void;
  className?: string;
};

export function MultiSelectField({
  options,
  placeholder,
  values,
  onChange,
  className,
}: MultiSelectFieldProps) {
  const handleValueChange = (value: string) => {
    onChange(
      values.includes(value)
        ? values.filter((v) => v !== value)
        : [...values, value]
    );
  };

  const getPlaceholder = useMemo(() => {
    if (values.length === 0) {
      return placeholder;
    }

    if (values.length === 1) {
      return options.find((option) => option.value === values[0])?.label;
    }

    return `${values.length} options`;
  }, [values, options, placeholder]);

  return (
    <DropdownMenu>
      <DropdownMenuTrigger asChild>
        <Button
          variant="outline"
          className={cn(
            "justify-between font-normal hover:bg-transparent cursor-auto !px-4",
            className,
            {
              "!text-muted-foreground": values.length === 0,
            }
          )}
        >
          {getPlaceholder}
          <ChevronDownIcon className="size-6 shrink-0" />
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent className="w-[var(--radix-dropdown-menu-trigger-width)] p-0">
        {options.map((option) => (
          <DropdownMenuCheckboxItem
            key={option.value}
            checked={values.includes(option.value)}
            onCheckedChange={() => handleValueChange(option.value)}
            onSelect={(e) => e.preventDefault()}
          >
            {option.label}
          </DropdownMenuCheckboxItem>
        ))}
      </DropdownMenuContent>
    </DropdownMenu>
  );
}
