import React, { useState } from "react";
import { SelectField } from "@/components/ui/select";

type Props = {
  options: { label: string; value: string }[];
  defaultValue?: string;
}

const SelectorButton = ({ options, defaultValue }: Props) => {
  const [value, setValue] = useState<string>(defaultValue || '');

  const onSelect = (value: string) => {
    setValue(value);
    window.location.href = value;
  };

  return <SelectField options={options} value={value} onValueChange={onSelect} />;
};

export default SelectorButton;
