import * as React from "react";

import { cn } from "@/lib/utils";

type BaseProps = Omit<React.ComponentProps<"input">, "placeholder"> & {
  label?: string;
  error?: boolean;
  leftIcon?: React.ReactNode;
};

type FloatLabelProps = {
  floatLabel: true;
  placeholder?: never;
};

type RegularProps = {
  floatLabel?: false;
  placeholder?: string;
};

export type InputProps = BaseProps & (FloatLabelProps | RegularProps);

const Input = React.forwardRef<HTMLInputElement, InputProps>(
  ({ className, type, label, error, floatLabel, leftIcon, ...props }, ref) => {
    return (
      <div className="relative">
        {leftIcon && (
          <span className="absolute left-4 top-1/2 -translate-y-1/2">
            {leftIcon}
          </span>
        )}
        <input
          ref={ref}
          {...props}
          type={type}
          id={props.name}
          className={cn(
            "block text-[16px] h-12 leading-[16px] text-foreground bg-white rounded-lg px-4 w-full border-1 border-input appearance-none focus:outline-none focus-visible:border-primary focus:ring-[4px] focus:ring-primary/30 focus:border-2 peer transition-[color,box-shadow] focus:px-[15px]",
            {
              "bg-bg-error border-border-error": error,
              "bg-input-disabled border-input-border-disabled": props.disabled,
              "pb-[7px] pt-[23px] focus:pb-[6px] focus:pt-[22px]": floatLabel,
              "pb-[15px] pt-[15px] focus:pb-[14px] focus:pt-[14px]":
                !floatLabel,
              "pl-12 focus:pl-[47px]": leftIcon,
            },
            className
          )}
          placeholder={props.placeholder || " "}
        />
        {label && (
          <label
            htmlFor={props.name}
            className={cn(
              "absolute text-[16px] leading-4 text-muted-foreground duration-300 transform scale-75 top-2 z-10 origin-[0] start-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2 peer-focus:scale-75 peer-focus:top-2 peer-focus:-translate-y-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto cursor-text pointer-events-auto",
              {
                "text-error": error,
              }
            )}
            style={{
              transition: "all 0.3s cubic-bezier(0.4, 0, 0.2, 1)",
            }}
          >
            {label}
          </label>
        )}
      </div>
    );
  }
);

Input.displayName = "Input";

export default Input;
