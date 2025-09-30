import React, { useState } from "react";
import { CheckIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import apiClient from "@/utils/api";
import { Loader2 } from "lucide-react";
import { ModeratorType } from "@/apps/admin/features/moderator/types/moderator.types";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  id: number;
  moderator_type: ModeratorType;
  url: {
    submit: string;
    redirect?: string;
  };
  disabled?: boolean;
};

const CompleteButton = ({ id, moderator_type, url, disabled }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const onComplete = () => {
    const body = {
      id,
      moderator_type,
    };
    setIsLoading(true);
    apiClient
      .patch(url.submit, body)
      .then(() => {
        if (url.redirect) {
          redirectWithParams({
            pathname: url.redirect,
            params: {},
          });

          return;
        }

        window.location.reload();
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  return (
    <Button size="sm" disabled={disabled} onClick={onComplete}>
      {isLoading ? (
        <Loader2 className="size-4 animate-spin" />
      ) : (
        <CheckIcon className="size-4 text-inherit" />
      )}
      Tasdiqlash
    </Button>
  );
};

export default CompleteButton;
