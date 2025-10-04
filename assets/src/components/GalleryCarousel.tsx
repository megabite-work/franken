import React, { useState } from "react";

import {
  Carousel,
  CarouselContent,
  CarouselItem,
} from "@/components/ui/carousel";
import GalleryCarouselModal from "./GalleryCarouselModal";
import Button from "./ui/button";
import { TrashIcon } from "./Icons";
import apiClient from "@/utils/api";
import { Loader2 } from "lucide-react";
import { UploadedFile } from "@/types/file";

type Props = {
  files?: Array<UploadedFile>;
  url: {
    submit: string;
  };
};

function GalleryCarousel(props: Props) {
  const { files: defaultFiles = [], url } = props;
  const [open, setOpen] = useState<boolean>(false);
  const [files, setFiles] = useState<Array<UploadedFile>>(defaultFiles);
  const [selectedFile, setSelectedFile] = useState<UploadedFile>(files[0]);
  const [isLoading, setIsLoading] = useState<UploadedFile | null>(null);

  const handleDelete = (file: UploadedFile) => {
    setIsLoading(file);

    const images = files.filter((i) => i.url !== file.url);

    const body = {
      images,
    };

    apiClient
      .patch(url.submit, body)
      .then(() => {
        setFiles(images);
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(null);
      });
  };

  if (files.length === 0) {
    return null;
  }

  return (
    <>
      <GalleryCarouselModal
        open={open}
        setOpen={setOpen}
        files={files}
        selectedFile={selectedFile}
        setSelectedFile={setSelectedFile}
      />
      <Carousel
        opts={{
          align: "start",
        }}
        className="w-full max-w-min"
      >
        <CarouselContent>
          {files.map((item, index) => (
            <CarouselItem key={index} className="basis-[172px] shrink-0 grow-0">
              <div className="flex flex-col gap-1">
                <div
                  className="cursor-pointer group rounded-[8px] overflow-hidden relative"
                  onClick={() => {
                    setSelectedFile(item);
                    setOpen(true);
                  }}
                >
                  <div className="absolute top-2 right-2 z-10">
                    <Button
                      type="button"
                      variant="destructive"
                      size="icon-sm"
                      onClick={(e) => {
                        e.stopPropagation();
                        handleDelete(item);
                      }}
                      disabled={isLoading?.url === item.url}
                    >
                      {isLoading?.url === item.url ? (
                        <Loader2 className="size-4 animate-spin" />
                      ) : (
                        <TrashIcon />
                      )}
                    </Button>
                  </div>
                  <img
                    src={item.url}
                    alt={item.title}
                    loading="lazy"
                    className="object-cover w-full h-[128px] rounded-[8px] group-hover:scale-110 transition-all ease-linear duration-300"
                  />
                </div>
                <p className="paragraph-sm !text-muted line-clamp-1">
                  {item.title}
                </p>
              </div>
            </CarouselItem>
          ))}
        </CarouselContent>
      </Carousel>
    </>
  );
}

export default GalleryCarousel;
