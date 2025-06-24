import * as React from "react";

import {
  Carousel,
  CarouselContent,
  CarouselItem,
} from "@/components/ui/carousel";

type Props = {
  items: Array<{
    id: string;
    image: string;
    description: string;
  }>;
};

const mockItems = Array.from({ length: 20 }, (_, index) => ({
  id: index.toString(),
  image: `https://picsum.photos/200/300?random=${index}`,
  description: `Description ${index}`,
}));

function GalleryCarousel({ items = mockItems }: Props) {
  return (
    <Carousel
      opts={{
        align: "start",
      }}
      className="w-full max-w-[calc(100vw-428px)]"
    >
      <CarouselContent>
        {items.map((item) => (
          <CarouselItem key={item.id} className="basis-[172px] shrink-0 grow-0">
            <div className="flex flex-col gap-1">
              <a href={item.image} target="_blank" className="block">
                <img
                  src={item.image}
                  alt={item.description}
                  loading="lazy"
                  className="object-cover w-full h-[128px] rounded-[8px]"
                />
              </a>
              <p className="paragraph-sm !text-muted line-clamp-1">
                {item.description}
              </p>
            </div>
          </CarouselItem>
        ))}
      </CarouselContent>
    </Carousel>
  );
}

export default GalleryCarousel;
