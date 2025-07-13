import React, { useState } from "react";
import { SelectField } from "@/components/ui/select";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import { DealType } from "@/apps/admin/types/deal-type";
import { Category } from "@/apps/admin/types/category";
import { ANNOUNCEMENT_TYPES } from "@/apps/admin/constants/options";

type Props = {
  categories: Category[];
  deal_types: DealType[];
};

const FilterButton = ({ deal_types, categories }: Props) => {
  const params = getParamsFromUrl(["category_id", "deal_type"]);

  const [values, setValues] = useState<{
    category_id: string;
    deal_type: string;
  }>({
    category_id: "1",
    deal_type: "sale",
    ...params,
  });

  const filteredDealTypes = deal_types.filter(
    (item) => item.category.id == Number(values?.category_id)
  );

  const onSelectCategory = (value: string) => {
    setValues({ ...values, category_id: value });

    const selectedCategoryDealTypes = deal_types.filter(
      (item) => item.category.id == Number(value)
    );

    const selectedCategoryDealType: string =
      selectedCategoryDealTypes.length > 0
        ? selectedCategoryDealTypes[0].deal_type
        : "";

    redirectWithParams({
      params: {
        ...values,
        category_id: value,
        deal_type: selectedCategoryDealType,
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
      {filteredDealTypes.length > 0 && (
        <div className="w-[240px]">
          <SelectField
            placeholder="E’lon turi"
            options={filteredDealTypes.map((type) => ({
              label:
                ANNOUNCEMENT_TYPES[
                  type.deal_type as keyof typeof ANNOUNCEMENT_TYPES
                ],
              value: type.deal_type,
            }))}
            value={values.deal_type}
            onValueChange={onSelectDealType}
          />
        </div>
      )}
    </div>
  );
};

export default FilterButton;
