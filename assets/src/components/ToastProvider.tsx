import React, { useEffect } from "react";
import { toast, Toaster } from "sonner";
import { CloseIcon, InfoCircleIcon } from "@/components/Icons";
import { cn } from "@/lib/utils";

type Variant = "success" | "info" | "warning" | "error";

const variantStyles: Record<Variant, string> = {
  success:
    "text-green-800 border-t-4 border-green-300 bg-green-50 dark:text-green-400 dark:bg-gray-800 dark:border-green-800",
  info: "text-blue-800 border-t-4 border-blue-300 bg-blue-50 dark:text-blue-400 dark:bg-gray-800 dark:border-blue-800",
  warning:
    "text-yellow-800 border-t-4 border-yellow-300 bg-yellow-50 dark:text-yellow-400 dark:bg-gray-800 dark:border-yellow-800",
  error:
    "text-red-800 border-t-4 border-red-300 bg-red-50 dark:text-red-400 dark:bg-gray-800 dark:border-red-800",
};

const iconStyles: Record<Variant, string> = {
  success: "text-green-800",
  info: "text-blue-800",
  warning: "text-yellow-800",
  error: "text-red-800",
};

const variantIcons: Record<Variant, JSX.Element> = {
  success: <InfoCircleIcon className="size-5 text-inherit" />,
  info: <InfoCircleIcon className="size-5 text-inherit" />,
  warning: <InfoCircleIcon className="size-5 text-inherit" />,
  error: <InfoCircleIcon className="size-5 text-inherit" />,
};

const closeButtonStyles: Record<Variant, string> = {
  success:
    "bg-green-50 text-green-500 focus:ring-green-400 p-1.5 hover:bg-green-200  dark:text-green-400 dark:hover:bg-gray-700 dark:bg-gray-800",
  info: "bg-blue-50 text-blue-500 focus:ring-blue-400 p-1.5 hover:bg-blue-200  dark:text-blue-400 dark:hover:bg-gray-700 dark:bg-gray-800",
  warning:
    "bg-yellow-50 text-yellow-500 focus:ring-yellow-400 p-1.5 hover:bg-yellow-200  dark:text-yellow-400 dark:hover:bg-gray-700 dark:bg-gray-800",
  error:
    "bg-red-50 text-red-500 focus:ring-red-400 p-1.5 hover:bg-red-200  dark:text-red-400 dark:hover:bg-gray-700 dark:bg-gray-800",
};

export function showToast({
  message,
  variant = "info",
}: {
  message: string;
  variant: Variant;
}) {
  toast.custom((t) => (
    <div
      className={`min-w-[400px] flex items-center p-4 ${variantStyles[variant]}`}
    >
      <span className={cn("shrink-0", iconStyles[variant])}>
        {variantIcons[variant]}
      </span>
      <p className="ms-2 text-sm font-medium">{message}</p>
      <button
        onClick={() => toast.dismiss(t)}
        className={cn(
          "ms-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 inline-flex items-center justify-center h-8 w-8",
          closeButtonStyles[variant]
        )}
      >
        <CloseIcon className="size-5 text-inherit" />
      </button>
    </div>
  ));
}

type Props = {
  message?: {
    error?: string[];
    info?: string[];
    success?: string[];
    warning?: string[];
  };
};

const ToastProvider = ({ message }: Props) => {
  useEffect(() => {
    if (message) {
      Object.entries(message).forEach(([variant, messages]) => {
        messages.forEach((message) => {
          showToast({ message, variant: variant as Variant });
        });
      });
    }
  }, [message]);

  return <Toaster position="top-right" duration={5 * 1000} />;
};

export default ToastProvider;
