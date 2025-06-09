import { PROPERTY_TYPES } from "@/apps/admin/constants/options";
import { ImageIcon } from "@/components/Icons";
import Input from "@/components/ui/input";
import { SelectField } from "@/components/ui/select";
import React from "react";

const Form = () => {
  return (
    <form>
      <div className="max-w-[374px] flex flex-col gap-4">
        <SelectField placeholder="Mulk turi" options={PROPERTY_TYPES} />
        <SelectField placeholder="Xizmat turi" options={[]} />
        <Input placeholder="Xizmat nomi" />
        <Input placeholder="Joylashuv tartibi" />
        <h3 className="heading-3 mt-4">Xizmat rasmi</h3>
        <div className="flex gap-6">
          <div className="h-30 w-30 shrink-0 rounded-[14px] bg-primary-foreground flex items-center justify-center">
            <ImageIcon className="size-[42px] text-primary" />
          </div>
          <div className="w-[305px] shrink-0">
            <p className="text-sm leading-[150%] text-muted">Rasm 600x600 hajmda hamda JPG,PNG yoki GIF formatda bo’lishi kerak.</p>
          </div>
        </div>
      </div>
    </form>
  );
};

export default Form;
