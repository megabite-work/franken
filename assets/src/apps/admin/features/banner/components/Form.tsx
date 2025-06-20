import React from "react";
import UploadFile from "@/apps/admin/components/UploadFile";
import Button from "@/components/ui/button";
import Input from "@/components/ui/input";

const Form = () => {
  return (
    <form>
      <div className="max-w-[374px] flex flex-col gap-4">
        <Input placeholder="Banner nomi" />
        <Input placeholder="Joylashuv tartibi" />
        <Input placeholder="Havola" />
      </div>
      <h3 className="heading-3 mb-4 mt-8">Rasmi</h3>
      <UploadFile />
      <div className="flex gap-4 mt-8">
        <Button className="w-max">Tasdiqlash</Button>
        <Button className="w-max" variant="secondary">Bekor qilish</Button>
      </div>
    </form>
  );
};

export default Form;
