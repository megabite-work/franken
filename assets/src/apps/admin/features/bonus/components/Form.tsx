import NumericField from "@/apps/admin/components/NumericField";
import React from "react";

const Form = () => {
  return (
    <form className="flex flex-col gap-4">
      <NumericField label="Bepul e’lon ko’rish soni" />
      <NumericField label="Bepul e’lon joylashtirish soni" />
      <NumericField label="Bepul e’lon joylashtirish muddati" />
    </form>
  );
};

export default Form;
