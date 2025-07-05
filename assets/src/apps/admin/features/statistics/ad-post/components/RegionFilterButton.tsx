import React, { useState } from "react";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { ChevronDownIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import { Checkbox } from "@/components/ui/checkbox";
import { Label } from "@/components/ui/label";

type Props = {
  republic?: boolean;
  region?: boolean;
  district?: boolean;
};

const RegionFilterButton = ({
  republic = false,
  region = false,
  district = false,
}: Props) => {
  const [open, setOpen] = useState(false);

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  return (
    <DropdownMenu open={open} onOpenChange={handleOpenChange}>
      <DropdownMenuTrigger asChild>
        <Button variant="secondary">
          Hudud
          <ChevronDownIcon className="size-6 text-primary" />
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent align="end" className="flex flex-col gap-2">
        {republic && (
          <div className="flex items-center gap-3 mb-2">
            <Checkbox id="all" />
            <Label htmlFor="all">Butun Respublika</Label>
          </div>
        )}
        {region && <SelectField placeholder="Viloyat" options={[]} />}
        {district && <SelectField placeholder="Tuman/shahar" options={[]} />}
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

export default RegionFilterButton;
