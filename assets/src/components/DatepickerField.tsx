import React, { useState } from "react";
import { Button } from "@/components/ui/button";
import { Calendar } from "@/components/ui/calendar";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import { CalendarIcon } from "@/components/Icons";
import { cn } from "@/lib/utils";

function formatDate(date: Date | undefined) {
  if (!date) {
    return "";
  }
  return date.toLocaleDateString("ru-RU");
}

type Props = {
  name?: string;
  label?: string;
  date?: Date;
  setDate?: (date?: Date) => void;
  error?: boolean;
};

const DatepickerField = ({ label, date, setDate, error }: Props) => {
  const [open, setOpen] = useState(false);
  const [month, setMonth] = useState<Date | undefined>(date);
  const [value, setValue] = useState(formatDate(date));

  return (
    <div className="relative">
      <Popover open={open} onOpenChange={setOpen}>
        <PopoverTrigger asChild>
          <Button
            id="date-picker"
            variant="outline"
            className={cn(
              "justify-start text-muted-foreground font-normal !px-[16px]",
              value && "text-foreground"
            )}
          >
            <CalendarIcon className={cn("size-6 text-muted")} />
            {value || label || "Select date"}
          </Button>
        </PopoverTrigger>
        <PopoverContent
          className="w-auto overflow-hidden p-0"
          align="end"
          alignOffset={-8}
          sideOffset={10}
        >
          <Calendar
            mode="single"
            selected={date}
            captionLayout="dropdown"
            month={month}
            onMonthChange={setMonth}
            onSelect={(selectedDate) => {
              setDate?.(selectedDate);
              setValue(formatDate(selectedDate));
              setOpen(false);
            }}
          />
        </PopoverContent>
      </Popover>
      {error && (
        <span className="text-sm text-red-500 mt-2 pl-2">Required</span>
      )}
    </div>
  );
};

DatepickerField.displayName = "DatepickerField";

export default DatepickerField;
