import React, { useState } from "react";
import Button from "@/components/ui/button";
import { PlayIcon, SnowFlakeIcon } from "@/components/Icons";
import { Loader2 } from "lucide-react";
import apiClient from "@/utils/api";
import { showToast } from "@/components/ToastProvider";

type Props = {
  isFrozen: boolean | null;
  url: {
    submit: string;
  };
};

const FreezeButton: React.FC<Props> = (props) => {
  const { isFrozen: initialIsFrozen, url } = props;
  const [isLoading, setIsLoading] = useState<boolean>(false);
  const [isFrozen, setIsFrozen] = useState<boolean>(initialIsFrozen ?? false);

  const onClick = () => {
    setIsLoading(true);
    apiClient
      .patch(url.submit)
      .then(() => {
        setIsFrozen(!isFrozen);

        showToast({
          variant: "success",
          message: isFrozen ? "E'lon aktivlashtirildi" : "E'lon to'xtatildi",
        });
      })
      .catch(() => {})
      .finally(() => setIsLoading(false));
  };

  if (isFrozen) {
    return (
      <Button
        variant="success"
        size="lg"
        onClick={onClick}
        disabled={isLoading}
      >
        Aktvlashtirish
        {isLoading ? (
          <Loader2 className="size-6 animate-spin" />
        ) : (
          <PlayIcon className="size-6 text-success-contrast" />
        )}
      </Button>
    );
  }

  return (
    <Button
      variant="secondary"
      size="lg"
      onClick={onClick}
      disabled={isLoading}
    >
      To'xtatish
      {isLoading ? (
        <Loader2 className="size-6 animate-spin" />
      ) : (
        <SnowFlakeIcon className="size-6 text-primary" />
      )}
    </Button>
  );
};

export default FreezeButton;
