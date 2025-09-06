import * as React from "react";
import { Button } from "@/components/ui/button";
import { Calendar } from "@/components/ui/calendar";
import Input from "@/components/ui/input";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import { CalendarIcon } from "@/components/Icons";

function formatDate(date: Date | undefined) {
  if (!date) {
    return "";
  }
  return date.toLocaleDateString("ru-RU");
}

function isValidDate(date: Date | undefined) {
  return !!date && !isNaN(date.getTime());
}

type Props = {
  name?: string;
  label?: string;
  date?: Date;
  setDate?: (date?: Date) => void;
  floatLabel?: boolean;
  error?: boolean;
};

const DatepickerField = React.forwardRef<HTMLInputElement, Props>(
  ({ name, label, date, setDate, floatLabel, error }, ref) => {
    const [open, setOpen] = React.useState(false);
    const [month, setMonth] = React.useState<Date | undefined>(date);
    const [value, setValue] = React.useState(formatDate(date));

    return (
      <div className="relative">
        <Input
          ref={ref}
          value={value}
          name={name}
          label={label}
          className="pr-10"
          floatLabel={floatLabel}
          error={error}
          onChange={(e) => {
            const inputDate = new Date(e.target.value);
            setValue(e.target.value);
            if (isValidDate(inputDate)) {
              setDate?.(inputDate);
              setMonth(inputDate);
            }
          }}
          onKeyDown={(e) => {
            if (e.key === "ArrowDown") {
              e.preventDefault();
              setOpen(true);
            }
          }}
        />
        <Popover open={open} onOpenChange={setOpen}>
          <PopoverTrigger asChild>
            <Button
              id="date-picker"
              variant="ghost"
              className="absolute top-1/2 right-2 size-6 -translate-y-1/2"
            >
              <CalendarIcon className="size-6 text-muted" />
              <span className="sr-only">Select date</span>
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
      </div>
    );
  }
);

DatepickerField.displayName = "DatepickerField";

export default DatepickerField;
