import React, { useState } from "react";
import { Button } from "@/components/ui/button";
import { ArrowUpRightIcon, ChevronDownIcon } from "@/components/Icons";
import { cn } from "@/lib/utils";
import { SelectField } from "@/components/ui/select";
import Input from "@/components/ui/input";
import { Checkbox } from "@/components/ui/checkbox";
import { Label } from "@/components/ui/label";

const FilterForm = () => {
  const [isOpen, setIsOpen] = useState<boolean>(true);

  const toggle = (state?: boolean) => {
    setIsOpen((prev) => state ?? !prev);
  };

  return (
    <form className="rounded-md bg-accent overflow-hidden">
      <div className="flex justify-between items-center gap-4 p-6">
        <h3 className="heading-3">Ma’lumotlarni kiriting</h3>
        <Button type="button" size="icon-sm" onClick={() => toggle()}>
          <ChevronDownIcon
            className={cn(
              "size-4 text-white transition-transform duration-300 ease-in-out",
              {
                "rotate-180": isOpen,
              }
            )}
          />
        </Button>
      </div>
      <div
        className={cn(
          "grid transition-all duration-300 ease-in-out grid-rows-[0fr] opacity-0",
          {
            "grid-rows-[1fr] opacity-100": isOpen,
          }
        )}
      >
        <div className="overflow-hidden">
          <div className="p-6 pt-0">
            <h5 className="heading-5">Asosiy ma’lumotlar</h5>
            <div className="mt-4 flex gap-4 flex-wrap">
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Mulk turi"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Viloyat"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Shaxar"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Xonalar soni"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Qavati"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Qavatlar soni"
                triggerClassName="w-max"
              />
              <Input label="Qurilgan yili" floatLabel name="qurilgan_yili" />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Qurilish materiallari"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Turar-joy tafsilotlari"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Uy planirovkasi"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Ta’miri va jihozi"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Infratuzilma"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Qo’shimcha qulayliklar"
                triggerClassName="w-max"
              />
              <SelectField
                options={[{ label: "Option 1", value: "option_1" }]}
                placeholder="Yaqin obyektlar"
                triggerClassName="w-max"
              />
            </div>
            <h5 className="heading-5 mt-10">
              Narx bo’yicha qo’shimcha shartlar
            </h5>
            <div className="mt-4 flex gap-6 flex-wrap">
              <div className="flex items-center gap-3">
                <Checkbox id="other" className="bg-white" />
                <Label htmlFor="other">Narx kelishiladi</Label>
              </div>
              <div className="flex items-center gap-3">
                <Checkbox id="other" className="bg-white" />
                <Label htmlFor="other">Ayrboshlash mavjud</Label>
              </div>
              <div className="flex items-center gap-3">
                <Checkbox id="other" className="bg-white" />
                <Label htmlFor="other">Nasiya savdo orqali </Label>
              </div>
              <div className="flex items-center gap-3">
                <Checkbox id="other" className="bg-white" />
                <Label htmlFor="other">Ipoteka</Label>
              </div>
              <div className="flex items-center gap-3">
                <Checkbox id="other" className="bg-white" />
                <Label htmlFor="other">Bozordan arzon</Label>
              </div>
            </div>
            <h5 className="heading-5 mt-10">Narx diapazoni</h5>
            <div className="mt-4 flex gap-6 flex-wrap">
              <Input label="Dan" floatLabel name="min_narx" />
              <Input label="Gacha" floatLabel name="max_narx" />
            </div>
            <div className="mt-6">
              <Button className="w-max" size="lg">
                Tahlil qilish
              </Button>
            </div>
          </div>
        </div>
      </div>
    </form>
  );
};

export default FilterForm;
