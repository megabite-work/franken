import React, { forwardRef } from "react";
import { NumericFormat, NumericFormatProps } from "react-number-format";
import Input, { InputProps } from "@/components/ui/input";

type Props = InputProps & Partial<NumericFormatProps>;

const NumericField = forwardRef<HTMLInputElement, Props>(
  ({ value, onValueChange, ...props }, ref) => {
    const { defaultValue, type, ...rest } = props;

    return (
      <NumericFormat
        value={value}
        onValueChange={onValueChange}
        customInput={Input}
        getInputRef={ref}
        {...rest}
      />
    );
  }
);

NumericField.displayName = "NumericField";

export default NumericField;
