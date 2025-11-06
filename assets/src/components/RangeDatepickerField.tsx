import * as React from "react";
import { format } from "date-fns";
import { CalendarIcon } from "lucide-react";
import { DateRange, SelectRangeEventHandler } from "react-day-picker";
import * as PopoverPrimitive from "@radix-ui/react-popover";
import { cn } from "@/lib/utils";
import { Button } from "@/components/ui/button";
import { Calendar } from "@/components/ui/calendar";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import { CloseIcon } from "./Icons";

type Props = React.HTMLAttributes<HTMLDivElement> & {
  popoverContentProps?: React.ComponentProps<typeof PopoverPrimitive.Content>;
  formatStr?: string;
  date?: DateRange;
  setDate?: SelectRangeEventHandler | undefined;
  placeholder?: string;
  buttonProps?: React.ComponentProps<typeof Button>;
};

const RangeDatePickerField = ({
  className,
  popoverContentProps,
  formatStr = "LLL dd, y",
  date,
  setDate,
  placeholder,
  buttonProps,
}: Props) => {
  return (
    <div className={cn("grid gap-2", className)}>
      <Popover>
        <PopoverTrigger asChild>
          <Button
            id="date"
            variant={"outline"}
            className={cn(
              "w-full justify-start text-left font-normal",
              !date && "text-muted-foreground"
            )}
            {...buttonProps}
          >
            <CalendarIcon />
            {date?.from ? (
              date.to ? (
                <>
                  {format(date.from, formatStr)} - {format(date.to, formatStr)}
                </>
              ) : (
                format(date.from, formatStr)
              )
            ) : (
              <span>{placeholder || "Pick a date"}</span>
            )}
          </Button>
        </PopoverTrigger>
        <PopoverContent
          className="w-auto p-0"
          align="start"
          {...popoverContentProps}
        >
          <div className="flex px-3 pt-3 justify-end">
            <PopoverPrimitive.PopoverClose asChild>
              <Button variant="outline" size="icon">
                <CloseIcon className="size-4 hover:text-destructive" />
              </Button>
            </PopoverPrimitive.PopoverClose>
          </div>
          <Calendar
            initialFocus
            mode="range"
            defaultMonth={date?.from}
            selected={date}
            onSelect={setDate}
            numberOfMonths={2}
          />
        </PopoverContent>
      </Popover>
    </div>
  );
};

export default RangeDatePickerField;
