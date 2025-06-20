import React, { useState } from "react";
import RichTextEditor from "@/apps/admin/components/RichTextEditor";
import UploadFile from "@/apps/admin/components/UploadFile";
import Button from "@/components/ui/button";
import Input from "@/components/ui/input";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";

const Form = () => {
  const [agreeDialog, setAgreeDialog] = useState<boolean>(false);

  return (
    <form>
      <div className="max-w-[374px] flex flex-col gap-4">
        <Input placeholder="Banner nomi" />
        <Input placeholder="Joylashuv tartibi" />
        <Input placeholder="Havola" />
      </div>
      <h3 className="heading-3 mb-4 mt-8">Rasmi</h3>
      <UploadFile
        uploadedFile={{
          url: "https://images.pexels.com/photos/32633540/pexels-photo-32633540.jpeg?auto=compress&cs=tinysrgb&w=1200&lazy=load",
          name: "image.jpg",
          size: 100,
          type: "image/jpeg",
        }}
      />
      <h3 className="heading-3 mb-4 mt-8">Xabar matni</h3>
      <RichTextEditor />
      <div className="flex gap-4 mt-8">
        <Button
          type="button"
          className="w-max"
          onClick={() => setAgreeDialog(true)}
        >
          Jo'natish
        </Button>
        <Button className="w-max" variant="secondary">
          Bekor qilish
        </Button>
      </div>
      <Dialog open={agreeDialog} onOpenChange={setAgreeDialog}>
        <DialogContent aria-describedby={undefined}>
          <DialogHeader>
            <DialogTitle>Xabarni jo’natmoqchimisiz?</DialogTitle>
          </DialogHeader>
          <div className="flex items-center justify-end gap-4 mt-10">
            <Button type="button" variant="secondary" size="lg" className="w-max" onClick={() => setAgreeDialog(false)}>
              Bekor qilish
            </Button>
            <Button type="button" size="lg" className="w-max">
              Tasdiqlash
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </form>
  );
};

export default Form;
