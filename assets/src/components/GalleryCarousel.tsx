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
import { Loader2, PlayCircleIcon } from "lucide-react";
import { UploadedFile } from "@/types/file";
import VideoPlayerModal from "./VideoPlayerModal";

type Props = {
  images?: Array<UploadedFile>;
  videos?: Array<UploadedFile> | null;
  url?: {
    submit: string;
  };
  disabled?: boolean;
  hidden?: boolean;
};

function GalleryCarousel(props: Props) {
  const { url, disabled, hidden } = props;
  const images = props.images ?? [];
  const videos = props.videos ?? [];
  
  const [open, setOpen] = useState<{
    image: boolean;
    video: boolean;
  }>({
    image: false,
    video: false,
  });
  const [isLoading, setIsLoading] = useState<{
    image: number | null;
    video: number | null;
  }>({
    image: null,
    video: null,
  });

  const [files, setFiles] = useState<{
    images: UploadedFile[];
    videos: UploadedFile[];
    selectedImage: UploadedFile;
    selectedVideo: UploadedFile | null;
  }>({
    images: images,
    videos: videos,
    selectedImage: images.find((item) => item.subtype === "main") ?? images[0],
    selectedVideo: null,
  });

  type MediaType = "images" | "videos";

  const handleDeleteMedia = (type: MediaType, index: number) => {
    if (!url?.submit) return;

    setIsLoading({ ...isLoading, [type]: index });

    const filteredFiles = files[type].filter((_item, i) => i !== index);

    const body = { [type]: filteredFiles };

    apiClient
      .patch(url.submit, body)
      .then(() => {
        setFiles({ ...files, [type]: filteredFiles });
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading({ ...isLoading, [type]: null });
      });
  };

  const hasNoFiles =
    Boolean(files.images.length === 0) && Boolean(files.videos.length === 0);

  if (hasNoFiles) {
    return null;
  }

  return (
    <>
      <GalleryCarouselModal
        open={open.image}
        setOpen={(state) => {
          setOpen({ ...open, image: state });
        }}
        files={files.images}
        selectedFile={files.selectedImage}
        setSelectedFile={(file) => {
          setFiles({
            ...files,
            selectedImage: file,
          });
        }}
      />
      <VideoPlayerModal
        src={files.selectedVideo?.url}
        poster={files.selectedVideo?.url}
        open={open.video}
        setOpen={(state) => {
          setOpen({ ...open, video: state });
        }}
      />
      <Carousel
        opts={{
          align: "start",
        }}
        className="w-full max-w-min"
      >
        <CarouselContent>
          {files.images.map((item, index) => (
            <CarouselItem key={index} className="basis-[172px] shrink-0 grow-0">
              <div className="flex flex-col gap-1">
                <div
                  className="cursor-pointer group rounded-[8px] overflow-hidden relative"
                  onClick={() => {
                    setFiles({
                      ...files,
                      selectedImage: item,
                    });
                    setOpen({ ...open, image: true });
                  }}
                >
                  {!hidden && (
                    <div className="absolute top-2 right-2 z-10">
                      <Button
                        type="button"
                        variant="destructive"
                        size="icon-sm"
                        onClick={(e) => {
                          e.stopPropagation();
                          handleDeleteMedia("images", index);
                        }}
                        disabled={isLoading.image === index || disabled}
                      >
                        {isLoading.image === index ? (
                          <Loader2 className="size-4 animate-spin" />
                        ) : (
                          <TrashIcon />
                        )}
                      </Button>
                    </div>
                  )}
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
          {files.videos.map((item, index) => (
            <CarouselItem key={index} className="basis-[172px] shrink-0 grow-0">
              <div className="flex flex-col gap-1">
                <div
                  className="cursor-pointer group rounded-[8px] overflow-hidden relative"
                  onClick={() => {
                    setFiles({
                      ...files,
                      selectedVideo: item,
                    });
                    setOpen({ ...open, video: true });
                  }}
                >
                  {!hidden && (
                    <div className="absolute top-2 right-2 z-10">
                      <Button
                        type="button"
                        variant="destructive"
                        size="icon-sm"
                        onClick={(e) => {
                          e.stopPropagation();
                          handleDeleteMedia("videos", index);
                        }}
                        disabled={isLoading.video === index || disabled}
                      >
                        {isLoading.video === index ? (
                          <Loader2 className="size-4 animate-spin" />
                        ) : (
                          <TrashIcon />
                        )}
                      </Button>
                    </div>
                  )}
                  <div className="w-full h-[128px] rounded-[8px] bg-gray-50 flex items-center justify-center">
                    <PlayCircleIcon className="size-6" />
                  </div>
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
