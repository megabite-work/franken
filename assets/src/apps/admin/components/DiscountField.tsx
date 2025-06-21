import React, { forwardRef } from "react";
import { NumericFormat, NumericFormatProps } from "react-number-format";
import Input, { InputProps } from "@/components/ui/input";

type Props = InputProps & Partial<NumericFormatProps>;

const DiscountField = forwardRef<HTMLInputElement, Props>(
  ({ value, onValueChange, ...props }, ref) => {
    const { defaultValue, type, ...rest } = props;

    return (
      <NumericFormat
        value={value}
        onValueChange={onValueChange}
        customInput={Input}
        getInputRef={ref}
        decimalScale={0}
        suffix=" %"
        allowNegative={false}
        isAllowed={({ floatValue, value }) => {
          // Allow empty input (user deleting)
          if (value === "") return true;

          // Block negative sign (even pasted)
          if (value.includes("-")) return false;

          // Block leading zeros (except '0' itself)
          if (/^0\d+/.test(value)) return false;

          // Block if floatValue is undefined or not in range
          if (floatValue === undefined) return false;

          return floatValue >= 0 && floatValue <= 100;
        }}
        {...rest}
      />
    );
  }
);

DiscountField.displayName = "DiscountField";

export default DiscountField;
