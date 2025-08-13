import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { redirectWithParams } from "@/apps/admin/utils/url";
import { Tariff, TariffUpdateType } from "../types/tariff.types";
import { format } from "date-fns";
import { showToast } from "@/apps/admin/components/ToastProvider";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  tariff: Tariff;
  toast?: boolean;
};

const Switch = ({ tariff, url, toast = true }: Props) => {
  const [checked, setChecked] = useState<boolean>(tariff?.isActive ?? false);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    const body: TariffUpdateType = {
      title: tariff?.title?.uz ?? null,
      limit: tariff?.limit ?? null,
      price: tariff?.price ?? 0,
      sale: tariff?.sale ?? null,
      billing_cycle: tariff?.billingCycle ?? null,
      type: tariff?.type ?? null,
      expires_at: tariff?.expiresAt?.date
        ? format(tariff.expiresAt.date, "dd.MM.yyyy")
        : null,
      is_active: checked,
    };

    apiClient
      .patch(url.submit, body)
      .then(() => {
        if (toast) {
          showToast({
            variant: "success",
            message: "Status updated successfully",
          });

          return;
        }

        redirectWithParams({
          pathname: url.redirect,
          params: {},
        });
      })
      .catch(() => {
        setChecked(!checked);
      });
  };

  return <SwitchPrimitive checked={checked} onCheckedChange={onChange} />;
};

export default Switch;
