import React from "react";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";

import {
  Carousel,
  CarouselContent,
  CarouselItem,
} from "@/components/ui/carousel";

import { cn } from "@/lib/utils";
import { UploadedFile } from "@/types/file";

type Props = {
  open: boolean;
  setOpen: (open: boolean) => void;
  files: UploadedFile[];
  selectedFile: UploadedFile;
  setSelectedFile: (file: UploadedFile) => void;
};

const GalleryCarouselModal = ({
  open,
  setOpen,
  files,
  selectedFile,
  setSelectedFile,
}: Props) => {
  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogContent
        aria-describedby={undefined}
        onPointerDownOutside={(e) => e.preventDefault()}
        className="sm:max-w-none w-max"
      >
        <DialogHeader>
          <DialogTitle>360° video va rasmlar</DialogTitle>
        </DialogHeader>
        <div className="flex flex-col gap-4 w-[768px]">
          <img
            src={selectedFile.url}
            alt={selectedFile.title}
            className="w-full h-[585px] object-cover rounded-[8px]"
          />
          <Carousel
            opts={{
              align: "start",
            }}
            className="w-full"
          >
            <CarouselContent>
              {files.map((file, index) => (
                <CarouselItem
                  key={index}
                  className="basis-[134px] shrink-0 grow-0"
                >
                  <div className="flex flex-col gap-1">
                    <button
                      type="button"
                      className="cursor-pointer relative"
                      onClick={() => setSelectedFile(file)}
                    >
                      <img
                        src={file.url}
                        alt={file.title}
                        loading="lazy"
                        className={cn(
                          "object-cover w-full h-[88px] rounded-[8px]"
                        )}
                      />
                      {file.url !== selectedFile.url && (
                        <div className="absolute inset-0 bg-black/60 rounded-[8px]"></div>
                      )}
                    </button>
                  </div>
                </CarouselItem>
              ))}
            </CarouselContent>
          </Carousel>
        </div>
      </DialogContent>
    </Dialog>
  );
};

export default GalleryCarouselModal;
