import React, { forwardRef, useState } from "react";
import Input, { InputProps } from "@/components/ui/input";
import { EyeIcon, EyeOffIcon } from "lucide-react";

const PasswordField = forwardRef<HTMLInputElement, InputProps>((props, ref) => {
  const [showPassword, setShowPassword] = useState(false);

  return (
    <div className="relative">
      <Input
        {...props}
        type={showPassword ? "text" : "password"}
        ref={ref}
        className="pr-10"
      />
      {showPassword ? (
        <EyeIcon
          className="absolute right-4 top-1/2 -translate-y-1/2 text-muted-foreground"
          onClick={() => setShowPassword(!showPassword)}
        />
      ) : (
        <EyeOffIcon
          className="absolute right-4 top-1/2 -translate-y-1/2 text-muted-foreground"
          onClick={() => setShowPassword(!showPassword)}
        />
      )}
    </div>
  );
});

export default PasswordField;
