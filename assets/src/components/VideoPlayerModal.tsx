import React, { useRef } from "react";
import { Dialog, DialogContent, DialogTitle } from "@/components/ui/dialog";
import { VisuallyHidden } from "@radix-ui/react-visually-hidden";

interface VideoPlayerModalProps {
  src?: string;
  poster?: string;
  open: boolean;
  setOpen: (open: boolean) => void;
}

const VideoPlayerModal: React.FC<VideoPlayerModalProps> = ({
  src,
  poster,
  open,
  setOpen,
}) => {
  const videoRef = useRef<HTMLVideoElement>(null);

  const handleOpenChange = (isOpen: boolean) => {
    if (!isOpen && videoRef.current) {
      // Pause and reset video when modal closes
      videoRef.current.pause();
      videoRef.current.currentTime = 0;
    }
    setOpen(isOpen);
  };

  return (
    <Dialog open={open} onOpenChange={handleOpenChange}>
      <DialogContent
        aria-describedby={undefined}
        onPointerDownOutside={(e) => e.preventDefault()}
        className="sm:max-w-none w-max"
      >
        <VisuallyHidden>
          <DialogTitle>Video player</DialogTitle>
        </VisuallyHidden>

        <div className="flex flex-col gap-4 w-[768px]">
          <video
            ref={videoRef}
            src={src}
            poster={poster}
            controls
            style={{
              width: "100%",
              height: "585px",
              borderRadius: "12px",
              outline: "none",
            }}
          />
        </div>
      </DialogContent>
    </Dialog>
  );
};

export default VideoPlayerModal;
