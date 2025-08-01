import * as React from "react";
import { Slot } from "@radix-ui/react-slot";
import { cva, type VariantProps } from "class-variance-authority";

import { cn } from "@/lib/utils";
import { Loader2 } from "lucide-react";
import getIcon, { GetIconProps } from "../Icons";

const buttonVariants = cva(
  "inline-flex items-center cursor-pointer select-none justify-center gap-2 whitespace-nowrap w-full text-sm rounded-md font-semibold transition-all disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*='size-'])]:size-4 shrink-0 [&_svg]:shrink-0 outline-none focus-visible:border-primary focus-visible:ring-primary/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive",
  {
    variants: {
      variant: {
        default: "bg-primary text-primary-foreground hover:bg-primary/90",
        destructive:
          "bg-destructive text-white hover:bg-destructive/90 focus-visible:ring-destructive/20 dark:focus-visible:ring-destructive/40 dark:bg-destructive/60",
        outline:
          "border bg-background hover:bg-accent hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50",
        secondary:
          "bg-primary-foreground text-primary hover:bg-primary-foreground/90",
        ghost:
          "hover:bg-accent hover:text-accent-foreground dark:hover:bg-accent/50",
        link: "text-primary underline-offset-4 hover:underline",
      },
      size: {
        default: "h-12 px-6 py-4 has-[>svg]:px-6 text-[16px] leading-[16px]",
        sm: "h-8 rounded-md gap-1.5 px-3 has-[>svg]:px-2.5 text-[14px] leading-[14px]",
        lg: "h-10 rounded-md px-6 has-[>svg]:px-6 text-[16px] leading-[16px]",
        icon: "size-10",
        "icon-sm": "size-8 rounded-[9px]",
      },
    },
    defaultVariants: {
      variant: "default",
      size: "default",
    },
  }
);

const SlotWrapper = React.forwardRef<
  HTMLElement,
  React.ComponentPropsWithoutRef<typeof Slot>
>((props, ref) => <Slot ref={ref} {...props} />);
SlotWrapper.displayName = "SlotWrapper";

export type ButtonProps = React.ComponentProps<"button"> &
  VariantProps<typeof buttonVariants> & {
    asChild?: boolean;
    content?: React.ReactNode;
    isLoading?: boolean;
    loadingIcon?: GetIconProps;
  };

const Button = React.forwardRef<HTMLButtonElement, ButtonProps>(
  (
    {
      className,
      variant,
      size,
      asChild = false,
      content,
      isLoading = false,
      loadingIcon,
      ...props
    },
    ref
  ) => {
    const Comp = asChild ? SlotWrapper : "button";

    return (
      <Comp
        ref={ref}
        data-slot="button"
        className={cn(buttonVariants({ variant, size, className }))}
        disabled={isLoading || props.disabled}
        {...props}
      >
        {isLoading &&
          getIcon({ ...loadingIcon, name: loadingIcon?.name || "loader" })}
        {content || props.children}
      </Comp>
    );
  }
);

Button.displayName = "Button";

export { Button, buttonVariants };

export default Button;
