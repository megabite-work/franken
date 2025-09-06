import React, { useState } from "react";

import {
  Carousel,
  CarouselContent,
  CarouselItem,
} from "@/components/ui/carousel";
import GalleryCarouselModal from "./GalleryCarouselModal";

export type Item = {
  subtype: string;
  url: string;
  title: string;
};

type Props = {
  items: Array<Item>;
};

const mockItems: Item[] = Array.from({ length: 20 }, (_, index) => ({
  subtype: "main",
  url: `https://picsum.photos/200/300?random=${index}`,
  title: `Description ${index}`,
}));

function GalleryCarousel({ items = mockItems }: Props) {
  const [open, setOpen] = useState<boolean>(false);
  const [selectedItem, setSelectedItem] = useState<Item>(items[0]);

  return (
    <>
      <GalleryCarouselModal
        open={open}
        setOpen={setOpen}
        items={items}
        selectedItem={selectedItem}
        setSelectedItem={setSelectedItem}
      />
      <Carousel
        opts={{
          align: "start",
        }}
        className="w-full max-w-[calc(100vw-428px)]"
      >
        <CarouselContent>
          {items.map((item, index) => (
            <CarouselItem key={index} className="basis-[172px] shrink-0 grow-0">
              <div className="flex flex-col gap-1">
                <button
                  type="button"
                  className="cursor-pointer group rounded-[8px] overflow-hidden"
                  onClick={() => {
                    setSelectedItem(item);
                    setOpen(true);
                  }}
                >
                  <img
                    src={item.url}
                    alt={item.title}
                    loading="lazy"
                    className="object-cover w-full h-[128px] rounded-[8px] group-hover:scale-110 transition-all ease-linear duration-300"
                  />
                </button>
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
