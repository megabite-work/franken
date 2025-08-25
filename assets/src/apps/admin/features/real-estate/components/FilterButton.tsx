import React, { useState } from "react";
import { SelectField } from "@/components/ui/select";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import { Category } from "@/apps/admin/types/category";

type Props = {
  categories: Category[];
  deal_types: Array<{ value: string; label: string }>;
};

const FilterButton = ({ deal_types, categories }: Props) => {
  const params = getParamsFromUrl(["category_id", "deal_type"]);

  const [values, setValues] = useState<{
    category_id?: string;
    deal_type?: string;
  }>({
    category_id: params.category_id?.toString() ?? undefined,
    deal_type: params.deal_type?.toString() ?? undefined,
  });

  const onSelectCategory = (value: string) => {
    setValues({ ...values, category_id: value });

    redirectWithParams({
      params: {
        ...values,
        category_id: value,
      },
    });
  };

  const onSelectDealType = (value: string) => {
    setValues({ ...values, deal_type: value });

    redirectWithParams({
      params: {
        ...values,
        deal_type: value,
      },
    });
  };

  return (
    <div className="flex gap-4">
      <div className="w-[320px]">
        <SelectField
          placeholder="Mulk kategoriyasi"
          options={categories.map((category) => ({
            label: category.title.uz,
            value: category.id.toString(),
          }))}
          value={values.category_id}
          onValueChange={onSelectCategory}
        />
      </div>
      <div className="w-[240px]">
        <SelectField
          placeholder="E’lon turi"
          options={deal_types}
          value={values.deal_type}
          onValueChange={onSelectDealType}
        />
      </div>
    </div>
  );
};

export default FilterButton;
