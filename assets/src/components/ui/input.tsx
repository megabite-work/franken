import * as React from "react";

import { cn } from "@/lib/utils";

type Props = React.ComponentProps<"input"> & {
  label?: string;
  error?: boolean;
};

function Input({ className, type, label, error, ...props }: Props) {
  return (
    <div className="relative">
      <input
        {...props}
        type="text"
        id={props.name}
        className={cn(
          "block text-[16px] leading-[16px] text-foreground rounded-lg px-4 pb-[7px] pt-[23px] focus:pb-[6px] focus:pt-[22px] w-full border-1 border-input appearance-none focus:outline-none focus-visible:border-primary focus:ring-[4px] focus:ring-primary/30 focus:border-2 peer transition-[color,box-shadow] focus:px-[15px]",
          {
            "bg-bg-error border-border-error": error,
            "bg-input-disabled border-input-border-disabled": props.disabled,
          },
          className
        )}
        placeholder=" "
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
        >
          {label}
        </label>
      )}
    </div>
  );
}

export default Input;
