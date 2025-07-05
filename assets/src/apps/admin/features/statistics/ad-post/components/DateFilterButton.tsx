import React, { useState } from "react";
import { DateRange } from "react-day-picker";
import { addDays } from "date-fns";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { CalendarIcon } from "@/components/Icons";
import { DatePickerWithRange } from "@/apps/admin/components/RangeDatepickerField";

const FilterButton = () => {
  const [open, setOpen] = useState(false);
  const [date, setDate] = React.useState<DateRange | undefined>({
    from: new Date(2025, 0, 20),
    to: addDays(new Date(2025, 0, 20), 20),
  });

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  return (
    <DropdownMenu open={open} onOpenChange={handleOpenChange}>
      <DropdownMenuTrigger asChild>
        <Button size="icon" variant="secondary" className="size-12">
          <CalendarIcon className="size-6 text-primary" />
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent align="end" className="flex flex-col gap-2">
        <DatePickerWithRange
          popoverContentProps={{ align: "end" }}
          date={date}
          setDate={setDate}
        />
        <div className="flex gap-2 mt-4">
          <Button
            size="lg"
            variant="secondary"
            className="w-max"
            onClick={() => handleOpenChange(false)}
          >
            Bekor qilish
          </Button>
          <Button size="lg" className="w-max">
            Filterni qo'llash
          </Button>
        </div>
      </DropdownMenuContent>
    </DropdownMenu>
  );
};

export default FilterButton;
